<?php
require 'includes/db.php';

try {
    if ($pdo) {
        // Test query
        $result = $pdo->query("SELECT COUNT(*) as count FROM users");
        $row = $result->fetch();
        echo json_encode([
            'status' => 'success',
            'message' => 'Database connection successful',
            'user_count' => $row['count']
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
