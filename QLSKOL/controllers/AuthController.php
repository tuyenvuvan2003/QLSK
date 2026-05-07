<?php
require_once 'models/User.php';
require_once 'models/Registration.php';

class AuthController {
    private $userModel;
    private $pdo;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
        $this->pdo = $pdo;
    }

    public function login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: index.php?controller=admin&action=dashboard");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = 'Email hoặc mật khẩu không đúng!';
            }
        }
        require_once 'views/auth/login.php';
    }

    public function register() {
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = $_POST['full_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($password !== $confirmPassword) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } else {
                if ($this->userModel->register($fullName, $email, $password)) {
                    $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
                } else {
                    $error = 'Email đã được sử dụng!';
                }
            }
        }
        require_once 'views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?controller=auth&action=login");
            exit();
        }
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        $regModel = new Registration($this->pdo);
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle profile update
            $full_name = $_POST['full_name'];
            $age = $_POST['age'] !== '' ? (int)$_POST['age'] : null;
            $phone = $_POST['phone'] ?? null;
            $address = $_POST['address'] ?? null;
            if ($this->userModel->updateProfile($_SESSION['user_id'], $full_name, $age, $phone, $address)) {
                $success = "Cập nhật thông tin thành công!";
                $_SESSION['full_name'] = $full_name;
                $user['full_name'] = $full_name;
                $user['age'] = $age;
                $user['phone'] = $phone;
                $user['address'] = $address;
            }
        }
        
        $registrations = $regModel->getRegistrationsByUser($_SESSION['user_id']);
        $orders = [];
        foreach ($registrations as $reg) {
            $orderCode = $reg['order_code'] ?: 'OLD-' . $reg['id'];
            if (!isset($orders[$orderCode])) {
                $orders[$orderCode] = [
                    'order_code' => $orderCode,
                    'title' => $reg['title'],
                    'event_date' => $reg['event_date'],
                    'location' => $reg['location'],
                    'total_quantity' => 0,
                    'total_amount' => 0,
                    'payment_method' => $reg['payment_method'],
                    'created_at' => $reg['created_at'],
                    'tickets' => []
                ];
            }
            $orders[$orderCode]['total_quantity'] += $reg['quantity'];
            $orders[$orderCode]['total_amount'] += $reg['total_amount'];
            $orders[$orderCode]['tickets'][] = $reg;
        }

        require_once 'views/auth/profile.php';
    }
}
?>
