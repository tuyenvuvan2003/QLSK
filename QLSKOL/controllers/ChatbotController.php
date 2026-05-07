<?php
require_once 'models/Event.php';
require_once 'models/Registration.php';
require_once 'models/ChatbotFaq.php';

class ChatbotController {
    private $pdo;
    private $eventModel;
    private $regModel;
    private $faqModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->eventModel = new Event($pdo);
        $this->regModel = new Registration($pdo);
        $this->faqModel = new ChatbotFaq($pdo);
    }

    private function removeAccents($str) {
        $str = mb_strtolower($str, 'UTF-8');
        $accents = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
        );
        foreach ($accents as $nonAccent => $accent) {
            $str = preg_replace("/($accent)/i", $nonAccent, $str);
        }
        return $str;
    }

    public function reply() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['reply' => 'Phương thức không được hỗ trợ.']);
            return;
        }

        $message = trim($_POST['message'] ?? '');
        $lowerMsg = mb_strtolower($message, 'UTF-8');

        $response = $this->processMessage($lowerMsg);
        
        if (is_string($response)) {
            $response = ['reply' => $response, 'buttons' => []];
        }
        
        echo json_encode($response);
    }

    private function processMessage($msg) {
        if (empty($msg)) {
            return ['reply' => "Xin chào! Bạn cần tôi giúp gì?", 'buttons' => ['Sự kiện sắp tới', 'Tra cứu vé']];
        }

        $msgNoAccent = $this->removeAccents($msg);

        // Lời chào
        if (preg_match('/^(hi|hello|chao|xin chao|hey|alo)/ui', $msgNoAccent)) {
            return [
                'reply' => "Xin chào! 👋 Tôi là trợ lý ảo của WYEND Event. Tôi có thể giúp bạn:<br>- <b>Tìm sự kiện</b><br>- <b>Tra cứu giá vé, chỗ ngồi</b><br>- <b>Kiểm tra vé của bạn</b><br>Bạn cần hỗ trợ gì ạ?",
                'buttons' => ['Sự kiện sắp tới', 'Lịch sử mua vé', 'Hướng dẫn thanh toán']
            ];
        }

        // 1. Kiểm tra FAQ (Sử dụng Fuzzy Matching / Không dấu)
        $faqs = $this->faqModel->getAllFaqs();
        $bestMatchFaq = null;
        $maxScore = 0;
        foreach ($faqs as $faq) {
            $keywords = explode(',', $faq['keywords']);
            $score = 0;
            foreach ($keywords as $kw) {
                $kwNoAccent = $this->removeAccents(trim($kw));
                if (empty($kwNoAccent)) continue;
                
                // Trực tiếp tìm kiếm chuỗi con không dấu
                if (mb_strpos($msgNoAccent, $kwNoAccent) !== false) {
                    $score += mb_strlen($kwNoAccent); // Từ khóa càng dài càng chính xác
                }
            }
            if ($score > $maxScore) {
                $maxScore = $score;
                $bestMatchFaq = $faq;
            }
        }
        if ($bestMatchFaq && $maxScore >= 3) {
            return ['reply' => $bestMatchFaq['answer'], 'buttons' => ['Sự kiện sắp tới']];
        }

        // 2. Lịch sử mua vé
        if (preg_match('/(ve cua toi|lich su mua|ve da mua|don hang|kiem tra ve)/ui', $msgNoAccent)) {
            if (!isset($_SESSION['user_id'])) {
                return [
                    'reply' => "Bạn cần đăng nhập để xem vé của mình nhé!",
                    'buttons' => ['Đăng nhập ngay']
                ];
            }
            if ($msgNoAccent === 'dang nhap ngay') {
                return ['reply' => "Đang chuyển hướng đến trang đăng nhập...", 'redirect' => 'index.php?controller=auth&action=login'];
            }

            $userId = $_SESSION['user_id'];
            $tickets = $this->regModel->getRegistrationsByUser($userId);
            if (empty($tickets)) {
                return [
                    'reply' => "Bạn chưa mua vé nào trên hệ thống. Hãy xem các sự kiện sắp tới và đặt vé ngay nhé!",
                    'buttons' => ['Sự kiện sắp tới']
                ];
            }
            
            $validTickets = 0;
            $eventNames = [];
            foreach ($tickets as $t) {
                if ($t['status'] == 'success') {
                    $validTickets++;
                    $eventNames[$t['title']] = true;
                }
            }
            
            if ($validTickets > 0) {
                $eventsList = implode(', ', array_keys($eventNames));
                return [
                    'reply' => "Bạn đang có <b>{$validTickets}</b> vé hợp lệ (chưa check-in) cho các sự kiện: <i>{$eventsList}</i>.",
                    'buttons' => ['Tải mã QR vé ngay']
                ];
            } else {
                return [
                    'reply' => "Bạn đã từng mua vé nhưng hiện tại không có vé nào ở trạng thái hợp lệ (chưa check-in).",
                    'buttons' => ['Xem chi tiết lịch sử mua vé', 'Sự kiện sắp tới']
                ];
            }
        }
        
        // Handle redirect from buttons
        if ($msgNoAccent === 'tai ma qr ve ngay' || $msgNoAccent === 'xem chi tiet lich su mua ve') {
            return ['reply' => "Đang chuyển hướng đến hồ sơ của bạn...", 'redirect' => 'index.php?controller=auth&action=profile'];
        }

        // 3. Sự kiện sắp tới
        if (preg_match('/(su kien sap toi|hot|noi bat|co su kien gi|sap dien ra|sap to chuc)/ui', $msgNoAccent)) {
            $events = $this->eventModel->getAllEvents();
            $upcoming = [];
            foreach ($events as $ev) {
                if (strtotime($ev['event_date']) > time()) {
                    $upcoming[] = $ev;
                }
            }
            if (empty($upcoming)) {
                return ['reply' => "Hiện tại chưa có sự kiện nào sắp diễn ra. Bạn hãy quay lại sau nhé!", 'buttons' => []];
            }
            
            $response = "Dưới đây là các sự kiện sắp diễn ra:<br>";
            $count = 0;
            $buttons = [];
            foreach ($upcoming as $ev) {
                if ($count >= 3) break;
                $response .= "🔥 <a href='index.php?controller=event&action=detail&id={$ev['id']}'><b>{$ev['title']}</b></a> (" . date('d/m/Y', strtotime($ev['event_date'])) . ")<br>";
                $buttons[] = "Giá vé " . $ev['title'];
                $count++;
            }
            return ['reply' => $response, 'buttons' => $buttons];
        }

        // 4. Tra cứu theo Tên sự kiện & NGỮ CẢNH
        $events = $this->eventModel->getAllEvents();
        $matchedEvent = null;
        
        // Thử tìm trong tin nhắn
        foreach ($events as $ev) {
            $titleNoAccent = $this->removeAccents($ev['title']);
            $coreName = str_replace(['dem nhac', 'su kien', 'live concert', 'workshop', 'ky nang', 'hoi thao', 'chuyen de', '-'], '', $titleNoAccent);
            $coreWords = array_filter(explode(' ', $coreName), function($w) { return mb_strlen($w, 'UTF-8') >= 3; });
            
            $matchCount = 0;
            foreach ($coreWords as $cw) {
                if (mb_strpos($msgNoAccent, $cw) !== false) {
                    $matchCount++;
                }
            }
            if ($matchCount > 0) {
                $matchedEvent = $ev;
                $_SESSION['chat_context_event_id'] = $ev['id']; // Lưu ngữ cảnh
                break;
            }
        }
        
        // Nếu không tìm thấy sự kiện cụ thể trong câu, nhưng có lưu ngữ cảnh
        if (!$matchedEvent && isset($_SESSION['chat_context_event_id'])) {
            $ctxId = $_SESSION['chat_context_event_id'];
            foreach ($events as $ev) {
                if ($ev['id'] == $ctxId) {
                    $matchedEvent = $ev;
                    break;
                }
            }
        }

        if ($matchedEvent) {
            $isAskingPrice = preg_match('/(gia|tien|bao nhieu|ticket price|re)/ui', $msgNoAccent);
            $isAskingSeat = preg_match('/(ghe|cho|trong|con ve|het ve)/ui', $msgNoAccent);
            $isAskingTime = preg_match('/(khi nao|thoi gian|ngay nao|may gio|o dau|dia diem|to chuc tai)/ui', $msgNoAccent);

            $id = $matchedEvent['id'];
            $title = $matchedEvent['title'];
            $date = date('d/m/Y H:i', strtotime($matchedEvent['event_date']));
            $loc = $matchedEvent['location'];
            $priceNormal = number_format($matchedEvent['price_normal']) . 'đ';
            $priceVip = number_format($matchedEvent['price_vip']) . 'đ';
            
            $booked = count($this->regModel->getBookedSeats($id));
            $capacity = $matchedEvent['capacity'];
            $available = max(0, $capacity - $booked);

            $baseResponse = "Về sự kiện <b>{$title}</b>:<br>";

            if ($msgNoAccent === "toi muon mua ve su kien nay") {
                return ['reply' => "Đang chuyển hướng tới trang sự kiện...", 'redirect' => "index.php?controller=event&action=detail&id={$id}"];
            }

            if ($isAskingPrice) {
                return [
                    'reply' => $baseResponse . "💰 Giá vé: VIP ({$priceVip}), Thường ({$priceNormal}).",
                    'buttons' => ["Còn ghế trống không?", "Tôi muốn mua vé sự kiện này"]
                ];
            }
            if ($isAskingSeat) {
                return [
                    'reply' => $baseResponse . "🎟 Đã bán {$booked}/{$capacity} vé. <b>Còn trống {$available} chỗ!</b>",
                    'buttons' => ["Giá vé bao nhiêu?", "Tôi muốn mua vé sự kiện này"]
                ];
            }
            if ($isAskingTime) {
                return [
                    'reply' => $baseResponse . "📅 Thời gian: {$date}<br>📍 Địa điểm: {$loc}",
                    'buttons' => ["Giá vé bao nhiêu?", "Còn ghế trống không?"]
                ];
            }
            
            // Trả lời chung nếu chỉ gọi tên sự kiện
            return [
                'reply' => $baseResponse . "📅 {$date} | 📍 {$loc}<br>💰 Giá từ {$priceNormal} (Còn {$available} vé)",
                'buttons' => ["Giá vé chi tiết", "Còn chỗ không?", "Tôi muốn mua vé sự kiện này"]
            ];
        }

        // 5. Tìm kiếm chung (Fallback)
        if (preg_match('/(^|\s)(tim|su kien|co)(\s|$)/ui', $msgNoAccent)) {
            $keyword = str_replace(['tim', 'su kien', 'cho toi', 'co', 'hien tai', 'nhung', 'gi'], '', $msgNoAccent);
            $keyword = trim($keyword);
            
            $foundEvents = $this->eventModel->getAllEvents($keyword);
            if (empty($foundEvents)) {
                return [
                    'reply' => "Xin lỗi, tôi không tìm thấy thông tin sự kiện liên quan. Bạn thử hỏi sự kiện sắp diễn ra xem?",
                    'buttons' => ['Sự kiện sắp tới']
                ];
            }

            $response = "Tôi tìm thấy " . count($foundEvents) . " sự kiện cho bạn:<br>";
            $count = 0;
            $buttons = [];
            foreach ($foundEvents as $ev) {
                if ($count >= 3) break;
                $response .= "- <a href='index.php?controller=event&action=detail&id={$ev['id']}'><b>{$ev['title']}</b></a><br>";
                $buttons[] = "Thông tin " . $ev['title'];
                $count++;
            }
            return ['reply' => $response, 'buttons' => $buttons];
        }

        // 6. Xóa ngữ cảnh nếu không hiểu
        unset($_SESSION['chat_context_event_id']);
        
        return [
            'reply' => "Xin lỗi, tôi chưa hiểu ý bạn. Bạn có thể chọn một trong các tính năng bên dưới:",
            'buttons' => ['Sự kiện sắp tới', 'Giá vé các sự kiện', 'Vé của tôi']
        ];
    }
}
?>
