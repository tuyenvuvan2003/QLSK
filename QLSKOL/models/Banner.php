<?php
class Banner {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllBanners() {
        $query = "
            SELECT b.*, e.title as event_title 
            FROM banners b 
            LEFT JOIN events e ON b.event_id = e.id 
            ORDER BY b.created_at DESC
        ";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createBanner($image_url, $event_id = null) {
        $stmt = $this->pdo->prepare("INSERT INTO banners (image_url, event_id) VALUES (?, ?)");
        return $stmt->execute([$image_url, $event_id ?: null]);
    }

    public function deleteBanner($id) {
        // Find image to delete
        $stmt = $this->pdo->prepare("SELECT image_url FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        $banner = $stmt->fetch();
        
        if ($banner && strpos($banner['image_url'], 'http') !== 0) {
            $filePath = 'assets/uploads/' . $banner['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stmt = $this->pdo->prepare("DELETE FROM banners WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getBannerById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateBanner($id, $image_url, $event_id = null) {
        if ($image_url) {
            $stmt = $this->pdo->prepare("UPDATE banners SET image_url = ?, event_id = ? WHERE id = ?");
            return $stmt->execute([$image_url, $event_id ?: null, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE banners SET event_id = ? WHERE id = ?");
            return $stmt->execute([$event_id ?: null, $id]);
        }
    }
}
?>
