<?php
require_once 'includes/db.php';
session_start();

// Ensure only landlords can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    header("Location: login.php");
    exit();
}

// Fetch landlord's properties
/** @var PDO $pdo */
$stmt = $pdo->prepare(
    "SELECT p.*, 
           (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as primary_image
    FROM properties p 
    WHERE landlord_id = ? 
    ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
$active_listings = count($properties);

// Fetch total views
$stmt_views = $pdo->prepare("SELECT SUM(views) as total_views FROM properties WHERE landlord_id = ?");
$stmt_views->execute([$_SESSION['user_id']]);
$total_views = $stmt_views->fetch()['total_views'] ?? 0;

// Fetch total viewing requests
$stmt_requests = $pdo->prepare(
    "SELECT COUNT(*) as total_requests 
    FROM viewing_requests vr
    JOIN properties p ON vr.property_id = p.id
    WHERE p.landlord_id = ?"
);
$stmt_requests->execute([$_SESSION['user_id']]);
$total_requests = $stmt_requests->fetch()['total_requests'] ?? 0;

// Fetch unread messages
$stmt_msgs = $pdo->prepare("SELECT COUNT(*) as unread FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt_msgs->execute([$_SESSION['user_id']]);
$unread_count = $stmt_msgs->fetch()['unread'] ?? 0;

// Fetch all viewing requests for this landlord's properties
$stmt_view_reqs = $pdo->prepare(
    "SELECT vr.*, p.title as property_title, u.name as renter_name
    FROM viewing_requests vr
    JOIN properties p ON vr.property_id = p.id
    JOIN users u ON vr.user_id = u.id
    WHERE p.landlord_id = ?
    ORDER BY vr.created_at DESC"
);
$stmt_view_reqs->execute([$_SESSION['user_id']]);
$view_requests = $stmt_view_reqs->fetchAll(PDO::FETCH_ASSOC);

// Handle status updates
if (isset($_GET['action']) && isset($_GET['request_id'])) {
    $req_id = $_GET['request_id'];
    $new_status = $_GET['action'] === 'confirm' ? 'confirmed' : ($_GET['action'] === 'cancel' ? 'cancelled' : '');
    
    if ($new_status) {
        $stmt_update = $pdo->prepare(
            "UPDATE viewing_requests vr
            JOIN properties p ON vr.property_id = p.id
            SET vr.status = ?
            WHERE vr.id = ? AND p.landlord_id = ?"
        );
        $stmt_update->execute([$new_status, $req_id, $_SESSION['user_id']]);
        header("Location: landlord_dashboard.php");
        exit();
    }
}

// Handle property deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    $stmt_media = $pdo->prepare("SELECT file_path FROM property_media WHERE property_id = ?");
    $stmt_media->execute([$delete_id]);
    $files = $stmt_media->fetchAll();
    foreach ($files as $file) {
        if (!empty($file['file_path']) && file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }
    }
    
    $stmt_del = $pdo->prepare("DELETE FROM properties WHERE id = ? AND landlord_id = ?");
    if ($stmt_del->execute([$delete_id, $_SESSION['user_id']])) {
        header("Location: landlord_dashboard.php?deleted=1");
        exit();
    }
}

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
    .sidebar-nav a.active i {
        color: #1e40af;
    }
    
    .dashboard-main {
        padding: var(--space-8) var(--space-10);
    }
    .container-fluid {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
    }
    
    .dashboard-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: var(--space-8);
    }
    .dashboard-topbar h1 {
        font-size: 32px;
        font-weight: 800;
        margin: 0 0 8px;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .dashboard-topbar p {
        margin: 0;
        color: #64748b;
        font-size: 16px;
    }
    
    .dashboard-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-4);
        margin-bottom: var(--space-8);
    }
    .stat-card {
        background: white;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: var(--space-5);
        display: flex;
        flex-direction: column;
        gap: var(--space-4);
        transition: transform 0.2s ease;
    }
    .stat-card:hover { transform: translateY(-2px); }
    .stat-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
    }
    .stat-content h3 {
        font-size: 36px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        letter-spacing: -0.04em;
    }
    .stat-content p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }
    
    .panel {
        background: white;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        margin-bottom: var(--space-6);
    }
    .panel-header {
        padding: var(--space-6);
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .panel-header h3 { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
    .panel-body { padding: var(--space-6); }
    
    .dashboard-table { width: 100%; border-collapse: collapse; }
    .dashboard-table th, .dashboard-table td {
        padding: 16px;
        border-bottom: 1px solid var(--color-border);
        text-align: left;
    }
    .dashboard-table th {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        background: #f8fafc;
    }
    .dashboard-table td { font-size: 14px; }
    
    .dashboard-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: var(--space-6);
    }
    .property-card {
        background: white;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }
    .property-card-img-container { position: relative; height: 200px; background: #f1f5f9; }
    .property-card-img { width: 100%; height: 100%; object-fit: cover; }
    .price-badge {
        position: absolute;
        top: 16px; right: 16px;
        background: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
    }
    .property-card-content { padding: var(--space-5); }
    .property-card-content h4 { margin-bottom: 8px; font-size: 18px; }
    .property-meta { display: flex; gap: 12px; color: #64748b; font-size: 14px; margin-bottom: 16px; }
    .property-actions { display: flex; gap: 8px; }
    
    .dashboard-notifications {
        position: fixed;
        top: 100px; right: 24px;
        z-index: 1000; width: 350px;
    }
    
    @media (max-width: 1024px) {
        .dashboard-shell { grid-template-columns: 1fr; }
        .dashboard-sidebar { height: auto; position: relative; border-right: none; border-bottom: 1px solid var(--color-border); }
        .dashboard-main { padding: var(--space-6) var(--space-4); }
        .dashboard-stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .dashboard-stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="dashboard-wrapper">
    <?php if(isset($_GET['success']) || isset($_GET['updated']) || isset($_GET['deleted'])): ?>
        <div class="dashboard-notifications">
            <?php if(isset($_GET['success'])): ?>
                <div style="background: var(--color-success); color: white; padding: 16px; border-radius: 8px; margin-bottom: 12px; box-shadow: var(--shadow-md); display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="check-circle"></i> <span>Property added!</span>
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['updated'])): ?>
                <div style="background: var(--color-primary); color: white; padding: 16px; border-radius: 8px; margin-bottom: 12px; box-shadow: var(--shadow-md); display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="info"></i> <span>Property updated!</span>
                </div>
            <?php endif; ?>
            <?php if(isset($_GET['deleted'])): ?>
                <div style="background: var(--color-error); color: white; padding: 16px; border-radius: 8px; margin-bottom: 12px; box-shadow: var(--shadow-md); display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="trash-2"></i> <span>Property deleted.</span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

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
                    <li><a href="landlord_dashboard.php" class="active"><i data-lucide="layout-dashboard"></i>Dashboard</a></li>
                    <li><a href="listings.php"><i data-lucide="grid"></i>All Listings</a></li>
                    <li><a href="add_property.php"><i data-lucide="plus-circle"></i>New Listing</a></li>
                    <li><a href="landlord_dashboard.php#requests"><i data-lucide="calendar"></i>Viewing Requests</a></li>
                    <li><a href="chat.php"><i data-lucide="message-square"></i>Messages</a></li>
                    <li><a href="landlord_dashboard.php#stats"><i data-lucide="bar-chart-2"></i>Analytics</a></li>
                    <li><a href="logout.php"><i data-lucide="log-out"></i>Sign Out</a></li>
                </ul>
            </nav>
        </aside>

        <main class="dashboard-main">
            <div class="container-fluid">
                <section class="dashboard-topbar">
                    <div>
                        <h1>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
                        <p>Manage your properties, view requests, and track performance.</p>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <a href="add_property.php" class="btn btn-primary" style="height: 48px; display: flex; align-items: center; padding: 0 24px; font-weight: 600;">
                            <i data-lucide="plus" style="width: 18px; height: 18px; margin-right: 8px;"></i> Add Property
                        </a>
                    </div>
                </section>

                <section class="dashboard-stats-grid" id="stats">
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background: rgba(59,130,246,0.1); color: #3b82f6;">
                            <i data-lucide="home"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= $active_listings ?></h3>
                            <p>Active Listings</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background: rgba(234,179,8,0.1); color: #eab308;">
                            <i data-lucide="eye"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= $total_views ?></h3>
                            <p>Total Views</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background: rgba(34,197,94,0.1); color: #22c55e;">
                            <i data-lucide="calendar"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= $total_requests ?></h3>
                            <p>Requests</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background: rgba(249,115,22,0.1); color: #f97316;">
                            <i data-lucide="message-square"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?= $unread_count ?></h3>
                            <p>Unread Messages</p>
                        </div>
                    </div>
                </section>

                <div class="panel" id="requests">
                    <div class="panel-header">
                        <h3>Recent Viewing Requests</h3>
                        <a href="#" class="btn btn-ghost" style="color: var(--color-primary);">View All</a>
                    </div>
                    <div class="panel-body" style="padding: 0;">
                        <?php if (empty($view_requests)): ?>
                            <div style="padding: 48px; text-align: center; color: #64748b;">
                                <i data-lucide="calendar-x" style="width: 48px; height: 48px; margin-bottom: 16px;"></i>
                                <p>No viewing requests yet.</p>
                            </div>
                        <?php else: ?>
                            <div style="overflow-x: auto;">
                                <table class="dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Renter</th>
                                            <th>Property</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th style="text-align: right;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($view_requests as $req): ?>
                                            <tr>
                                                <td style="font-weight: 600;"><?= htmlspecialchars($req['renter_name']) ?></td>
                                                <td><?= htmlspecialchars($req['property_title']) ?></td>
                                                <td>
                                                    <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; background: <?= $req['status'] === 'confirmed' ? '#dcfce7' : ($req['status'] === 'cancelled' ? '#fee2e2' : '#f1f5f9') ?>; color: <?= $req['status'] === 'confirmed' ? '#166534' : ($req['status'] === 'cancelled' ? '#991b1b' : '#475569') ?>;">
                                                        <?= ucfirst($req['status']) ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M d', strtotime($req['created_at'])) ?></td>
                                                <td style="text-align: right;">
                                                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                                        <?php if ($req['status'] === 'pending'): ?>
                                                            <a href="landlord_dashboard.php?action=confirm&request_id=<?= $req['id'] ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">Confirm</a>
                                                        <?php endif; ?>
                                                        <a href="chat.php?user_id=<?= $req['user_id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">Chat</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-top: 48px; margin-bottom: 24px;">
                    <h3 style="font-size: 24px; font-weight: 800;">My Properties</h3>
                </div>

                <?php if (empty($properties)): ?>
                    <div class="panel" style="padding: 48px; text-align: center;">
                        <i data-lucide="inbox" style="width: 48px; height: 48px; color: #cbd5e1; margin-bottom: 16px;"></i>
                        <p>You haven't listed any properties yet.</p>
                        <a href="add_property.php" class="btn btn-primary" style="margin-top: 16px;">Add Your First Listing</a>
                    </div>
                <?php else: ?>
                    <div class="dashboard-cards-grid">
                        <?php foreach ($properties as $prop): ?>
                            <div class="property-card">
                                <div class="property-card-img-container">
                                    <?php if (!empty($prop['primary_image'])): ?>
                                        <img src="<?= htmlspecialchars($prop['primary_image']) ?>" class="property-card-img">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                                            <i data-lucide="image" style="width: 48px; height: 48px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="price-badge">GHS <?= number_format($prop['price']) ?></div>
                                </div>
                                <div class="property-card-content">
                                    <h4 style="margin: 0 0 4px;"><?= htmlspecialchars($prop['title']) ?></h4>
                                    <p style="font-size: 14px; color: #64748b; margin-bottom: 16px;"><?= htmlspecialchars($prop['location']) ?></p>
                                    <div class="property-meta">
                                        <span><i data-lucide="bed" style="width: 16px; vertical-align: text-bottom;"></i> <?= $prop['bedrooms'] ?></span>
                                        <span><i data-lucide="bath" style="width: 16px; vertical-align: text-bottom;"></i> <?= $prop['bathrooms'] ?></span>
                                    </div>
                                    <div class="property-actions">
                                        <a href="property.php?id=<?= $prop['id'] ?>" class="btn btn-secondary" style="flex: 1; padding: 8px;">View</a>
                                        <a href="edit_property.php?id=<?= $prop['id'] ?>" class="btn btn-secondary" style="flex: 1; padding: 8px;">Edit</a>
                                        <button onclick="confirmDelete(<?= $prop['id'] ?>)" class="btn btn-ghost" style="padding: 8px; color: #ef4444; border: 1px solid #fee2e2;">Delete</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
        window.location.href = 'landlord_dashboard.php?delete_id=' + id;
    }
}
document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
