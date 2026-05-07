<?php
require_once 'models/Event.php';
require_once 'models/Registration.php';
require_once 'models/Comment.php';
require_once 'config/mail_config.php';
require_once 'assets/libs/PHPMailer/Exception.php';
require_once 'assets/libs/PHPMailer/PHPMailer.php';
require_once 'assets/libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EventController {
    private $pdo;
    private $eventModel;
    private $regModel;
    private $commentModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->eventModel = new Event($pdo);
        $this->regModel = new Registration($pdo);
        $this->commentModel = new Comment($pdo);
        require_once 'models/Banner.php';
        $this->bannerModel = new Banner($pdo);
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';

        $events = $this->eventModel->getAllEvents($search, $category);
        $upcomingEvents = [];
        $pastEvents = [];
        $now = time();
        foreach ($events as $ev) {
            $ev['booked_count'] = count($this->regModel->getBookedSeats($ev['id']));
            if (strtotime($ev['event_date']) > $now) {
                $upcomingEvents[] = $ev;
            } else {
                $pastEvents[] = $ev;
            }
        }

        $banners = $this->bannerModel->getAllBanners();

        require_once 'views/event/index.php';
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php");
            exit();
        }

        $event = $this->eventModel->getEventById($id);
        if (!$event) {
            echo "Sự kiện không tồn tại.";
            return;
        }

        $isPast = strtotime($event['event_date']) <= time();
        $comments = [];
        
        if ($isPast) {
            $comments = $this->commentModel->getCommentsByEvent($id);
        }

        // Logic Mua vé / Đăng ký
        $booked_seats = $this->regModel->getBookedSeats($id);
        $available_seats = max(0, $event['capacity'] - count($booked_seats));

        $success = $_SESSION['success'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['success'], $_SESSION['error']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'comment') {
                if (!isset($_SESSION['user_id'])) {
                    header("Location: index.php?controller=auth&action=login");
                    exit();
                }
                $content = trim($_POST['content'] ?? '');
                if (!empty($content) && $isPast) {
                    $this->commentModel->addComment($_SESSION['user_id'], $id, $content);
                    header("Location: index.php?controller=event&action=detail&id=" . $id);
                    exit();
                }
            } else {
            if (!isset($_SESSION['user_id'])) {
                header("Location: index.php?controller=auth&action=login");
                exit();
            }

            $quantity = (int)($_POST['quantity'] ?? 1);
            if ($quantity > 0 && $quantity <= 10) { // Limit max 10 tickets
                if ($quantity > $available_seats) {
                    $error = "Số lượng vé vượt quá sức chứa còn trống (" . $available_seats . " chỗ).";
                } else {
                    $selected_seats_str = $_POST['selected_seats'] ?? '';
                    $selected_seats = $selected_seats_str ? explode(',', $selected_seats_str) : [];
                    
                    if (count($selected_seats) !== $quantity) {
                        $error = "Vui lòng chọn đúng " . $quantity . " ghế ngồi!";
                    } else {
                        // Check for duplicate seats
                        $conflict = false;
                        foreach ($selected_seats as $seat) {
                            if (in_array($seat, $booked_seats)) {
                                $conflict = true;
                                break;
                            }
                        }
                        
                        if ($conflict) {
                            $error = "Một hoặc nhiều ghế bạn chọn đã có người mua. Vui lòng chọn lại!";
                            // Refresh booked seats to ensure UI gets updated
                            $booked_seats = $this->regModel->getBookedSeats($id);
                            $available_seats = max(0, $event['capacity'] - count($booked_seats));
                        } else {
                            $cols = 10;
                            $totalRows = ceil($event['capacity'] / $cols);
                            $total_amount = 0;
                            
                            foreach ($selected_seats as $seat) {
                                $rowLetter = substr($seat, 0, 1);
                                $r = ord(strtoupper($rowLetter)) - ord('A');
                                
                                if ($r < ceil($totalRows * 0.3)) {
                                    $total_amount += $event['price_vip'];
                                } elseif ($r >= floor($totalRows * 0.7)) {
                                    $total_amount += $event['price_economy'];
                                } else {
                                    $total_amount += $event['price_normal'];
                                }
                            }
                            
                            $order_code = 'ORD-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);
                            
                            $_SESSION['pending_booking'] = [
                                'user_id' => $_SESSION['user_id'],
                                'event_id' => $id,
                                'quantity' => $quantity,
                                'selected_seats' => $selected_seats,
                                'total_amount' => $total_amount,
                                'order_code' => $order_code,
                                'timestamp' => time()
                            ];

                            // Tự động tạo VNPay URL và chuyển hướng
                            $vnp_TmnCode = "WLPLQ9RA";
                            $vnp_HashSecret = "BWO5OVQB5SFJUST9LYL44RL6XQ3F5F03";
                            $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
                            
                            $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
                            $vnp_Returnurl = $scheme . "://" . $_SERVER['HTTP_HOST'] . "/QLSKOL/index.php?controller=event&action=vnpay_return";
                            
                            date_default_timezone_set('Asia/Ho_Chi_Minh');
                            $startTime = date("YmdHis");
                            $expire = date('YmdHis', strtotime('+15 minutes', strtotime($startTime)));
                            
                            $vnp_TxnRef = $order_code;
                            $vnp_OrderInfo = "Thanh toan ve su kien " . $id;
                            $vnp_OrderType = "billpayment";
                            $vnp_Amount = $total_amount * 100;
                            $vnp_Locale = "vn";
                            $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
                            
                            $inputData = array(
                                "vnp_Version" => "2.1.0",
                                "vnp_TmnCode" => $vnp_TmnCode,
                                "vnp_Amount" => $vnp_Amount,
                                "vnp_Command" => "pay",
                                "vnp_CreateDate" => $startTime,
                                "vnp_CurrCode" => "VND",
                                "vnp_IpAddr" => $vnp_IpAddr,
                                "vnp_Locale" => $vnp_Locale,
                                "vnp_OrderInfo" => $vnp_OrderInfo,
                                "vnp_OrderType" => $vnp_OrderType,
                                "vnp_ReturnUrl" => $vnp_Returnurl,
                                "vnp_TxnRef" => $vnp_TxnRef,
                                "vnp_ExpireDate" => $expire
                            );

                            ksort($inputData);
                            $query = "";
                            $i = 0;
                            $hashdata = "";
                            foreach ($inputData as $key => $value) {
                                if ($i == 1) {
                                    $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                                } else {
                                    $hashdata .= urlencode($key) . "=" . urlencode($value);
                                    $i = 1;
                                }
                                $query .= urlencode($key) . "=" . urlencode($value) . '&';
                            }

                            $vnp_Url = $vnp_Url . "?" . $query;
                            if (isset($vnp_HashSecret)) {
                                $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                                $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
                            }
                            
                            header('Location: ' . $vnp_Url);
                            exit();
                        }
                    }
                }
            } else {
                $error = "Số lượng vé không hợp lệ.";
            }
        }
        }

        require_once 'views/event/detail.php';
    }

    public function vnpay_return() {
        $vnp_HashSecret = "BWO5OVQB5SFJUST9LYL44RL6XQ3F5F03"; 
        
        $vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
        $inputData = array();
        foreach ($_GET as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        
        $event_id = $_SESSION['pending_booking']['event_id'] ?? null;
        if (!$event_id) {
            header("Location: index.php");
            exit();
        }

        if ($secureHash == $vnp_SecureHash) {
            if ($_GET['vnp_ResponseCode'] == '00') {
                $booking = $_SESSION['pending_booking'];
                
                if (!isset($_SESSION['vnpay_processed'][$_GET['vnp_TxnRef']])) {
                    $event = $this->eventModel->getEventById($event_id);
                    $cols = 10;
                    $totalRows = ceil($event['capacity'] / $cols);
                    $payment_method = "Thanh toán qua VNPAY";
                    $order_code = $booking['order_code'];
                    $quantity = $booking['quantity'];
                    $selected_seats = $booking['selected_seats'];
                    $total_amount = $booking['total_amount'];
                    
                    require_once 'models/User.php';
                    $userModel = new User($this->pdo);

                    $userModel->logTransaction($booking['user_id'], $total_amount, 'payment', "Mua vé qua VNPay (Mã đơn: $order_code)");

                    $qrCodes = [];
                    for ($i = 0; $i < $quantity; $i++) {
                        $seat = $selected_seats[$i];
                        $rowLetter = substr($seat, 0, 1);
                        $r = ord(strtoupper($rowLetter)) - ord('A');
                        $seat_price = 0;
                        if ($r < ceil($totalRows * 0.3)) {
                            $seat_price = $event['price_vip'];
                        } elseif ($r >= floor($totalRows * 0.7)) {
                            $seat_price = $event['price_economy'];
                        } else {
                            $seat_price = $event['price_normal'];
                        }

                        $qrCode = $this->regModel->registerEvent($booking['user_id'], $event_id, 1, $payment_method, $seat_price, $order_code, $seat);
                        if ($qrCode) {
                            $qrCodes[] = $qrCode;
                        }
                    }

                    if (count($qrCodes) == $quantity) {
                        $_SESSION['success'] = "Thanh toán VNPay thành công! Đã ghi nhận $quantity vé.";
                        try {
                            $user = $userModel->getUserById($booking['user_id']);
                            $mail = new PHPMailer(true);
                            $mail->CharSet = 'UTF-8';
                            $mail->isSMTP();
                            $mail->Host       = SMTP_HOST;
                            $mail->SMTPAuth   = true;
                            $mail->Username   = SMTP_USER;
                            $mail->Password   = SMTP_PASS;
                            $mail->SMTPSecure = SMTP_SECURE;
                            $mail->Port       = SMTP_PORT;

                            $mail->setFrom(SMTP_USER, 'WYEND Event System');
                            $mail->addAddress($user['email'], $user['full_name']);

                            $mail->isHTML(true);
                            $mail->Subject = 'Xác nhận thanh toán & Vé của bạn: ' . $event['title'];
                            $userFullName = !empty($_SESSION['full_name']) ? $_SESSION['full_name'] : (!empty($user['full_name']) ? $user['full_name'] : 'Khách hàng');
                            $mail->Body    = "
                                <h2>Xin chào {$userFullName},</h2>
                                <p>Bạn đã thanh toán thành công tham gia sự kiện <b>{$event['title']}</b>.</p>
                                <p><b>Thời gian:</b> " . date('d/m/Y H:i', strtotime($event['event_date'])) . "</p>
                                <p><b>Địa điểm:</b> {$event['location']}</p>
                                <p><b>Số lượng vé:</b> $quantity</p>
                                <p><b>Tổng thanh toán:</b> " . number_format($total_amount) . " VNĐ</p>
                                <p><b>Mã Đơn Hàng:</b> <span style='color: #4F46E5; font-weight: bold;'>$order_code</span></p>
                                <br>
                                <h3>Các Mã Vé (QR Data) của bạn:</h3>";
                            
                            foreach ($qrCodes as $index => $qr) {
                                $ticketNum = $index + 1;
                                $qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr);
                                $mail->Body .= "
                                <div style='margin-bottom: 15px;'>
                                    <h4 style='margin-bottom: 5px;'>Vé #$ticketNum:</h4>
                                    <div style='padding: 10px; background: #f3f4f6; border-left: 4px solid #4F46E5; margin-top: 0;'>
                                        <img src='$qrImageUrl' alt='QR Code Vé #$ticketNum' width='150' height='150' style='display:block; margin-bottom: 10px;'/>
                                        <span style='font-family: monospace; font-size: 14px; color: #666;'>Mã vé: $qr</span>
                                    </div>
                                </div>";
                            }
                            
                            $mail->Body .= "<p>Vui lòng xuất trình vé khi tham gia sự kiện. Cảm ơn bạn!</p>";
                            $mail->send();
                            $_SESSION['success'] .= " Thông tin vé đã được gửi về Email của bạn.";
                        } catch (Exception $e) {
                            $_SESSION['success'] .= " (Tuy nhiên hệ thống gửi Email đang tạm lỗi)";
                        }
                    } else {
                        $_SESSION['error'] = "Đã xảy ra lỗi khi tạo vé. Vui lòng liên hệ Admin.";
                    }
                    $_SESSION['vnpay_processed'][$_GET['vnp_TxnRef']] = true;
                    unset($_SESSION['pending_booking']);
                }
            } else {
                $_SESSION['error'] = "Thanh toán VNPay thất bại hoặc bị hủy.";
            }
        } else {
            $_SESSION['error'] = "Chữ ký bảo mật VNPay không hợp lệ. Giao dịch bị từ chối.";
        }
        
        header('Location: index.php?controller=event&action=detail&id=' . $event_id);
        exit();
    }
}
?>
