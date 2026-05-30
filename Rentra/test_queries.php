<?php
require 'includes/db.php';

try {
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            u.id, u.name, u.profile_photo,
            (SELECT content FROM messages 
             WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_msg,
            (SELECT created_at FROM messages 
             WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_time
        FROM users u
        JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
        WHERE (m.sender_id = ? OR m.receiver_id = ?) AND u.id != ?
        ORDER BY last_time DESC
    ");
    $stmt->execute([1, 1, 1, 1, 1, 1, 1]);
    $res = $stmt->fetchAll();
    echo "Line 14 execute successful.\n";
} catch (Exception $e) {
    echo "Line 14 execute error: " . $e->getMessage() . "\n";
}

try {
    $stmt_new = $pdo->prepare("SELECT id, name, profile_photo FROM users WHERE id = ?");
    $stmt_new->execute([1]);
    $res2 = $stmt_new->fetch();
    echo "Line 33 execute successful.\n";
} catch (Exception $e) {
    echo "Line 33 execute error: " . $e->getMessage() . "\n";
}
