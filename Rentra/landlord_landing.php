<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT COUNT(*) as total_listings FROM properties WHERE landlord_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_listings = $stmt->fetch()['total_listings'] ?? 0;

$stmt = $pdo->prepare(
    "SELECT COUNT(*) as total_requests 
     FROM viewing_requests vr
     JOIN properties p ON vr.property_id = p.id
     WHERE p.landlord_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$total_requests = $stmt->fetch()['total_requests'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as unread_messages FROM messages WHERE receiver_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$unread_messages = $stmt->fetch()['unread_messages'] ?? 0;

include 'includes/header.php';
?>

<div class="container" style="margin: var(--space-8) auto; min-height: 70vh;">
    <section style="background: linear-gradient(135deg, rgba(14,165,233,0.12), rgba(59,130,246,0.12)), white; border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: var(--space-7); box-shadow: var(--shadow-md); margin-bottom: var(--space-6);">
        <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: var(--space-6); align-items: center;">
            <div>
                <span style="display:inline-block; padding: 10px 16px; border-radius: 999px; background: rgba(59,130,246,0.12); color: #1d4ed8; font-weight: 700; font-size: 0.9rem; margin-bottom: var(--space-4);">Landlord Portal</span>
                <h1 style="font-size: clamp(2.5rem, 3.5vw, 4rem); margin: 0 0 var(--space-4); line-height: 1.05; color: var(--color-primary-dark);">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
                <p style="max-width: 720px; color: var(--color-text-muted); font-size: 1rem; line-height: 1.8;">Your landlord dashboard is ready. Manage listings, respond to viewing requests, and stay connected with renters from one simple workspace.</p>
                <div style="display: flex; flex-wrap: wrap; gap: var(--space-3); margin-top: var(--space-5);">
                    <a href="add_property.php" class="btn btn-primary">Add a New Listing</a>
                    <a href="landlord_dashboard.php" class="btn btn-secondary" style="background: var(--color-surface); color: var(--color-primary); border: 1px solid var(--color-border);">Go to Dashboard</a>
                </div>
            </div>
            <div style="display:grid; gap: var(--space-4);">
                <div style="background: var(--color-primary-light); border-radius: var(--radius-lg); padding: var(--space-5);">
                    <p style="margin: 0 0 8px; color: var(--color-text-muted); font-size: 0.92rem;">Listings live</p>
                    <h2 style="margin: 0; font-size: 2.5rem; color: var(--color-primary-dark);"><?= $total_listings ?></h2>
                </div>
                <div style="background: var(--color-surface); border-radius: var(--radius-lg); padding: var(--space-5);">
                    <p style="margin: 0 0 8px; color: var(--color-text-muted); font-size: 0.92rem;">New requests</p>
                    <h2 style="margin: 0; font-size: 2.5rem; color: var(--color-primary-dark);"><?= $total_requests ?></h2>
                </div>
                <div style="background: rgba(16,185,129,0.12); border-radius: var(--radius-lg); padding: var(--space-5);">
                    <p style="margin: 0 0 8px; color: var(--color-text-muted); font-size: 0.92rem;">Unread messages</p>
                    <h2 style="margin: 0; font-size: 2.5rem; color: #047857;"><?= $unread_messages ?></h2>
                </div>
            </div>
        </div>
    </section>

    <section style="display: grid; grid-template-columns: repeat(3, minmax(240px, 1fr)); gap: var(--space-5);">
        <article style="background: white; border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: var(--space-5); box-shadow: var(--shadow-sm);">
            <h3 style="margin-top:0;">Quick Actions</h3>
            <p style="color: var(--color-text-muted);">Create new rentals, update listings, and publish your property in seconds.</p>
            <ul style="margin: var(--space-4) 0 0; padding-left: 18px; color: var(--color-text);">
                <li>Post a new property</li>
                <li>Edit current listings</li>
                <li>Manage availability</li>
            </ul>
        </article>
        <article style="background: white; border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: var(--space-5); box-shadow: var(--shadow-sm);">
            <h3 style="margin-top:0;">Rental Requests</h3>
            <p style="color: var(--color-text-muted);">Review all incoming viewing requests faster and stay responsive to renters.</p>
            <ul style="margin: var(--space-4) 0 0; padding-left: 18px; color: var(--color-text);">
                <li>Confirm viewings</li>
                <li>Cancel or reschedule</li>
                <li>Message interested renters</li>
            </ul>
        </article>
        <article style="background: white; border: 1px solid var(--color-border); border-radius: var(--radius-xl); padding: var(--space-5); box-shadow: var(--shadow-sm);">
            <h3 style="margin-top:0;">Tenant Communication</h3>
            <p style="color: var(--color-text-muted);">Keep every renter conversation in one place so no message gets missed.</p>
            <ul style="margin: var(--space-4) 0 0; padding-left: 18px; color: var(--color-text);">
                <li>View unread messages</li>
                <li>Start new conversations</li>
                <li>Keep track of tenant history</li>
            </ul>
        </article>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
