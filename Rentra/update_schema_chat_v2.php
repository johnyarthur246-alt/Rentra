<?php
require_once 'includes/db.php';
/** @var PDO $pdo */

try {
    // Add is_note to messages
    $pdo->exec("ALTER TABLE messages ADD COLUMN is_note TINYINT(1) DEFAULT 0");
    echo "Success: is_note added.<br>";
} catch (PDOException $e) {}

try {
    // Create conversation_status table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS conversation_status (
            user1_id BIGINT UNSIGNED NOT NULL,
            user2_id BIGINT UNSIGNED NOT NULL,
            status ENUM('open', 'closed') DEFAULT 'open',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (user1_id, user2_id),
            FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    echo "Success: conversation_status table created.<br>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
