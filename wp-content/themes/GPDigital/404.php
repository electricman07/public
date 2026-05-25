<?php
/**
 * 404 Not Found Template
 */
get_header();
?>

<main class="error-404-main-wrapper">

    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">Page Not Found</h2>
            <p class="portfolio-lead">The page you’re looking for doesn’t exist or has been moved.</p>
        </div>
    </section>

    <section class="section error-404-content-section">
        <div class="container">
            <div class="error-card card">
                <h3>Let’s get you back on track</h3>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="portfolio-btn btn-primary">
                    Return Home
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>