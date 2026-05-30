<?php
require_once 'includes/db.php';
/** @var PDO $pdo */
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS conversation_status (
        user1_id BIGINT UNSIGNED NOT NULL,
        user2_id BIGINT UNSIGNED NOT NULL,
        status ENUM('open', 'closed') DEFAULT 'open',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (user1_id, user2_id)
    )");
    echo "Success: Created conversation_status table.";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
