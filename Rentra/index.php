<?php 
require_once 'includes/db.php';
session_start();

// Fetch featured properties (latest 3)
/** @var PDO $pdo */
$stmt = $pdo->prepare("
    SELECT p.*, 
           (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as primary_image
    FROM properties p
    ORDER BY created_at DESC
    LIMIT 3
");
$stmt->execute();
$featured_properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php'; 
?>

<style>
    .hero {
        min-height: 85vh;
        display: flex;
        align-items: center;
        background-color: var(--color-bg);
        position: relative;
        overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: radial-gradient(circle at top right, var(--color-primary-light) 0%, transparent 50%);
        opacity: 0.5;
        z-index: 0;
    }
    .hero-content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 55% 45%;
        align-items: center;
        gap: var(--space-4);
    }
    .hero-text h1 {
        margin-bottom: var(--space-3);
    }
    .hero-text p {
        font-size: var(--font-size-lg);
        margin-bottom: var(--space-4);
    }
    .hero-buttons {
        display: flex;
        gap: var(--space-2);
        margin-bottom: var(--space-4);
    }
    .trust-indicators {
        display: flex;
        gap: var(--space-3);
    }
    .trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: var(--font-size-sm);
        color: var(--color-text-muted);
    }
    .trust-item i {
        color: var(--color-success);
    }
    
    .hero-image-collage {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--space-2);
        height: 500px;
    }
    .hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: var(--radius-lg);
    }
    .hero-img.tall { grid-row: span 2; }
    
    .search-bar-container {
        max-width: 900px;
        margin: -40px auto var(--space-6);
        position: relative;
        z-index: 10;
        padding: 0 var(--space-3);
    }
    .smart-search {
        background: var(--color-surface);
        padding: var(--space-3);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        display: grid;
        grid-template-columns: 2fr 1.5fr 1.5fr auto;
        gap: var(--space-2);
        align-items: end;
    }
    .quick-filters {
        margin-top: var(--space-2);
        display: flex;
        gap: var(--space-1);
        flex-wrap: wrap;
    }
    
    .section-title {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: var(--space-4);
    }
    
    .property-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-3);
    }
    .property-card .card-img {
        height: 200px;
        background-color: var(--color-border);
        position: relative;
    }
    .property-card .card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .card-badge {
        position: absolute;
        top: var(--space-2);
        left: var(--space-2);
    }
    .card-fav {
        position: absolute;
        top: var(--space-2);
        right: var(--space-2);
        background: var(--color-surface);
        border-radius: var(--radius-full);
        padding: 8px;
        display: flex;
        color: var(--color-text-muted);
        cursor: pointer;
    }
    .property-card .card-body {
        padding: var(--space-2);
    }
    .property-price {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--color-primary);
        margin: var(--space-1) 0;
    }
    .property-meta {
        display: flex;
        gap: var(--space-2);
        color: var(--color-text-muted);
        font-size: var(--font-size-sm);
        margin-bottom: var(--space-2);
    }
    .property-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .how-it-works {
        background-color: #EEF3FF;
        padding: var(--space-8) 0;
        margin: var(--space-8) 0;
    }
    .steps-flow {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-4);
        text-align: center;
    }
    .step-icon {
        width: 80px;
        height: 80px;
        background: var(--color-surface);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto var(--space-2);
        color: var(--color-primary);
        font-size: 32px;
        box-shadow: var(--shadow-sm);
    }
    
    .trust-section {
        padding: var(--space-6) 0;
    }
    .trust-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-3);
    }
    .trust-card {
        padding: var(--space-3);
        text-align: center;
    }
    .trust-card i {
        color: var(--color-primary);
        margin-bottom: var(--space-2);
        width: 48px;
        height: 48px;
    }

    @media (max-width: 1024px) {
        .hero-content { grid-template-columns: 1fr; text-align: center; }
        .hero-buttons { justify-content: center; }
        .trust-indicators { justify-content: center; }
        .hero-image-collage { display: none; }
        .smart-search { grid-template-columns: 1fr 1fr; }
        .property-grid { grid-template-columns: repeat(2, 1fr); }
        .trust-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .smart-search { grid-template-columns: 1fr; }
        .property-grid { grid-template-columns: 1fr; }
        .steps-flow { grid-template-columns: 1fr; }
        .trust-grid { grid-template-columns: 1fr; }
    }
</style>

<section class="hero">
    <div class="container hero-content">
        <div class="hero-text">
            <h1>Find Your Perfect Home in Takoradi</h1>
            <p>Browse 1,000+ verified listings. No scams, no agents fees, no stress.</p>
            <div class="hero-buttons">
                <a href="listings.php" class="btn btn-primary">Browse Listings</a>
                <a href="<?= (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'landlord') ? 'add_property.php' : 'register.php' ?>" class="btn btn-secondary">List Your Property</a>
            </div>
            <div class="trust-indicators">
                <div class="trust-item"><i data-lucide="shield-check"></i> ID Verified</div>
                <div class="trust-item"><i data-lucide="home"></i> 1,200+ Properties</div>
                <div class="trust-item"><i data-lucide="star"></i> 4.8 ★ Avg Rating</div>
            </div>
        </div>
        <div class="hero-image-collage">
            <img src="hero-tall.png" class="hero-img tall" alt="Luxury Apartment">
            <img src="hero-square-1.png" class="hero-img" alt="Modern Villa">
            <img src="hero-square-2.png" class="hero-img" alt="Contemporary Loft">
        </div>
    </div>
</section>

<div class="search-bar-container">
    <form class="smart-search" action="listings.php" method="GET">
        <div class="form-group">
            <label class="form-label">Location</label>
            <input type="text" class="form-control" placeholder="E.g. Beach Road">
        </div>
        <div class="form-group">
            <label class="form-label">Property Type</label>
            <select class="form-control">
                <option>All Types</option>
                <option>Studio</option>
                <option>1 Bedroom</option>
                <option>2 Bedrooms</option>
                <option>House</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Max Price (GHS)</label>
            <input type="number" class="form-control" placeholder="Any">
        </div>
        <button type="submit" class="btn btn-primary" style="height: 48px; width: 100%;">
            <i data-lucide="search" style="margin-right: 8px;"></i> Search
        </button>
    </form>
    <div class="quick-filters">
        <span class="badge" style="background: var(--color-surface); border: 1px solid var(--color-border); cursor: pointer;">Near Beach Road</span>
        <span class="badge" style="background: var(--color-surface); border: 1px solid var(--color-border); cursor: pointer;">Anaji</span>
        <span class="badge" style="background: var(--color-surface); border: 1px solid var(--color-border); cursor: pointer;">Kwesimintsim</span>
        <span class="badge" style="background: var(--color-surface); border: 1px solid var(--color-border); cursor: pointer;">Fijai</span>
    </div>
</div>

<section class="container mt-4">
    <div class="section-title">
        <h2>Featured Properties</h2>
        <a href="listings.php">View All &rarr;</a>
    </div>
    
    <div class="property-grid">
        <?php if (empty($featured_properties)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: var(--color-surface); border-radius: var(--radius-lg); border: 1px dashed var(--color-border);">
                <i data-lucide="home" style="width: 48px; height: 48px; color: var(--color-text-muted); margin-bottom: 16px;"></i>
                <p>No featured properties yet. Be the first to list!</p>
            </div>
        <?php else: ?>
            <?php foreach ($featured_properties as $prop): ?>
            <div class="card property-card">
                <a href="property.php?id=<?= $prop['id'] ?>" style="text-decoration: none; color: inherit; display: block;">
                    <div class="card-img" style="background-image: url('<?= $prop['primary_image'] ? htmlspecialchars($prop['primary_image']) : 'https://via.placeholder.com/400x300?text=No+Image' ?>'); background-size: cover; background-position: center;">
                        <span class="badge badge-verified card-badge"><i data-lucide="check-circle" style="width: 14px; margin-right: 4px;"></i> Verified</span>
                        <div class="card-fav"><i data-lucide="heart"></i></div>
                    </div>
                    <div class="card-body">
                        <h3><?= htmlspecialchars($prop['title']) ?></h3>
                        <p style="margin-bottom: 8px;"><i data-lucide="map-pin" style="width: 16px; display: inline-block;"></i> <?= htmlspecialchars($prop['location']) ?></p>
                        <div class="property-price">GHS <?= number_format($prop['price'], 2) ?> <span style="font-size: 14px; font-weight: normal; color: var(--color-text-muted);">/ month</span></div>
                        <div class="property-meta">
                            <span><i data-lucide="bed"></i> <?= $prop['bedrooms'] ?> Beds</span>
                            <span><i data-lucide="bath"></i> <?= $prop['bathrooms'] ?> Baths</span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<section id="how-it-works" class="how-it-works">
    <div class="container">
        <h2 class="text-center" style="margin-bottom: var(--space-6);">How Rentra Works</h2>
        <div class="steps-flow">
            <div class="step">
                <div class="step-icon"><i data-lucide="search"></i></div>
                <h3>1. Search</h3>
                <p>Find verified properties matching your budget.</p>
            </div>
            <div class="step">
                <div class="step-icon"><i data-lucide="calendar"></i></div>
                <h3>2. Book a Viewing</h3>
                <p>Schedule a visit or view online instantly.</p>
            </div>
            <div class="step">
                <div class="step-icon"><i data-lucide="check-circle"></i></div>
                <h3>3. Direct Contact</h3>
                <p>Chat directly with landlords and close the deal.</p>
            </div>
        </div>
    </div>
</section>

<section class="container trust-section">
    <h2 class="text-center" style="margin-bottom: var(--space-4);">Why Choose Rentra?</h2>
    <div class="trust-grid">
        <div class="card trust-card">
            <i data-lucide="fingerprint"></i>
            <h3>ID Verification</h3>
            <p>Every landlord is government ID verified for your safety.</p>
        </div>
        <div class="card trust-card">
            <i data-lucide="message-circle"></i>
            <h3>Direct Chat</h3>
            <p>Connect instantly with landlords without middlemen.</p>
        </div>
        <div class="card trust-card">
            <i data-lucide="shield"></i>
            <h3>Verified Listings</h3>
            <p>No fake photos. No duplicate scams.</p>
        </div>
        <div class="card trust-card">
            <i data-lucide="headset"></i>
            <h3>24/7 Support</h3>
            <p>Our Takoradi-based team is always ready to help.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
