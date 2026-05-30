<?php
require_once 'includes/db.php';
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS favorites (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            property_id BIGINT UNSIGNED NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
            UNIQUE KEY unique_favorite (user_id, property_id)
        )
    ");
    echo "Success: Favorites table created.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
