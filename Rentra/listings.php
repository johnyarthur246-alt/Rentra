<?php 
require_once 'includes/db.php';
session_start();

// Fetch properties from database
$stmt = $pdo->prepare("
    SELECT p.*, 
           (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as primary_image
    FROM properties p
    ORDER BY created_at DESC
");
$stmt->execute();
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php'; 
?>

<style>
    .listings-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: var(--space-4);
        margin: var(--space-4) 0 var(--space-8);
    }
    
    .sidebar-filters {
        position: sticky;
        top: 100px;
        background: var(--color-surface);
        padding: var(--space-3);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        height: max-content;
    }
    
    .filter-section {
        margin-bottom: var(--space-3);
        padding-bottom: var(--space-3);
        border-bottom: 1px solid var(--color-border);
    }
    .filter-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .filter-title {
        font-weight: 600;
        margin-bottom: var(--space-2);
        color: var(--color-primary-dark);
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--color-text-muted);
    }
    
    .listings-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--space-3);
    }
    
    .view-toggles {
        display: flex;
        gap: 8px;
    }
    .view-toggle {
        padding: 8px;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        cursor: pointer;
        color: var(--color-text-muted);
    }
    .view-toggle.active {
        background: var(--color-primary-light);
        color: var(--color-primary-dark);
        border-color: var(--color-primary);
    }

    .property-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--space-3);
    }
    
    /* Reused card styles from index.php could be in components.css, but redefining essential parts here if needed, 
       actually they should pick up from components.css and base.css */
    .property-card .card-img {
        height: 200px;
        background-color: var(--color-border);
        position: relative;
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

    @media (max-width: 1024px) {
        .listings-layout { grid-template-columns: 1fr; }
        .sidebar-filters { position: static; display: none; /* In a real app, toggle with a button */ }
        .property-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .property-grid { grid-template-columns: 1fr; }
        .listings-header { flex-direction: column; align-items: flex-start; gap: var(--space-2); }
    }

    /* View Mode Overrides */
    .property-grid.view-list {
        grid-template-columns: 1fr;
    }
    .property-grid.view-list .property-card {
        display: flex;
        flex-direction: row;
        height: 200px;
    }
    .property-grid.view-list .property-card .card-img {
        width: 300px;
        height: 100%;
    }
    .property-grid.view-list .property-card .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: var(--space-4);
    }
    .property-grid.view-list .property-description {
        display: block !important;
        margin: 12px 0;
        font-size: 14px;
        color: var(--color-text-muted);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .property-description {
        display: none;
    }
    .property-type-badge {
        display: inline-block;
        background: var(--color-primary-light);
        color: var(--color-primary);
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .property-grid.view-map {
        display: block;
    }
    #map-placeholder {
        display: none;
        height: 600px;
        background: #e2e8f0;
        border-radius: var(--radius-lg);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px dashed var(--color-border);
    }
</style>

<div class="container">
    <div class="listings-layout">
        <!-- Sidebar Filters -->
        <aside class="sidebar-filters">
            <div class="filter-section">
                <div class="filter-title">Property Type</div>
                <label class="checkbox-group"><input type="checkbox"> Studio</label>
                <label class="checkbox-group"><input type="checkbox"> 1 Bedroom</label>
                <label class="checkbox-group"><input type="checkbox"> 2 Bedrooms</label>
                <label class="checkbox-group"><input type="checkbox"> House</label>
                <label class="checkbox-group"><input type="checkbox"> Office</label>
            </div>
            
            <div class="filter-section">
                <div class="filter-title">Price Range (GHS)</div>
                <input type="range" style="width: 100%; margin-bottom: 8px;">
                <div class="d-flex justify-between" style="font-size: 14px; color: var(--color-text-muted);">
                    <span>0</span>
                    <span>10,000+</span>
                </div>
            </div>
            
            <div class="filter-section">
                <div class="filter-title">Bedrooms</div>
                <select class="form-control">
                    <option>Any</option>
                    <option>1+</option>
                    <option>2+</option>
                    <option>3+</option>
                </select>
            </div>
            
            <div class="filter-section">
                <div class="filter-title">Amenities</div>
                <label class="checkbox-group"><input type="checkbox"> WiFi</label>
                <label class="checkbox-group"><input type="checkbox"> Parking</label>
                <label class="checkbox-group"><input type="checkbox"> Generator</label>
                <label class="checkbox-group"><input type="checkbox"> Water Tank</label>
            </div>
            
            <button class="btn btn-primary" style="width: 100%; margin-top: var(--space-2);">Apply Filters</button>
        </aside>
        
        <!-- Main Content -->
        <main>
            <div class="listings-header">
                <h3>Showing <?= count($properties) ?> properties in Takoradi</h3>
                <div class="d-flex align-center" style="gap: var(--space-3);">
                    <select class="form-control" style="width: auto; height: 36px; padding: 0 8px;">
                        <option>Newest First</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Most Viewed</option>
                    </select>
                    <div class="view-toggles">
                        <button class="view-toggle active" onclick="setView('grid', this)"><i data-lucide="grid"></i></button>
                        <button class="view-toggle" onclick="setView('list', this)"><i data-lucide="list"></i></button>
                        <button class="view-toggle" onclick="setView('map', this)"><i data-lucide="map"></i></button>
                    </div>
                </div>
            </div>
            
            <div class="property-grid" id="property-display">
                <?php if (empty($properties)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: var(--color-surface); border-radius: var(--radius-lg); border: 1px dashed var(--color-border);">
                        <i data-lucide="home" style="width: 48px; height: 48px; color: var(--color-text-muted); margin-bottom: 16px;"></i>
                        <p>No properties found. Check back later!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($properties as $prop): ?>
                    <div class="card property-card">
                        <a href="property.php?id=<?= $prop['id'] ?>" style="text-decoration: none; color: inherit; display: block; height: 100%;">
                            <div class="card-img" style="background-image: url('<?= $prop['primary_image'] ? htmlspecialchars($prop['primary_image']) : 'https://via.placeholder.com/400x300?text=No+Image' ?>'); background-size: cover; background-position: center;">
                                <span class="badge badge-verified card-badge"><i data-lucide="check-circle" style="width: 14px; margin-right: 4px;"></i> Verified</span>
                                <div class="card-fav"><i data-lucide="heart"></i></div>
                            </div>
                            <div class="card-body">
                                <div class="property-type-badge"><?= htmlspecialchars($prop['type']) ?></div>
                                <h3 style="font-size: 20px;"><?= htmlspecialchars($prop['title']) ?></h3>
                                <p style="margin-bottom: 4px;"><i data-lucide="map-pin" style="width: 16px; display: inline-block;"></i> <?= htmlspecialchars($prop['location']) ?></p>
                                <div class="property-description"><?= htmlspecialchars($prop['description']) ?></div>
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

            <div id="map-placeholder">
                <i data-lucide="map-pin" style="width: 64px; height: 64px; color: var(--color-primary); margin-bottom: 16px; opacity: 0.5;"></i>
                <h2>Interactive Map View</h2>
                <p style="color: var(--color-text-muted);">Switching to geographic browsing mode...</p>
                <div class="btn btn-primary" style="margin-top: 24px;">Explore on Map</div>
            </div>
            
            <div class="text-center mt-4">
                <button class="btn btn-secondary">Load More</button>
            </div>
        </main>
    </div>
</div>

<script>
    function setView(viewType, btn) {
        const display = document.getElementById('property-display');
        const mapPlaceholder = document.getElementById('map-placeholder');
        
        // Update active button
        document.querySelectorAll('.view-toggle').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        // Reset classes
        display.classList.remove('view-list', 'view-map');
        display.style.display = 'grid';
        mapPlaceholder.style.display = 'none';
        
        if (viewType === 'list') {
            display.classList.add('view-list');
        } else if (viewType === 'map') {
            display.style.display = 'none';
            mapPlaceholder.style.display = 'flex';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
