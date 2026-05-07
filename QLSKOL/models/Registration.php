<?php
class Registration {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function registerEvent($user_id, $event_id, $quantity, $payment_method = 'Tiền mặt', $total_amount = 0, $order_code = null, $seat_number = null) {
        // Generate a random QR code hash
        $qr_code_data = md5(uniqid(rand(), true)) . "-" . $user_id . "-" . $event_id;

        $stmt = $this->pdo->prepare("INSERT INTO registrations (user_id, event_id, quantity, qr_code_data, payment_method, total_amount, order_code, seat_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $event_id, $quantity, $qr_code_data, $payment_method, $total_amount, $order_code, $seat_number])) {
            return $qr_code_data;
        }
        return false;
    }

    public function getBookedSeats($event_id) {
        $stmt = $this->pdo->prepare("SELECT seat_number FROM registrations WHERE event_id = ? AND status != 'cancelled' AND seat_number IS NOT NULL");
        $stmt->execute([$event_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getRegistrationsByUser($user_id) {
        $query = "
            SELECT r.*, e.title, e.event_date, e.location 
            FROM registrations r
            JOIN events e ON r.event_id = e.id
            WHERE r.user_id = ?
            ORDER BY r.created_at DESC
        ";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getRegistrationsByEvent($event_id) {
        $query = "
            SELECT r.*, u.full_name, u.email 
            FROM registrations r
            JOIN users u ON r.user_id = u.id
            WHERE r.event_id = ?
            ORDER BY r.created_at DESC
        ";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$event_id]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE registrations SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function checkInByQr($qr_code_data) {
        $stmt = $this->pdo->prepare("
            SELECT r.id, e.event_date 
            FROM registrations r 
            JOIN events e ON r.event_id = e.id 
            WHERE r.qr_code_data = ? AND r.status = 'success'
        ");
        $stmt->execute([$qr_code_data]);
        $reg = $stmt->fetch();
        
        if ($reg) {
            $eventDate = strtotime($reg['event_date']);
            // Nếu ngày hiện tại lớn hơn ngày diễn ra sự kiện (đã qua ngày)
            if (date('Y-m-d') > date('Y-m-d', $eventDate)) {
                return 'expired';
            }

            $this->updateStatus($reg['id'], 'checked_in');
            return 'success';
        }
        return 'invalid';
    }

    public function getTotalTickets() {
        $stmt = $this->pdo->query("SELECT SUM(quantity) FROM registrations");
        return $stmt->fetchColumn() ?: 0;
    }

    public function getTotalUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(id) FROM users WHERE role = 'user'");
        return $stmt->fetchColumn();
    }

    public function getTotalRevenue() {
        $stmt = $this->pdo->query("SELECT SUM(total_amount) FROM registrations WHERE status IN ('success', 'checked_in')");
        return $stmt->fetchColumn() ?: 0;
    }

    public function getRecentOrders($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT r.id, r.order_code, r.total_amount, r.created_at, u.full_name, e.title 
            FROM registrations r 
            JOIN users u ON r.user_id = u.id 
            JOIN events e ON r.event_id = e.id 
            WHERE r.status IN ('success', 'checked_in')
            ORDER BY r.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopCustomers($limit = 1000) {
        $stmt = $this->pdo->prepare("
            SELECT u.full_name, u.email, COUNT(r.id) as total_tickets, SUM(r.total_amount) as total_spent 
            FROM registrations r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.status IN ('success', 'checked_in')
            GROUP BY u.id 
            ORDER BY total_tickets DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTickets($limit = 2000) {
        $stmt = $this->pdo->prepare("
            SELECT r.id, r.order_code, r.seat_number, r.status, r.quantity, r.payment_method, u.full_name, e.title, e.event_date 
            FROM registrations r 
            JOIN users u ON r.user_id = u.id 
            JOIN events e ON r.event_id = e.id 
            WHERE r.status IN ('success', 'checked_in')
            ORDER BY r.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllOrders($limit = 2000) {
        $stmt = $this->pdo->prepare("
            SELECT r.order_code, SUM(r.total_amount) as total_amount, MAX(r.created_at) as created_at, COUNT(r.id) as quantity, MAX(r.payment_method) as payment_method, MAX(u.full_name) as full_name, MAX(e.title) as title 
            FROM registrations r 
            JOIN users u ON r.user_id = u.id 
            JOIN events e ON r.event_id = e.id 
            WHERE r.status IN ('success', 'checked_in')
            GROUP BY r.order_code
            ORDER BY MAX(r.created_at) DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
