<?php
require_once 'models/Event.php';
require_once 'models/Registration.php';
require_once 'models/Banner.php';

class AdminController {
    private $eventModel;
    private $regModel;
    private $bannerModel;

    public function __construct($pdo) {
        $this->eventModel = new Event($pdo);
        $this->regModel = new Registration($pdo);
        $this->bannerModel = new Banner($pdo);
    }

    public function dashboard() {
        $totalEvents = $this->eventModel->getTotalEvents();
        $totalUsers = $this->regModel->getTotalUsers();
        $totalTickets = $this->regModel->getTotalTickets();
        $totalRevenue = $this->regModel->getTotalRevenue();
        $detailedStats = $this->eventModel->getDetailedEventStats();
        
        $recentOrders = $this->regModel->getRecentOrders(10);
        $topCustomers = $this->regModel->getTopCustomers(5);
        $allTickets = $this->regModel->getAllTickets(100);

        // Prepare data for Chart.js (Tickets: Sold, Remaining, Checked-in)
        $events = $this->eventModel->getAllEvents();
        $chartLabels = [];
        $chartSold = [];
        $chartRemaining = [];
        $chartCheckedIn = [];
        // Limit to 5 recent events for the chart
        $recentEvents = array_slice($events, 0, 5);
        foreach ($recentEvents as $ev) {
            $chartLabels[] = $ev['title'];
            $regs = $this->regModel->getRegistrationsByEvent($ev['id']);
            
            $sold = 0;
            $checkedIn = 0;
            foreach ($regs as $r) {
                if ($r['status'] === 'success' || $r['status'] === 'checked_in') {
                    $sold += $r['quantity'];
                }
                if ($r['status'] === 'checked_in') {
                    $checkedIn += $r['quantity'];
                }
            }
            
            $remaining = max(0, $ev['capacity'] - $sold);
            
            $chartSold[] = $sold;
            $chartRemaining[] = $remaining;
            $chartCheckedIn[] = $checkedIn;
        }

        require_once 'views/admin/dashboard.php';
    }

    public function revenue() {
        $orders = $this->regModel->getAllOrders();
        require_once 'views/admin/revenue.php';
    }

    public function top_customers() {
        $customers = $this->regModel->getTopCustomers();
        require_once 'views/admin/top_customers.php';
    }

    public function tickets() {
        $tickets = $this->regModel->getAllTickets();
        require_once 'views/admin/tickets.php';
    }

    public function event_stats() {
        $stats = $this->eventModel->getDetailedEventStats();
        require_once 'views/admin/event_stats.php';
    }

    public function events() {
        $search = $_GET['search'] ?? '';
        $events = $this->eventModel->getAllEvents($search);
        require_once 'views/admin/events.php';
    }

    public function edit_event() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?controller=admin&action=events");
            exit();
        }

        $event = $this->eventModel->getEventById($id);
        if (!$event) {
            header("Location: index.php?controller=admin&action=events");
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $category = $_POST['category'];
            $date = $_POST['event_date'];
            $location = $_POST['location'];
            $capacity = (int)$_POST['capacity'];
            $price = (int)($_POST['price_normal'] ?? 0); // fallback base price
            $price_normal = (int)($_POST['price_normal'] ?? 0);
            $price_vip = (int)($_POST['price_vip'] ?? 0);
            $price_economy = (int)($_POST['price_economy'] ?? 0);
            $description = $_POST['description'];
            $trailer_url = $_POST['trailer_url'] ?? null;
            $banner_image = null;

            if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/uploads/';
                $fileName = time() . '_' . basename($_FILES['banner']['name']);
                if (move_uploaded_file($_FILES['banner']['tmp_name'], $uploadDir . $fileName)) {
                    $banner_image = $fileName;
                }
            }

            if ($this->eventModel->updateEvent($id, $title, $description, $category, $date, $location, $banner_image, $capacity, $price, $trailer_url, $price_vip, $price_normal, $price_economy)) {
                header("Location: index.php?controller=admin&action=events");
                exit();
            } else {
                $error = "Lỗi khi cập nhật sự kiện!";
            }
        }
        require_once 'views/admin/edit_event.php';
    }

    public function create_event() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $category = $_POST['category'];
            $date = $_POST['event_date'];
            $location = $_POST['location'];
            $capacity = (int)$_POST['capacity'];
            $price = (int)($_POST['price_normal'] ?? 0); // fallback base price
            $price_normal = (int)($_POST['price_normal'] ?? 0);
            $price_vip = (int)($_POST['price_vip'] ?? 0);
            $price_economy = (int)($_POST['price_economy'] ?? 0);
            $description = $_POST['description'];
            $trailer_url = $_POST['trailer_url'] ?? null;
            $banner_image = 'default_banner.jpg';

            if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/uploads/';
                $fileName = time() . '_' . basename($_FILES['banner']['name']);
                if (move_uploaded_file($_FILES['banner']['tmp_name'], $uploadDir . $fileName)) {
                    $banner_image = $fileName;
                }
            }

            if ($this->eventModel->createEvent($title, $description, $category, $date, $location, $banner_image, $capacity, $price, $trailer_url, $price_vip, $price_normal, $price_economy)) {
                header("Location: index.php?controller=admin&action=events");
                exit();
            } else {
                $error = "Lỗi khi tạo sự kiện!";
            }
        }
        require_once 'views/admin/event_form.php';
    }

    public function delete_event() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->eventModel->deleteEvent($id);
        }
        header("Location: index.php?controller=admin&action=events");
    }

    public function registrations() {
        $event_id = $_GET['event_id'] ?? null;
        if (!$event_id) {
            header("Location: index.php?controller=admin&action=events");
            exit();
        }
        $event = $this->eventModel->getEventById($event_id);
        $registrations = $this->regModel->getRegistrationsByEvent($event_id);
        require_once 'views/admin/registrations.php';
    }

    public function export_csv() {
        $event_id = $_GET['event_id'] ?? null;
        if (!$event_id) return;

        $event = $this->eventModel->getEventById($event_id);
        $registrations = $this->regModel->getRegistrationsByEvent($event_id);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Danh_sach_DK_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $event['title']) . '.csv');

        $output = fopen('php://output', 'w');
        // BOM for Excel to read UTF-8 properly
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, ['ID', 'Tên Khách Hàng', 'Email', 'Số Lượng Vé', 'Tổng Tiền', 'Thanh Toán', 'Trạng Thái', 'Ngày Đăng Ký']);

        foreach ($registrations as $reg) {
            fputcsv($output, [
                $reg['id'],
                $reg['full_name'],
                $reg['email'],
                $reg['quantity'],
                $reg['total_amount'] . ' VNĐ',
                $reg['payment_method'],
                $reg['status'],
                $reg['created_at']
            ]);
        }
        fclose($output);
        exit();
    }

    public function checkin() {
        $msg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $qr = $_POST['qr_code'] ?? '';
            $status = $this->regModel->checkInByQr($qr);
            if ($status === 'success') {
                $msg = "<div class='alert alert-success'>Check-in thành công cho mã QR này!</div>";
            } elseif ($status === 'expired') {
                $msg = "<div class='alert alert-error'>Vé này đã hết hạn do sự kiện đã kết thúc!</div>";
            } else {
                $msg = "<div class='alert alert-error'>Mã QR không hợp lệ hoặc đã được sử dụng.</div>";
            }
        }
        require_once 'views/admin/checkin.php';
    }

    public function banners() {
        $banners = $this->bannerModel->getAllBanners();
        $events = $this->eventModel->getAllEvents();
        require_once 'views/admin/banners.php';
    }

    public function create_banner() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event_id = !empty($_POST['event_id']) ? (int)$_POST['event_id'] : null;
            $image_url = $_POST['image_url'] ?? '';

            if (isset($_FILES['banner_file']) && $_FILES['banner_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/uploads/';
                $fileName = time() . '_banner_' . basename($_FILES['banner_file']['name']);
                if (move_uploaded_file($_FILES['banner_file']['tmp_name'], $uploadDir . $fileName)) {
                    $image_url = $fileName;
                }
            }

            if (!empty($image_url)) {
                $this->bannerModel->createBanner($image_url, $event_id);
            }
        }
        header("Location: index.php?controller=admin&action=banners");
    }

    public function edit_banner() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?controller=admin&action=banners");
            exit();
        }

        $banner = $this->bannerModel->getBannerById($id);
        if (!$banner) {
            header("Location: index.php?controller=admin&action=banners");
            exit();
        }

        $events = $this->eventModel->getAllEvents();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $event_id = !empty($_POST['event_id']) ? (int)$_POST['event_id'] : null;
            $image_url = $_POST['image_url'] ?? '';

            if (isset($_FILES['banner_file']) && $_FILES['banner_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'assets/uploads/';
                $fileName = time() . '_banner_' . basename($_FILES['banner_file']['name']);
                if (move_uploaded_file($_FILES['banner_file']['tmp_name'], $uploadDir . $fileName)) {
                    $image_url = $fileName;
                }
            }

            // Nếu người dùng không nhập url hoặc file mới, $image_url sẽ rỗng và sẽ không update ảnh.
            $this->bannerModel->updateBanner($id, $image_url, $event_id);
            header("Location: index.php?controller=admin&action=banners");
            exit();
        }

        require_once 'views/admin/edit_banner.php';
    }

    public function delete_banner() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->bannerModel->deleteBanner($id);
        }
        header("Location: index.php?controller=admin&action=banners");
    }
}
?>
