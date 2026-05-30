<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Rentra — Find verified rental properties in Takoradi, Ghana. No agents, no scams. Browse 1,200+ listings.">
    <title>Rentra — Find Your Perfect Home in Takoradi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* ── Sticky Glass Nav ── */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            height: var(--header-height);
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(226,232,240,0.8);
            transition: box-shadow var(--transition-base), background var(--transition-base);
        }
        .site-header.scrolled {
            box-shadow: 0 4px 24px rgba(15,23,42,0.08);
            background: rgba(255,255,255,0.97);
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            gap: var(--space-4);
        }
        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .logo-mark {
            width: 38px;
            height: 38px;
            background: var(--gradient-primary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: var(--shadow-blue);
        }
        .logo-mark i { width: 20px; height: 20px; }
        .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: var(--color-text);
            letter-spacing: -0.5px;
        }
        .logo-text span { color: var(--color-primary); }
        /* Nav Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
            justify-content: center;
        }
        .nav-link {
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: var(--font-size-sm);
            font-weight: 600;
            color: var(--color-text-muted);
            text-decoration: none;
            transition: all var(--transition-fast);
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--color-primary);
            background: var(--color-primary-light);
        }
        /* Header actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: var(--space-1);
            flex-shrink: 0;
        }
        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px 6px 8px;
            border-radius: var(--radius-full);
            background: var(--color-bg-alt);
            border: 1px solid var(--color-border);
            font-size: var(--font-size-sm);
            font-weight: 600;
            color: var(--color-text);
            text-decoration: none;
            transition: all var(--transition-fast);
        }
        .user-pill:hover { border-color: var(--color-primary); color: var(--color-primary); }
        .user-pill .avatar { width: 28px; height: 28px; font-size: 11px; }
        /* Mobile */
        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            background: var(--color-bg-alt);
            border: 1px solid var(--color-border);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--color-text);
        }
        .mobile-menu-btn i { width: 20px; height: 20px; }
        .mobile-nav {
            display: none;
            position: fixed;
            inset: 0;
            top: var(--header-height);
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            z-index: 999;
            padding: var(--space-3);
            flex-direction: column;
            gap: var(--space-1);
            border-top: 1px solid var(--color-border);
        }
        .mobile-nav.open { display: flex; }
        .mobile-nav .nav-link { font-size: var(--font-size-lg); padding: var(--space-2); border-radius: var(--radius-md); }
        @media (max-width: 900px) {
            .nav-links { display: none; }
            .mobile-menu-btn { display: flex; }
            .header-actions .btn { display: none; }
            .header-actions .user-pill { display: flex; }
        }
        @media (max-width: 480px) {
            .header-actions .user-pill { display: none; }
        }
    </style>
</head>
<body>
<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <div class="logo-mark"><i data-lucide="home"></i></div>
            <span class="logo-text">Ren<span>tra</span></span>
        </a>

        <nav class="nav-links">
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'landlord'): ?>
                <a href="landlord_dashboard.php" class="nav-link">Dashboard</a>
                <a href="listings.php"           class="nav-link">Listings</a>
                <a href="add_property.php"        class="nav-link">Add Property</a>
            <?php else: ?>
                <a href="index.php"              class="nav-link">Home</a>
                <a href="listings.php"           class="nav-link">Browse</a>
                <a href="index.php#how-it-works" class="nav-link">How It Works</a>
                <a href="about.php"              class="nav-link">About</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $_SESSION['user_role'] === 'landlord' ? 'landlord_dashboard.php' : 'index.php' ?>" class="user-pill">
                    <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 2)) ?></div>
                    <?= htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]) ?>
                </a>
                <a href="logout.php" class="btn btn-ghost btn-sm" style="color:var(--color-error);">Logout</a>
            <?php else: ?>
                <a href="login.php"    class="btn btn-ghost btn-sm">Log in</a>
                <a href="register.php" class="btn btn-primary btn-sm">Get Started</a>
            <?php endif; ?>
            <button class="mobile-menu-btn" id="mobile-toggle" aria-label="Menu">
                <i data-lucide="menu" id="menu-icon"></i>
            </button>
        </div>
    </div>
</header>

<!-- Mobile drawer -->
<nav class="mobile-nav" id="mobile-nav">
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'landlord'): ?>
        <a href="landlord_dashboard.php" class="nav-link">Dashboard</a>
        <a href="listings.php"           class="nav-link">Listings</a>
        <a href="add_property.php"        class="nav-link">Add Property</a>
    <?php else: ?>
        <a href="index.php"              class="nav-link">Home</a>
        <a href="listings.php"           class="nav-link">Browse</a>
        <a href="index.php#how-it-works" class="nav-link">How It Works</a>
        <a href="about.php"              class="nav-link">About</a>
    <?php endif; ?>
    <div style="border-top:1px solid var(--color-border); padding-top:var(--space-2); margin-top:var(--space-1); display:flex; flex-direction:column; gap:var(--space-1);">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        <?php else: ?>
            <a href="login.php"    class="btn btn-secondary">Log in</a>
            <a href="register.php" class="btn btn-primary">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<script>
    // Header scroll effect
    const hdr = document.getElementById('site-header');
    window.addEventListener('scroll', () => {
        hdr.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });

    // Mobile menu
    const toggle = document.getElementById('mobile-toggle');
    const mNav   = document.getElementById('mobile-nav');
    const mIcon  = document.getElementById('menu-icon');
    toggle.addEventListener('click', () => {
        const open = mNav.classList.toggle('open');
        mIcon.setAttribute('data-lucide', open ? 'x' : 'menu');
        lucide.createIcons();
    });
</script>
