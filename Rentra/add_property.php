<?php
require_once 'includes/db.php';
session_start();

// Ensure only landlords can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $location = $_POST['location'] ?? '';
    $price = $_POST['price'] ?? 0;
    $bedrooms = $_POST['bedrooms'] ?? 0;
    $bathrooms = $_POST['bathrooms'] ?? 0;
    $type = $_POST['type'] ?? '';
    $description = $_POST['description'] ?? '';

    if (empty($title) || empty($location) || empty($price) || empty($bedrooms) || empty($bathrooms) || empty($type)) {
        $error = "Please fill in all property details.";
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO properties (landlord_id, title, location, price, bedrooms, bathrooms, type, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $title, $location, $price, $bedrooms, $bathrooms, $type, $description]);
            $property_id = $pdo->lastInsertId();

            // Handle file uploads
            if (!empty($_FILES['media']['name'][0])) {
                $upload_dir = 'uploads/properties/';
                if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
                
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm'];

                foreach ($_FILES['media']['tmp_name'] as $key => $tmp_name) {
                    $file_name = $_FILES['media']['name'][$key];
                    $file_tmp = $_FILES['media']['tmp_name'][$key];
                    $file_type = $_FILES['media']['type'][$key];
                    $file_error = $_FILES['media']['error'][$key];

                    if ($file_error === UPLOAD_ERR_OK) {
                        if (in_array($file_type, $allowed_types)) {
                            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                            $new_filename = uniqid('prop_', true) . '.' . $ext;
                            $destination = $upload_dir . $new_filename;

                            if (move_uploaded_file($file_tmp, $destination)) {
                                $media_type = strpos($file_type, 'video') !== false ? 'video' : 'image';
                                $stmt_media = $pdo->prepare("INSERT INTO property_media (property_id, file_path, media_type) VALUES (?, ?, ?)");
                                $stmt_media->execute([$property_id, $destination, $media_type]);
                            }
                        }
                    }
                }
            }

            $pdo->commit();
            header("Location: landlord_dashboard.php?success=1");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

// Fetch unread messages for sidebar
$stmt_msgs = $pdo->prepare("SELECT COUNT(*) as unread FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt_msgs->execute([$_SESSION['user_id']]);
$unread_count = $stmt_msgs->fetch()['unread'] ?? 0;

include 'includes/header.php';
?>

<style>
    .dashboard-wrapper {
        background: #f8fafc;
        min-height: 100dvh;
        margin-top: -24px;
    }
    .dashboard-shell {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 0;
    }
    .dashboard-sidebar {
        background: white;
        border-right: 1px solid var(--color-border);
        padding: var(--space-8) var(--space-6);
        height: 100dvh;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .sidebar-brand {
        padding: 0 12px;
        margin-bottom: var(--space-8);
    }
    .sidebar-brand h2 {
        font-size: 22px;
        font-weight: 800;
        margin: 0;
        color: var(--color-primary-dark);
        letter-spacing: -0.02em;
    }
    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sidebar-nav li { margin-bottom: var(--space-2); }
    .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 14px 18px;
        border-radius: 12px;
        text-decoration: none;
        color: #64748b;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .sidebar-nav a:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .sidebar-nav a.active {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .dashboard-main {
        padding: var(--space-8) var(--space-10);
    }
    .container-fluid {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .form-card {
        background: white;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: var(--space-8);
        box-shadow: var(--shadow-sm);
    }
    
    @media (max-width: 1024px) {
        .dashboard-shell { grid-template-columns: 1fr; }
        .dashboard-sidebar { height: auto; position: relative; border-right: none; border-bottom: 1px solid var(--color-border); }
        .dashboard-main { padding: var(--space-6) var(--space-4); }
    }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <div class="sidebar-brand">
                <div>
                    <p style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.18em; color: var(--color-text-muted); margin-bottom: 8px;">Landlord Admin</p>
                    <h2>Rentra Dashboard</h2>
                </div>
            </div>
            <nav>
                <ul class="sidebar-nav">
                    <li><a href="landlord_dashboard.php"><i data-lucide="layout-dashboard"></i>Dashboard</a></li>
                    <li><a href="listings.php"><i data-lucide="grid"></i>All Listings</a></li>
                    <li><a href="add_property.php" class="active"><i data-lucide="plus-circle"></i>New Listing</a></li>
                    <li><a href="landlord_dashboard.php#requests"><i data-lucide="calendar"></i>Viewing Requests</a></li>
                    <li><a href="chat.php"><i data-lucide="message-square"></i>Messages</a></li>
                    <li><a href="landlord_dashboard.php#stats"><i data-lucide="bar-chart-2"></i>Analytics</a></li>
                    <li><a href="logout.php"><i data-lucide="log-out"></i>Sign Out</a></li>
                </ul>
            </nav>
        </aside>

        <main class="dashboard-main">
            <div class="container-fluid">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: var(--space-8);">
                    <div>
                        <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">Add New Property</h1>
                        <p style="color: #64748b;">List your property in Takoradi's largest housing network.</p>
                    </div>
                    <a href="landlord_dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>

                <?php if($error): ?>
                    <div style="background: var(--color-error); color: white; padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="alert-circle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="form-label">Property Title</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Modern 2-Bedroom Apartment in Airport Ridge">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <select name="location" class="form-control" required>
                                    <option value="">Select Location...</option>
                                    <option value="Airport Ridge">Airport Ridge</option>
                                    <option value="Beach Road">Beach Road</option>
                                    <option value="Anaji">Anaji</option>
                                    <option value="Kwesimintsim">Kwesimintsim</option>
                                    <option value="Tadi Central">Tadi Central</option>
                                    <option value="Fijai">Fijai</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Monthly Rent (GHS)</label>
                                <input type="number" name="price" class="form-control" required placeholder="1500">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4);">
                            <div class="form-group">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-control" required>
                                    <option value="Apartment">Apartment</option>
                                    <option value="House">House</option>
                                    <option value="Single Room">Single Room</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe your property..."></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Upload Media (Photos & Videos)</label>
                            <div style="border: 2px dashed #e2e8f0; padding: 32px; text-align: center; border-radius: 12px; background: #f8fafc;">
                                <i data-lucide="upload-cloud" style="width: 48px; height: 48px; color: #3b82f6; margin-bottom: 12px;"></i>
                                <p style="font-weight: 600;">Drag and drop or click to upload</p>
                                <input type="file" name="media[]" multiple accept="image/*,video/*" style="margin-top: 16px;">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; height: 56px; font-size: 18px; font-weight: 700; margin-top: 24px;">
                            Publish Listing
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') lucide.createIcons();
});
</script>

<?php include 'includes/footer.php'; ?>
