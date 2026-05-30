<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$image_id = $_POST['image_id'] ?? 0;
$property_id = $_POST['property_id'] ?? 0;

if (!$image_id || !$property_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing image_id or property_id']);
    exit();
}

try {
    // Verify property ownership
    $stmt_prop = $pdo->prepare("SELECT landlord_id FROM properties WHERE id = ?");
    $stmt_prop->execute([$property_id]);
    $prop = $stmt_prop->fetch();
    
    if (!$prop || $prop['landlord_id'] != $_SESSION['user_id']) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Property access denied']);
        exit();
    }
    
    // Get image info
    $stmt_img = $pdo->prepare("SELECT file_path FROM property_media WHERE id = ? AND property_id = ?");
    $stmt_img->execute([$image_id, $property_id]);
    $image = $stmt_img->fetch();
    
    if (!$image) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Image not found']);
        exit();
    }
    
    // Delete from database
    $stmt_del = $pdo->prepare("DELETE FROM property_media WHERE id = ? AND property_id = ?");
    $stmt_del->execute([$image_id, $property_id]);
    
    // Delete file from server
    if (file_exists($image['file_path'])) {
        unlink($image['file_path']);
    }
    
    echo json_encode(['success' => true, 'message' => 'Image deleted successfully']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
