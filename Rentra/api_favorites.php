<?php
require_once 'includes/db.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];
$property_id = $_POST['property_id'] ?? 0;

if (!$property_id) {
    echo json_encode(['error' => 'Missing property_id']);
    exit();
}

// Check if already favorited
$stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
$stmt->execute([$user_id, $property_id]);
$favorite = $stmt->fetch();

if ($favorite) {
    // Remove from favorites
    $stmt_del = $pdo->prepare("DELETE FROM favorites WHERE id = ?");
    $stmt_del->execute([$favorite['id']]);
    echo json_encode(['success' => true, 'action' => 'removed']);
} else {
    // Add to favorites
    $stmt_add = $pdo->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?, ?)");
    $stmt_add->execute([$user_id, $property_id]);
    echo json_encode(['success' => true, 'action' => 'added']);
}
?>
