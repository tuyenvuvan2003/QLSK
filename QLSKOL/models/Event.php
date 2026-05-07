<?php
class Event {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllEvents($search = '', $category = '') {
        $query = "SELECT * FROM events WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (title LIKE ? OR description LIKE ? OR category LIKE ?)";
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        if (!empty($category)) {
            $query .= " AND category = ?";
            $params[] = $category;
        }

        $query .= " ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getEventById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createEvent($title, $description, $category, $event_date, $location, $banner_image, $capacity, $price = 0, $trailer_url = null, $price_vip = 0, $price_normal = 0, $price_economy = 0) {
        $stmt = $this->pdo->prepare("INSERT INTO events (title, description, category, event_date, location, banner_image, capacity, price, trailer_url, price_vip, price_normal, price_economy) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $description, $category, $event_date, $location, $banner_image, $capacity, $price, $trailer_url, $price_vip, $price_normal, $price_economy]);
    }

    public function updateEvent($id, $title, $description, $category, $event_date, $location, $banner_image, $capacity, $price = 0, $trailer_url = null, $price_vip = 0, $price_normal = 0, $price_economy = 0) {
        $query = "UPDATE events SET title=?, description=?, category=?, event_date=?, location=?, capacity=?, price=?, trailer_url=?, price_vip=?, price_normal=?, price_economy=?";
        $params = [$title, $description, $category, $event_date, $location, $capacity, $price, $trailer_url, $price_vip, $price_normal, $price_economy];

        if ($banner_image !== null) {
            $query .= ", banner_image=?";
            $params[] = $banner_image;
        }

        $query .= " WHERE id=?";
        $params[] = $id;

        $stmt = $this->pdo->prepare($query);
        return $stmt->execute($params);
    }

    public function deleteEvent($id) {
        $stmt = $this->pdo->prepare("DELETE FROM events WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getTotalEvents() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM events");
        return $stmt->fetchColumn();
    }

    public function getDetailedEventStats() {
        $query = "
            SELECT 
                e.id, 
                e.title, 
                e.capacity, 
                COUNT(r.id) as tickets_sold, 
                SUM(r.total_amount) as revenue 
            FROM events e 
            LEFT JOIN registrations r ON e.id = r.event_id AND r.status IN ('success', 'checked_in')
            GROUP BY e.id
            ORDER BY tickets_sold DESC
        ";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
