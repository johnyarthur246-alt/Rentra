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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        /** @var PDO $pdo */
        if (!$pdo) {
            $error = "Database connection lost. Please try again later.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role']; // e.g. 'rentee' or 'landlord'
                
                if ($user['role'] === 'landlord') {
                    header("Location: landlord_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="max-width: 400px; margin: var(--space-8) auto;">
    <div class="card" style="padding: var(--space-4);">
        <h2 class="text-center" style="margin-bottom: var(--space-4);">Welcome Back</h2>
        
        <?php if($error): ?>
            <div style="background: var(--color-error); color: white; padding: 12px; border-radius: 8px; margin-bottom: 16px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-2);">Login</button>
        </form>
        
        <p class="text-center mt-4" style="font-size: 14px;">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
