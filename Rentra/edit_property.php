<?php
require_once 'includes/db.php';
session_start();

// Ensure only landlords can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    header("Location: login.php");
    exit();
}

$property_id = $_GET['id'] ?? 0;
if (!$property_id) {
    header("Location: landlord_dashboard.php");
    exit();
}

// Fetch property details
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND landlord_id = ?");
$stmt->execute([$property_id, $_SESSION['user_id']]);
$property = $stmt->fetch();

if (!$property) {
    die("Property not found or access denied.");
}

// Fetch existing media
$stmt_media = $pdo->prepare("SELECT * FROM property_media WHERE property_id = ?");
$stmt_media->execute([$property_id]);
$media = $stmt_media->fetchAll();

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

            // Update property details
            $stmt = $pdo->prepare("UPDATE properties SET title = ?, location = ?, price = ?, bedrooms = ?, bathrooms = ?, type = ?, description = ? WHERE id = ? AND landlord_id = ?");
            $stmt->execute([$title, $location, $price, $bedrooms, $bathrooms, $type, $description, $property_id, $_SESSION['user_id']]);

            // Handle new file uploads
            if (!empty($_FILES['media']['name'][0])) {
                $upload_dir = 'uploads/properties/';
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm'];

                foreach ($_FILES['media']['tmp_name'] as $key => $tmp_name) {
                    $file_name = $_FILES['media']['name'][$key];
                    $file_size = $_FILES['media']['size'][$key];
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
                                $stmt_media_add = $pdo->prepare("INSERT INTO property_media (property_id, file_path, media_type) VALUES (?, ?, ?)");
                                $stmt_media_add->execute([$property_id, $destination, $media_type]);
                            }
                        }
                    }
                }
            }

            $pdo->commit();
            header("Location: landlord_dashboard.php?updated=1");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 800px; margin: var(--space-6) auto;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: var(--space-6);">
        <h1 style="margin: 0;">Edit Property</h1>
        <a href="landlord_dashboard.php" class="btn btn-outline">Cancel</a>
    </div>

    <?php if($error): ?>
        <div style="background: var(--color-error); color: white; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
            <i data-lucide="alert-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: var(--space-6);">
        <form method="POST" action="edit_property.php?id=<?= $property_id ?>" enctype="multipart/form-data">
            
            <h3 style="margin-bottom: var(--space-4); padding-bottom: 8px; border-bottom: 1px solid var(--color-border);">Property Details</h3>
            
            <div class="form-group">
                <label class="form-label">Property Title</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($property['title']) ?>">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                <div class="form-group">
                    <label class="form-label">Location (Takoradi Neighborhood)</label>
                    <select name="location" class="form-control" required>
                        <?php 
                        $locations = ["Airport Ridge", "Beach Road", "Anaji", "Kwesimintsim", "Tadi Central", "Fijai", "Effiakuma", "Essikado", "Windy Ridge"];
                        foreach ($locations as $loc): ?>
                            <option value="<?= $loc ?>" <?= $property['location'] === $loc ? 'selected' : '' ?>><?= $loc ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Monthly Rent (GHS)</label>
                    <input type="number" name="price" class="form-control" required value="<?= $property['price'] ?>" min="0" step="50">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: var(--space-4);">
                <div class="form-group">
                    <label class="form-label">Property Type</label>
                    <select name="type" class="form-control" required>
                        <?php 
                        $types = ["Apartment", "House", "Compound House", "Single Room", "Chamber and Hall"];
                        foreach ($types as $type): ?>
                            <option value="<?= $type ?>" <?= $property['type'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Bedrooms</label>
                    <input type="number" name="bedrooms" class="form-control" required value="<?= $property['bedrooms'] ?>" min="1">
                </div>

                <div class="form-group">
                    <label class="form-label">Bathrooms</label>
                    <input type="number" name="bathrooms" class="form-control" required value="<?= $property['bathrooms'] ?>" min="1">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Property Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Tell potential renters more about your property..."><?= htmlspecialchars($property['description']) ?></textarea>
            </div>

            <h3 style="margin-top: var(--space-6); margin-bottom: var(--space-4); padding-bottom: 8px; border-bottom: 1px solid var(--color-border);">Existing Media</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; margin-bottom: 24px;" id="media-grid">
                <?php foreach ($media as $m): ?>
                    <div style="position: relative; height: 100px; border-radius: 8px; overflow: hidden; border: 1px solid var(--color-border);" class="media-item" data-media-id="<?= $m['id'] ?>">
                        <?php if ($m['media_type'] === 'image'): ?>
                            <img src="<?= htmlspecialchars($m['file_path']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e2e8f0;">
                                <i data-lucide="video" style="width: 24px; height: 24px;"></i>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="delete-media-btn" data-media-id="<?= $m['id'] ?>" style="position: absolute; top: 4px; right: 4px; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 4px; width: 28px; height: 28px; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s;">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3 style="margin-top: var(--space-6); margin-bottom: var(--space-4); padding-bottom: 8px; border-bottom: 1px solid var(--color-border);">Add More Photos & Videos</h3>
            
            <div class="form-group">
                <div style="border: 2px dashed var(--color-primary-light); padding: var(--space-4); text-align: center; border-radius: var(--radius-md); background: #f8fafc;">
                    <input type="file" name="media[]" multiple accept="image/*,video/*" style="max-width: 300px; margin: 0 auto; display: block;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-4); font-size: 18px; padding: 16px;">
                <i data-lucide="save" style="margin-right: 8px;"></i> Update Listing
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-media-btn');
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const mediaId = this.dataset.mediaId;
            const propertyId = <?= $property_id ?>;
            
            if (confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
                const formData = new FormData();
                formData.append('image_id', mediaId);
                formData.append('property_id', propertyId);
                
                fetch('delete_image.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the media item from DOM
                        const mediaItem = document.querySelector(`.media-item[data-media-id="${mediaId}"]`);
                        if (mediaItem) {
                            mediaItem.style.animation = 'fadeOut 0.3s ease-out';
                            setTimeout(() => mediaItem.remove(), 300);
                        }
                        // Show success message
                        const successMsg = document.createElement('div');
                        successMsg.style.cssText = 'background: var(--color-success); color: white; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 12px;';
                        successMsg.innerHTML = '<i data-lucide="check-circle"></i><span>Image deleted successfully</span>';
                        document.querySelector('.card').insertBefore(successMsg, document.querySelector('.card').firstChild);
                        lucide.createIcons();
                        setTimeout(() => successMsg.remove(), 3000);
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the image.');
                });
            }
        });
    });
    
    // Hover effect on delete buttons
    deleteButtons.forEach(btn => {
        btn.addEventListener('mouseover', function() {
            this.style.background = 'rgba(239, 68, 68, 1)';
        });
        btn.addEventListener('mouseout', function() {
            this.style.background = 'rgba(239, 68, 68, 0.9)';
        });
    });
});
</script>

<style>
@keyframes fadeOut {
    from {
        opacity: 1;
        transform: scale(1);
    }
    to {
        opacity: 0;
        transform: scale(0.8);
    }
}
</style>

<?php include 'includes/footer.php'; ?>
