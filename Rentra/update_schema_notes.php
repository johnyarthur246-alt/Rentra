<?php
require_once 'includes/db.php';
/** @var PDO $pdo */
try {
    // Add is_note column to messages table
    $pdo->exec("ALTER TABLE messages ADD COLUMN is_note BOOLEAN DEFAULT FALSE");
    echo "Success: Added is_note column to messages table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Info: is_note column already exists.";
    } else {
        echo "Error updating schema: " . $e->getMessage();
    }
}
?>
