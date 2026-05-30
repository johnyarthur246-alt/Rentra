<?php
require_once 'includes/db.php';
/** @var PDO $pdo */
try {
    $pdo->exec("ALTER TABLE messages ADD COLUMN file_path VARCHAR(255) DEFAULT NULL, ADD COLUMN file_type VARCHAR(50) DEFAULT NULL");
    echo "Success: Columns added to messages table.";
} catch (PDOException $e) {
    echo "Error or already exists: " . $e->getMessage();
}
?>
