<?php
require_once 'includes/db.php';
try {
    // 1. Add views column to properties
    $pdo->exec("ALTER TABLE properties ADD COLUMN views INT DEFAULT 0");
    
    // 2. Create viewing_requests table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS viewing_requests (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            property_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NOT NULL,
            status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    
    echo "Success: Database updated for views and requests.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
