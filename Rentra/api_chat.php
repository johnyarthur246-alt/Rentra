<?php
require_once 'includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$current_user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

if ($action === 'fetch') {
    $other_user_id = $_GET['user_id'] ?? 0;
    if (!$other_user_id) {
        echo json_encode(['error' => 'Missing user_id']);
        exit();
    }

    $stmt = $pdo->prepare("
        SELECT * FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) 
           OR (sender_id = ? AND receiver_id = ?) 
        ORDER BY created_at ASC
    ");
    $stmt->execute([$current_user_id, $other_user_id, $other_user_id, $current_user_id]);
    $messages = $stmt->fetchAll();

    // Mark messages as read
    $stmt_read = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
    $stmt_read->execute([$other_user_id, $current_user_id]);

    echo json_encode(['messages' => $messages]);
    exit();
}

if ($action === 'send') {
    $receiver_id = $_POST['receiver_id'] ?? 0;
    $content = $_POST['content'] ?? '';
    $file_path = null;
    $file_type = null;

    if (!$receiver_id) {
        echo json_encode(['error' => 'Missing receiver_id']);
        exit();
    }

    // Handle File Upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/chat/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_path = $target_file;
            $file_type = $_FILES['file']['type'];
            
            // If content is empty and we have a file, set content to filename
            if (empty($content)) {
                $content = "[File: " . $_FILES['file']['name'] . "]";
            }
        }
    }

    if (empty($content) && !$file_path) {
        echo json_encode(['error' => 'Empty message']);
        exit();
    }

    $is_note = isset($_POST['is_note']) && $_POST['is_note'] == '1' ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content, file_path, file_type, is_note) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$current_user_id, $receiver_id, $content, $file_path, $file_type, $is_note])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Failed to send message']);
    }
    exit();
}

if ($action === 'toggle_status') {
    $other_id = $_POST['user_id'] ?? 0;
    $new_status = $_POST['status'] ?? 'open';
    
    if (!$other_id) {
        echo json_encode(['error' => 'Missing user_id']);
        exit();
    }

    $user1 = min($current_user_id, $other_id);
    $user2 = max($current_user_id, $other_id);

    $stmt = $pdo->prepare("
        INSERT INTO conversation_status (user1_id, user2_id, status) 
        VALUES (?, ?, ?) 
        ON DUPLICATE KEY UPDATE status = VALUES(status)
    ");
    
    if ($stmt->execute([$user1, $user2, $new_status])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Failed to update status']);
    }
    exit();
}

echo json_encode(['error' => 'Invalid action']);
