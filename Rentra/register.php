<?php
require_once 'includes/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'landlord') {
        header("Location: landlord_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'rentee';

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        /** @var PDO $pdo */
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered.";
        } else {
            $profile_photo_path = null;
            if ($role === 'landlord') {
                if (empty($_FILES['profile_photo']['name'])) {
                    $error = "A profile photo is required for landlords.";
                } else {
                    $upload_dir = 'uploads/profiles/';
                    $file_name = $_FILES['profile_photo']['name'];
                    $file_tmp = $_FILES['profile_photo']['tmp_name'];
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $new_filename = uniqid('profile_', true) . '.' . $ext;
                    $destination = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($file_tmp, $destination)) {
                        $profile_photo_path = $destination;
                    } else {
                        $error = "Failed to upload profile photo.";
                    }
                }
            }

            if (empty($error)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role, profile_photo) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $email, $phone, $hashed_password, $role, $profile_photo_path])) {
                    if ($role === 'landlord') {
                        $_SESSION['user_id'] = $pdo->lastInsertId();
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_role'] = $role;
                        header("Location: landlord_dashboard.php");
                        exit();
                    }
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="max-width: 400px; margin: var(--space-8) auto;">
    <div class="card" style="padding: var(--space-4);">
        <h2 class="text-center" style="margin-bottom: var(--space-4);">Create an Account</h2>
        
        <?php if($error): ?>
            <div style="background: var(--color-error); color: white; padding: 12px; border-radius: 8px; margin-bottom: 16px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="background: var(--color-success); color: white; padding: 12px; border-radius: 8px; margin-bottom: 16px;">
                <?= htmlspecialchars($success) ?> <a href="login.php" style="color: white; text-decoration: underline;">Login now</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required placeholder="Kwame Asante">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required placeholder="055 123 4567">
            </div>
            
            <div class="form-group" style="margin-bottom: var(--space-4);">
                <label class="form-label">I want to...</label>
                <div style="display: flex; gap: var(--space-3); margin-top: 8px;">
                    <label style="flex: 1; border: 1px solid var(--color-border); padding: 12px; border-radius: var(--radius-md); cursor: pointer; display: flex; align-items: center; gap: 8px; background: var(--color-surface);">
                        <input type="radio" name="role" value="rentee" checked style="accent-color: var(--color-primary);">
                        <span style="font-weight: 500;">Rent a Place</span>
                    </label>
                    <label style="flex: 1; border: 1px solid var(--color-border); padding: 12px; border-radius: var(--radius-md); cursor: pointer; display: flex; align-items: center; gap: 8px; background: var(--color-surface);">
                        <input type="radio" name="role" value="landlord" style="accent-color: var(--color-primary);">
                        <span style="font-weight: 500;">List Properties</span>
                    </label>
                </div>
            </div>

            <div class="form-group" id="profile-photo-group" style="display: none;">
                <label class="form-label">Profile Photo <span style="color: var(--color-error); font-size: 12px;">*Required</span></label>
                <input type="file" name="profile_photo" id="profile_photo_input" class="form-control" accept="image/*">
                <p style="font-size: 12px; color: var(--color-text-muted); margin-top: 4px; margin-bottom: 0;">Renters are more likely to trust verified landlords with a photo.</p>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-2);">Register</button>
        </form>
        
        <p class="text-center mt-4" style="font-size: 14px;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleRadios = document.querySelectorAll('input[name="role"]');
    const photoGroup = document.getElementById('profile-photo-group');
    const photoInput = document.getElementById('profile_photo_input');

    function togglePhotoRequirement() {
        const selectedRole = document.querySelector('input[name="role"]:checked').value;
        if (selectedRole === 'landlord') {
            photoGroup.style.display = 'block';
            photoInput.required = true;
        } else {
            photoGroup.style.display = 'none';
            photoInput.required = false;
        }
    }

    roleRadios.forEach(radio => {
        radio.addEventListener('change', togglePhotoRequirement);
    });
    
    // Initial check
    togglePhotoRequirement();
});
</script>

<?php include 'includes/footer.php'; ?>
