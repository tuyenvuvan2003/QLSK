<?php
class ChatbotFaq {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllFaqs() {
        $stmt = $this->pdo->query("SELECT * FROM chatbot_faqs ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
