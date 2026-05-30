<?php
require 'includes/db.php';
$stmt = $pdo->query('SHOW TABLES');
foreach($stmt->fetchAll(PDO::FETCH_COLUMN) as $table) {
    echo $table . "\n";
    $cols = $pdo->query("DESCRIBE $table");
    foreach($cols->fetchAll() as $col) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
}
