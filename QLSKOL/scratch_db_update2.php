<?php
require_once __DIR__ . '/config/database.php';

try {
    // 1. Add new columns to events
    $pdo->exec("
        ALTER TABLE events 
        ADD COLUMN trailer_url VARCHAR(255) NULL AFTER banner_image,
        ADD COLUMN price_vip INT DEFAULT 0 AFTER price,
        ADD COLUMN price_normal INT DEFAULT 0 AFTER price_vip,
        ADD COLUMN price_economy INT DEFAULT 0 AFTER price_normal;
    ");
    echo "Columns added to events table.\n";

    // 2. Backfill existing prices based on old logic
    $pdo->exec("
        UPDATE events 
        SET 
            price_normal = price,
            price_vip = ROUND(price * 1.5),
            price_economy = ROUND(price * 0.7)
    ");
    echo "Existing events pricing updated.\n";

    echo "Database updated successfully.\n";
} catch (PDOException $e) {
    // If columns already exist, it might throw an error, we catch it
    echo "Error (might be already updated): " . $e->getMessage() . "\n";
}
?>
