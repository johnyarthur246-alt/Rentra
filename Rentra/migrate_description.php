<?php
require_once 'includes/db.php';
try {
    $pdo->exec("ALTER TABLE properties ADD COLUMN description TEXT AFTER type");
    echo "Success: Description column added to properties table.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
