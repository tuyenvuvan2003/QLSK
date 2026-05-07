<?php
class Comment {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function addComment($user_id, $event_id, $content) {
        $stmt = $this->pdo->prepare("INSERT INTO comments (user_id, event_id, content) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $event_id, $content]);
    }

    public function getCommentsByEvent($event_id) {
        $stmt = $this->pdo->prepare("
            SELECT c.*, u.full_name 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.event_id = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$event_id]);
        return $stmt->fetchAll();
    }
}
?>
