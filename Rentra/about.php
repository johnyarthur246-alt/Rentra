<?php include 'includes/header.php'; ?>

<style>
    .about-hero {
        background: linear-gradient(rgba(14, 38, 77, 0.9), rgba(14, 38, 77, 0.9)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: var(--space-8) 0;
        text-align: center;
        border-radius: 0 0 var(--radius-xl) var(--radius-xl);
        margin-bottom: var(--space-8);
    }
    .about-hero h1 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        margin-bottom: var(--space-2);
        color: var(--color-accent);
    }
    .about-hero p {
        font-size: var(--font-size-lg);
        max-width: 700px;
        margin: 0 auto;
        opacity: 0.9;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--space-8);
        align-items: center;
        margin-bottom: var(--space-8);
    }
    .about-content h2 {
        color: var(--color-primary);
        margin-bottom: var(--space-3);
    }
    .about-content p {
        color: var(--color-text-muted);
        line-height: 1.8;
        margin-bottom: var(--space-4);
    }
    .about-image img {
        width: 100%;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
    }

    .values-section {
        background-color: var(--color-bg);
        padding: var(--space-8) 0;
        margin: 0 calc(-1 * var(--container-padding));
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: var(--space-4);
        margin-top: var(--space-6);
    }
    .value-card {
        background: white;
        padding: var(--space-4);
        border-radius: var(--radius-md);
        text-align: center;
        border: 1px solid var(--color-border);
        transition: transform var(--transition-base);
    }
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }
    .value-icon {
        width: 64px;
        height: 64px;
        background: var(--color-primary-light);
        color: var(--color-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto var(--space-3);
    }

    @media (max-width: 768px) {
        .about-grid { grid-template-columns: 1fr; }
        .about-image { order: -1; }
    }
</style>

<div class="about-hero">
    <div class="container">
        <h1>Changing how we rent.</h1>
        <p>Connecting thousands of renters and landlords across Ghana with trust, transparency, and ease.</p>
    </div>
</div>

<div class="container">
    <section class="about-grid">
        <div class="about-content">
            <h2>Our Story</h2>
            <p>Founded in Takoradi, Rentra started with a simple observation: finding a place to live shouldn't be a nightmare. We saw the struggles of students, workers, and families dealing with unverified listings and complex middlemen.</p>
            <p>We built Rentra to be the bridge. A platform where landlords can showcase their properties with pride, and renters can find their dream homes with total peace of mind.</p>
            <div style="display: flex; gap: var(--space-4); margin-top: 24px;">
                <div>
                    <h3 style="color: var(--color-primary); font-size: 2rem;">500+</h3>
                    <p style="font-size: 14px;">Properties Listed</p>
                </div>
                <div style="border-left: 1px solid var(--color-border); padding-left: 24px;">
                    <h3 style="color: var(--color-primary); font-size: 2rem;">2k+</h3>
                    <p style="font-size: 14px;">Happy Renters</p>
                </div>
            </div>
        </div>
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1554232456-8727aae0cfa4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modern Apartment">
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2 class="text-center" style="color: var(--color-primary);">Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="shield-check" style="width: 32px; height: 32px;"></i></div>
                    <h3>Trust</h3>
                    <p>Every landlord is verified, and every property is vetted to ensure safety for our community.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="zap" style="width: 32px; height: 32px;"></i></div>
                    <h3>Speed</h3>
                    <p>Find, tour, and book your next home in days, not weeks. Our technology makes it fast.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i data-lucide="heart" style="width: 32px; height: 32px;"></i></div>
                    <h3>Care</h3>
                    <p>Our support team is always here to help both renters and landlords through every step.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-grid" style="margin-top: var(--space-8);">
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1521791136064-7986c2923216?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Work">
        </div>
        <div class="about-content">
            <h2>Join Our Community</h2>
            <p>Whether you're looking for your first studio apartment or listing your third property portfolio, Rentra provides the tools you need to succeed.</p>
            <p>We are constantly innovating, adding features like virtual tours and verified landlord checks to make the rental process as smooth as possible.</p>
            <a href="register.php" class="btn btn-primary" style="margin-top: 16px;">Get Started Today</a>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
