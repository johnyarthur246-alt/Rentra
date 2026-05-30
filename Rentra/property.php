<?php
require_once 'includes/db.php';
session_start();

$property_id = $_GET['id'] ?? 0;

if (!$property_id) {
    header("Location: index.php");
    exit();
}

// Fetch property details
$stmt = $pdo->prepare("
    SELECT p.*, u.name as landlord_name, u.phone as landlord_phone, u.profile_photo as landlord_photo, u.created_at as landlord_joined 
    FROM properties p 
    JOIN users u ON p.landlord_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$property_id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Property not found.");
}

// Increment view count (if not the landlord viewing their own property)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $property['landlord_id']) {
    $stmt_view = $pdo->prepare("UPDATE properties SET views = views + 1 WHERE id = ?");
    $stmt_view->execute([$property_id]);
}

// Handle Viewing Request
$request_message = '';
if (isset($_POST['request_viewing']) && isset($_SESSION['user_id'])) {
    $stmt_check = $pdo->prepare("SELECT id FROM viewing_requests WHERE property_id = ? AND user_id = ? AND status = 'pending'");
    $stmt_check->execute([$property_id, $_SESSION['user_id']]);
    if ($stmt_check->rowCount() == 0) {
        $stmt_req = $pdo->prepare("INSERT INTO viewing_requests (property_id, user_id, requested_date) VALUES (?, ?, NOW())");
        if ($stmt_req->execute([$property_id, $_SESSION['user_id']])) {
            $request_message = "Your viewing request has been sent successfully!";
        }
    } else {
        $request_message = "You already have a pending request for this property.";
    }
}

// Fetch media
$stmt_media = $pdo->prepare("SELECT * FROM property_media WHERE property_id = ? ORDER BY media_type, id");
$stmt_media->execute([$property_id]);
$media = $stmt_media->fetchAll(PDO::FETCH_ASSOC);

// If no media, use placeholder
if (empty($media)) {
    $media = [['file_path' => 'https://via.placeholder.com/800x500?text=No+Image', 'media_type' => 'image']];
}

$primary_media = $media[0];

// Check if favorited
$is_favorited = false;
if (isset($_SESSION['user_id'])) {
    $stmt_fav = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
    $stmt_fav->execute([$_SESSION['user_id'], $property_id]);
    $is_favorited = $stmt_fav->fetch() ? true : false;
}

include 'includes/header.php';
?>
<style>
    .gallery-hero {
        height: 500px;
        background-color: var(--color-border);
        margin-top: var(--space-4);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }
    .gallery-thumbs {
        display: flex;
        gap: var(--space-2);
        margin-top: var(--space-2);
        overflow-x: auto;
    }
    .gallery-thumb {
        width: 120px;
        height: 80px;
        background-color: var(--color-border);
        border-radius: var(--radius-sm);
        cursor: pointer;
        flex-shrink: 0;
    }
    .gallery-thumb.active {
        border: 2px solid var(--color-primary);
    }
    
    .property-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--space-6);
        margin: var(--space-6) 0 var(--space-8);
    }
    
    .breadcrumb {
        display: flex;
        gap: 8px;
        color: var(--color-text-muted);
        font-size: var(--font-size-sm);
        margin-bottom: var(--space-2);
    }
    
    .property-header h1 {
        margin-bottom: var(--space-1);
    }
    
    .key-stats {
        display: flex;
        gap: var(--space-4);
        margin: var(--space-4) 0;
        padding: var(--space-3);
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        flex-wrap: wrap;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }
    .stat-item i {
        color: var(--color-text-muted);
    }
    
    .tabs-nav {
        display: flex;
        gap: var(--space-4);
        border-bottom: 1px solid var(--color-border);
        margin-bottom: var(--space-4);
        overflow-x: auto;
    }
    .tab-btn {
        background: none;
        border: none;
        padding: var(--space-2) 0;
        font-family: var(--font-family);
        font-size: var(--font-size-base);
        font-weight: 600;
        color: var(--color-text-muted);
        cursor: pointer;
        border-bottom: 2px solid transparent;
    }
    .tab-btn.active {
        color: var(--color-primary);
        border-bottom-color: var(--color-primary);
    }
    
    .tab-content {
        margin-bottom: var(--space-6);
    }
    .amenities-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-3);
    }
    .amenity-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .sticky-panel {
        position: sticky;
        top: 100px;
        background: var(--color-surface);
        padding: var(--space-4);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--color-border);
    }
    .panel-price {
        font-size: var(--font-size-2xl);
        color: var(--color-primary);
        font-weight: 700;
        margin-bottom: var(--space-4);
    }
    .panel-price span {
        font-size: var(--font-size-base);
        color: var(--color-text-muted);
        font-weight: 400;
    }
    
    @media (max-width: 1024px) {
        .property-layout { grid-template-columns: 1fr; }
        .sticky-panel { position: static; margin-top: var(--space-4); }
    }
</style>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Takoradi</a> &gt; <a href="listings.php"><?= htmlspecialchars($property['location']) ?></a> &gt; <span><?= htmlspecialchars($property['title']) ?></span>
    </div>
    
    <div class="gallery-hero" id="main-hero" style="<?= $primary_media['media_type'] === 'image' ? "background-image: url('" . htmlspecialchars($primary_media['file_path']) . "');" : "" ?> background-size: cover; background-position: center;">
        <?php if ($primary_media['media_type'] === 'video'): ?>
            <video src="<?= htmlspecialchars($primary_media['file_path']) ?>" controls style="width: 100%; height: 100%; object-fit: cover;"></video>
        <?php endif; ?>
    </div>
    
    <?php if (count($media) > 1): ?>
    <div class="gallery-thumbs">
        <?php foreach ($media as $index => $m): ?>
            <div class="gallery-thumb <?= $index === 0 ? 'active' : '' ?>" 
                 data-src="<?= htmlspecialchars($m['file_path']) ?>" 
                 data-type="<?= htmlspecialchars($m['media_type']) ?>"
                 onclick="changeMainMedia(this)"
                 style="background-image: url('<?= $m['media_type'] === 'image' ? htmlspecialchars($m['file_path']) : '' ?>'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; background-color: var(--color-surface); box-shadow: inset 0 0 0 1px var(--color-border);">
                <?php if ($m['media_type'] === 'video'): ?>
                    <i data-lucide="play-circle" style="color: white; width: 32px; height: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));"></i>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div class="property-layout">
        <div class="main-details">
            <div class="property-header">
                <span class="badge badge-verified mb-4"><i data-lucide="check-circle" style="width: 14px; margin-right: 4px;"></i> Verified Property</span>
                <h1><?= htmlspecialchars($property['title']) ?></h1>
                <p><i data-lucide="map-pin" style="width: 18px; display: inline-block; vertical-align: text-bottom;"></i> <?= htmlspecialchars($property['location']) ?></p>
            </div>
            
            <div class="key-stats">
                <div class="stat-item"><i data-lucide="bed"></i> <?= htmlspecialchars($property['bedrooms']) ?> Bedrooms</div>
                <div class="stat-item"><i data-lucide="bath"></i> <?= htmlspecialchars($property['bathrooms']) ?> Bathrooms</div>
                <div class="stat-item"><i data-lucide="home"></i> <?= htmlspecialchars($property['type']) ?></div>
            </div>
            
            <div class="tabs-nav">
                <button class="tab-btn active" onclick="switchTab(this, 'tab-overview')">Overview</button>
                <button class="tab-btn" onclick="switchTab(this, 'tab-amenities')">Amenities</button>
                <button class="tab-btn" onclick="switchTab(this, 'tab-location')">Location</button>
                <button class="tab-btn" onclick="switchTab(this, 'tab-reviews')">Reviews</button>
                <button class="tab-btn" onclick="switchTab(this, 'tab-landlord')">Landlord</button>
            </div>
            
            <div class="tab-content" id="tab-overview">
                <h2>About this property</h2>
                <p>Welcome to this stunning modern apartment located in the heart of <?= htmlspecialchars($property['location']) ?>. Perfectly suited for young professionals or a small family, this property offers top-tier amenities and excellent security.</p>
                <p>The living room features large windows that allow for plenty of natural light. The kitchen is fully fitted with modern appliances. Both bedrooms are en-suite with built-in wardrobes.</p>
                

            </div>
            
            <div class="tab-content" id="tab-amenities" style="display: none;">
                <h2>Amenities</h2>
                <div class="amenities-grid mt-4">
                    <div class="amenity-item"><i data-lucide="wifi"></i> High-Speed WiFi</div>
                    <div class="amenity-item"><i data-lucide="zap"></i> Standby Generator</div>
                    <div class="amenity-item"><i data-lucide="shield-check"></i> 24/7 Security</div>
                    <div class="amenity-item"><i data-lucide="car"></i> Private Parking</div>
                    <div class="amenity-item"><i data-lucide="droplet"></i> Constant Water Supply</div>
                    <div class="amenity-item"><i data-lucide="wind"></i> Air Conditioning</div>
                </div>
            </div>

            <div class="tab-content" id="tab-location" style="display: none;">
                <h2>Location</h2>
                <div style="background: #e2e8f0; height: 300px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--color-text-muted); margin-top: 16px;">
                    <div style="text-align: center;">
                        <i data-lucide="map" style="width: 48px; height: 48px; margin-bottom: 8px;"></i>
                        <p>Map View Coming Soon</p>
                        <p style="font-size: 14px; margin-top: 4px;">Neighborhood: <?= htmlspecialchars($property['location']) ?></p>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="tab-reviews" style="display: none;">
                <h2>Reviews</h2>
                <div style="text-align: center; padding: var(--space-6); border: 1px solid var(--color-border); border-radius: var(--radius-md); margin-top: 16px;">
                    <i data-lucide="star" style="width: 48px; height: 48px; color: var(--color-border); margin-bottom: 12px;"></i>
                    <p style="color: var(--color-text-muted);">No reviews for this property yet.</p>
                </div>
            </div>
            
            <div class="tab-content" id="tab-landlord" style="display: none;">
                <h2>Meet the Landlord</h2>
                <div class="card p-4 mt-4" style="padding: var(--space-4);">
                    <div class="d-flex align-center" style="gap: var(--space-3); display: flex; align-items: center;">
                        <?php if ($property['landlord_photo']): ?>
                            <img src="<?= htmlspecialchars($property['landlord_photo']) ?>" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <div class="avatar" style="width: 64px; height: 64px; font-size: 24px; border-radius: 50%; background: var(--color-primary-light); color: var(--color-primary); display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                <?= strtoupper(substr($property['landlord_name'], 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h3 style="margin-bottom: 4px; display: flex; align-items: center; gap: 8px;"><?= htmlspecialchars($property['landlord_name']) ?> <span class="badge badge-verified"><i data-lucide="check-circle" style="width: 12px; margin-right: 4px;"></i> ID Verified</span></h3>
                            <p style="margin-bottom: 0;">Member since <?= date('M Y', strtotime($property['landlord_joined'])) ?></p>
                        </div>
                    </div>
                    <div class="d-flex mt-4" style="gap: var(--space-4); color: var(--color-text-muted); display: flex; margin-top: 16px;">
                        <div><strong style="color: var(--color-text);">100%</strong> response rate</div>
                        <div><strong style="color: var(--color-text);">< 1 hour</strong> response time</div>
                    </div>
                    <div style="margin-top: 24px;">
                        <a href="chat.php?user_id=<?= $property['landlord_id'] ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                            <i data-lucide="message-square" style="width: 18px;"></i> Send Message
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <aside>
            <div class="sticky-panel">
                <div class="panel-price">GHS <?= number_format($property['price'], 2) ?> <span>/ month</span></div>
                <p style="font-size: var(--font-size-sm); border-bottom: 1px solid var(--color-border); padding-bottom: var(--space-3); margin-bottom: var(--space-3);">
                    Contact landlord directly to secure this property
                </p>
                <?php if ($request_message): ?>
                    <div style="background: var(--color-success); color: white; padding: 12px; border-radius: 8px; margin-bottom: var(--space-3); font-size: 14px;">
                        <?= htmlspecialchars($request_message) ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <button type="submit" name="request_viewing" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-2);">Request Viewing</button>
                </form>
                <a href="chat.php?user_id=<?= $property['landlord_id'] ?>" class="btn btn-secondary" style="width: 100%; margin-bottom: var(--space-3);">Message Landlord</a>
                
                <div class="d-flex justify-between" style="border-top: 1px solid var(--color-border); padding-top: var(--space-3);">
                    <button class="btn btn-ghost" style="padding: 0; height: auto;" onclick="toggleFavorite(<?= $property_id ?>)">
                        <i data-lucide="heart" id="fav-icon" style="margin-right: 8px; <?= $is_favorited ? 'fill: #ef4444; color: #ef4444;' : '' ?>"></i> Favorite
                    </button>
                    <button class="btn btn-ghost" style="padding: 0; height: auto;" onclick="shareProperty()">
                        <i data-lucide="share-2" style="margin-right: 8px;"></i> Share
                    </button>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
let slideshowInterval;

function changeMainMedia(element, isAuto = false) {
    // Remove active class from all thumbs
    const thumbs = document.querySelectorAll('.gallery-thumb');
    thumbs.forEach(thumb => thumb.classList.remove('active'));
    
    // Add active class to clicked thumb
    element.classList.add('active');
    
    const src = element.getAttribute('data-src');
    const type = element.getAttribute('data-type');
    const hero = document.getElementById('main-hero');
    
    if (type === 'video') {
        hero.style.backgroundImage = 'none';
        hero.innerHTML = `<video src="${src}" controls style="width: 100%; height: 100%; object-fit: cover;" autoplay></video>`;
        // Stop slideshow if a video is playing so we don't interrupt the viewer
        clearInterval(slideshowInterval);
    } else {
        hero.style.backgroundImage = `url('${src}')`;
        hero.innerHTML = '';
        
        // Reset the timer if user clicked manually to prevent immediate jumps
        if (!isAuto) {
            resetSlideshow();
        }
    }
}

function nextSlide() {
    const thumbs = Array.from(document.querySelectorAll('.gallery-thumb'));
    if (thumbs.length <= 1) return;
    
    const activeIndex = thumbs.findIndex(thumb => thumb.classList.contains('active'));
    
    // Stop sliding if the current item is a video
    if (activeIndex >= 0 && thumbs[activeIndex].getAttribute('data-type') === 'video') {
        clearInterval(slideshowInterval);
        return;
    }
    
    const nextIndex = (activeIndex + 1) % thumbs.length;
    changeMainMedia(thumbs[nextIndex], true);
    
    // Smoothly scroll the thumbnail list to show the active thumb
    thumbs[nextIndex].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
}

function resetSlideshow() {
    clearInterval(slideshowInterval);
    slideshowInterval = setInterval(nextSlide, 10000); // 10 seconds
}

document.addEventListener('DOMContentLoaded', () => {
    // Automatic slideshow disabled
});

function switchTab(btn, tabId) {
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    // Add active class to clicked button
    btn.classList.add('active');
    
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => content.style.display = 'none');
    // Show target tab content
    document.getElementById(tabId).style.display = 'block';
}

function toggleFavorite(propertyId) {
    if (!<?= json_encode(isset($_SESSION['user_id'])) ?>) {
        window.location.href = 'login.php';
        return;
    }

    const formData = new FormData();
    formData.append('property_id', propertyId);

    fetch('api_favorites.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const icon = document.getElementById('fav-icon');
            if (data.action === 'added') {
                icon.style.fill = '#ef4444';
                icon.style.color = '#ef4444';
            } else {
                icon.style.fill = 'none';
                icon.style.color = 'currentColor';
            }
        }
    });
}

function shareProperty() {
    if (navigator.share) {
        navigator.share({
            title: <?= json_encode($property['title']) ?>,
            text: 'Check out this property on Rentra!',
            url: window.location.href
        }).catch(console.error);
    } else {
        // Fallback: Copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Property link copied to clipboard!');
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
