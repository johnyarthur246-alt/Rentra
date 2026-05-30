<?php
require_once 'includes/db.php';
/** @var PDO $pdo */
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit();
}

$current_user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'close_conversation') {
    $other_user_id = $_POST['user_id'] ?? 0;
    if (!$other_user_id) {
        echo json_encode(['success' => false, 'error' => 'Missing user ID']);
        exit();
    }
    
    $user1 = min($current_user_id, $other_user_id);
    $user2 = max($current_user_id, $other_user_id);
    
    // Check if status exists
    $stmt = $pdo->prepare("SELECT id, status FROM conversation_status WHERE user1_id = ? AND user2_id = ?");
    $stmt->execute([$user1, $user2]);
    $existing = $stmt->fetch();
    
    $new_status = 'closed';
    if ($existing) {
        $new_status = $existing['status'] === 'closed' ? 'open' : 'closed';
        $update = $pdo->prepare("UPDATE conversation_status SET status = ? WHERE id = ?");
        $update->execute([$new_status, $existing['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO conversation_status (user1_id, user2_id, status) VALUES (?, ?, ?)");
        $insert->execute([$user1, $user2, $new_status]);
    }
    
    echo json_encode(['success' => true, 'new_status' => $new_status]);
    exit();
}

if ($action === 'add_note') {
    $rentee_id = $_POST['user_id'] ?? 0;
    $note = trim($_POST['note'] ?? '');
    
    if (!$rentee_id || empty($note)) {
        echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        exit();
    }
    
    $stmt = $pdo->prepare("INSERT INTO contact_notes (landlord_id, rentee_id, note) VALUES (?, ?, ?)");
    if ($stmt->execute([$current_user_id, $rentee_id, $note])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
    exit();
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
