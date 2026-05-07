<?php
require_once __DIR__ . '/config/database.php';

try {
    // Create comments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            event_id INT NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    ");
    echo "Comments table created.\n";

    // Insert a demo past event if it doesn't exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE title = 'Đêm nhạc Acoustic Mùa Thu (Đã kết thúc)'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pastDate = date('Y-m-d H:i:s', strtotime('-5 days'));
        $insert = $pdo->prepare("
            INSERT INTO events (title, description, category, event_date, location, banner_image, capacity, price)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([
            'Đêm nhạc Acoustic Mùa Thu (Đã kết thúc)',
            'Một đêm nhạc ấm áp với những giai điệu Acoustic nhẹ nhàng, mang lại cảm giác thư giãn sau những ngày làm việc căng thẳng.',
            'Music',
            $pastDate,
            'Quán Cafe Mùa Thu, Quận 1, TP.HCM',
            'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            100,
            150000
        ]);
        echo "Past demo event inserted.\n";
    }

    // Create chatbot_faqs table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS chatbot_faqs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            keywords VARCHAR(255) NOT NULL,
            answer TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    ");
    echo "Chatbot FAQs table created.\n";

    // Insert demo FAQs if empty
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM chatbot_faqs");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $faqs = [
            ['giá vé,bao nhiêu tiền', 'Giá vé phụ thuộc vào từng sự kiện cụ thể. Bạn có thể xem trực tiếp giá vé tại trang chi tiết của mỗi sự kiện.'],
            ['thanh toán,nạp tiền', 'Hệ thống hỗ trợ thanh toán bằng số dư trong Ví nội bộ. Bạn cần nạp tiền vào ví trước khi mua vé.'],
            ['đặt vé,mua vé,hướng dẫn', 'Để đặt vé, bạn hãy làm theo các bước sau:<br>1. Truy cập vào mục Khám phá Sự kiện.<br>2. Chọn sự kiện bạn muốn tham gia.<br>3. Bấm nút ĐẶT VÉ NGAY và chọn ghế.<br>4. Thanh toán bằng số dư ví.'],
            ['chào,xin chào,hello,hi', 'Xin chào 👋! Tôi là trợ lý ảo của WYEND. Hãy hỏi tôi về bất cứ điều gì bạn cần hỗ trợ nhé!'],
            ['hủy vé,trả vé', 'Rất tiếc, hiện tại hệ thống chưa hỗ trợ hủy hoặc trả vé sau khi đã thanh toán thành công. Bạn vui lòng kiểm tra kỹ trước khi đặt.'],
            ['ai tạo ra bạn,bạn là ai', 'Tôi là WYEND Assistant, trợ lý ảo thông minh được tích hợp trên hệ thống Quản lý Sự kiện.']
        ];
        
        $insert = $pdo->prepare("INSERT INTO chatbot_faqs (keywords, answer) VALUES (?, ?)");
        foreach ($faqs as $faq) {
            $insert->execute([$faq[0], $faq[1]]);
        }
        echo "Demo FAQs inserted.\n";
    }

    echo "Database updated successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
