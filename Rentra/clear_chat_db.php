<?php
require_once 'includes/db.php';
/** @var PDO $pdo */

if (!$pdo) {
    die("Error: Database connection not established.");
}

try {
    $pdo->exec("DELETE FROM messages");
    $pdo->exec("ALTER TABLE messages AUTO_INCREMENT = 1");
    echo "Success: Chat database (messages table) has been cleared.";
} catch (PDOException $e) {
    echo "Error clearing database: " . $e->getMessage();
}
?>
