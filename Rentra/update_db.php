<?php
require 'includes/db.php';

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS conversation_status (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user1_id BIGINT UNSIGNED NOT NULL,
            user2_id BIGINT UNSIGNED NOT NULL,
            status ENUM('open', 'closed') DEFAULT 'open',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_conv (user1_id, user2_id)
        );
        
        CREATE TABLE IF NOT EXISTS contact_notes (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            landlord_id BIGINT UNSIGNED NOT NULL,
            rentee_id BIGINT UNSIGNED NOT NULL,
            note TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (rentee_id) REFERENCES users(id) ON DELETE CASCADE
        );
    ");
    echo "Tables created successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
