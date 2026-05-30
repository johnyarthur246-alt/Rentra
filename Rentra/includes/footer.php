    <style>
        .site-footer {
            background: var(--color-text);
            color: rgba(255,255,255,0.7);
            padding: var(--space-12) 0 0;
            margin-top: var(--space-12);
        }
        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: var(--space-8);
            padding-bottom: var(--space-8);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .footer-brand .logo { margin-bottom: var(--space-2); }
        .footer-brand .logo-mark { background: var(--gradient-primary); }
        .footer-brand .logo-text { color: #fff; }
        .footer-brand p { font-size: var(--font-size-sm); line-height: 1.7; max-width: 280px; }
        .footer-socials { display: flex; gap: var(--space-1); margin-top: var(--space-3); }
        .footer-social-btn {
            width: 38px; height: 38px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6);
            transition: all var(--transition-fast);
        }
        .footer-social-btn:hover { background: var(--color-primary); color: #fff; border-color: var(--color-primary); transform: translateY(-2px); }
        .footer-social-btn i { width: 16px; height: 16px; }
        .footer-col h5 {
            color: #fff;
            font-size: var(--font-size-sm);
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: var(--space-3);
        }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-links a {
            color: rgba(255,255,255,0.55);
            font-size: var(--font-size-sm);
            transition: color var(--transition-fast);
            display: flex; align-items: center; gap: 6px;
        }
        .footer-links a:hover { color: var(--color-accent); }
        /* Newsletter */
        .footer-newsletter p { font-size: var(--font-size-sm); margin-bottom: var(--space-2); }
        .newsletter-form { display: flex; gap: 8px; }
        .newsletter-form input {
            flex: 1;
            height: 44px;
            padding: 0 var(--space-2);
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: var(--radius-sm);
            font-family: var(--font-family);
            font-size: var(--font-size-sm);
            color: #fff;
            transition: border-color var(--transition-fast);
        }
        .newsletter-form input::placeholder { color: rgba(255,255,255,0.35); }
        .newsletter-form input:focus { outline: none; border-color: var(--color-primary); }
        .newsletter-form button {
            height: 44px;
            padding: 0 var(--space-2);
            background: var(--color-primary);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: var(--font-family);
            font-weight: 700;
            font-size: var(--font-size-sm);
            cursor: pointer;
            transition: all var(--transition-fast);
            white-space: nowrap;
        }
        .newsletter-form button:hover { background: var(--color-primary-mid); transform: translateY(-1px); }
        /* Bottom bar */
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: var(--space-3) 0;
            font-size: var(--font-size-xs);
            color: rgba(255,255,255,0.35);
            gap: var(--space-3);
            flex-wrap: wrap;
        }
        .footer-bottom a { color: rgba(255,255,255,0.45); transition: color var(--transition-fast); }
        .footer-bottom a:hover { color: var(--color-accent); }
        .footer-legal { display: flex; gap: var(--space-3); }
        @media (max-width: 1024px) {
            .footer-top { grid-template-columns: 1fr 1fr; gap: var(--space-4); }
        }
        @media (max-width: 640px) {
            .footer-top { grid-template-columns: 1fr; gap: var(--space-4); }
            .footer-bottom { flex-direction: column; text-align: center; }
            .newsletter-form { flex-direction: column; }
        }
    </style>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <!-- Brand -->
                <div class="footer-brand">
                    <a href="index.php" class="logo" style="margin-bottom: var(--space-2); display:inline-flex; align-items:center; gap:10px; text-decoration:none;">
                        <div class="logo-mark" style="width:36px;height:36px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow-blue);">
                            <i data-lucide="home" style="width:18px;height:18px;color:#fff;"></i>
                        </div>
                        <span style="font-size:20px;font-weight:800;color:#fff;letter-spacing:-0.5px;">Rentra</span>
                    </a>
                    <p>Making renting safe, transparent, and stress-free for everyone in urban Ghana. No middlemen, no scams.</p>
                    <div class="footer-socials">
                        <a href="#" class="footer-social-btn"><i data-lucide="facebook"></i></a>
                        <a href="#" class="footer-social-btn"><i data-lucide="twitter"></i></a>
                        <a href="#" class="footer-social-btn"><i data-lucide="instagram"></i></a>
                        <a href="#" class="footer-social-btn"><i data-lucide="youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h5>Explore</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="listings.php">Browse Listings</a></li>
                        <li><a href="index.php#how-it-works">How It Works</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="<?= (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'landlord') ? 'add_property.php' : 'register.php' ?>">List a Property</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-col">
                    <h5>Contact</h5>
                    <ul class="footer-links">
                        <li><a href="mailto:support@rentra.com"><i data-lucide="mail"></i> support@rentra.com</a></li>
                        <li><a href="tel:+233591566198"><i data-lucide="phone"></i> +233 59 156 6198</a></li>
                        <li><a href="#"><i data-lucide="map-pin"></i> Takoradi, Ghana</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-newsletter footer-col">
                    <h5>Stay Updated</h5>
                    <p>Get new listings and property tips delivered to your inbox.</p>
                    <form class="newsletter-form" onsubmit="return false;">
                        <input type="email" placeholder="your@email.com">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <div>&copy; <?= date('Y') ?> Rentra. All rights reserved. Built for Ghana 🇬🇭</div>
                <div class="footer-legal">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
