<?php
/**
 * Default Page Template
 * Provides a styled fallback layout for all pages without a custom page-{slug}.php file.
 */
get_header();
?>

<main class="default-page-main-wrapper">

    <!-- HERO SECTION -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title"><?php the_title(); ?></h2>

            <div class="portfolio-lead">
                <?php 
                // Output only the intro content ONCE
                if (have_posts()) : the_post();
                    // the_content();  <-- optional intro
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT SECTION -->
    <section class="section default-page-content-section">
        <div class="container default-page-content-box">

            <article class="default-page-article card">
                <div class="default-page-body">
                    <?php 
                    // Output the full content ONCE
                    the_content(); 
                    ?>
                </div>
            </article>

        </div>
    </section>

</main>

<?php get_footer(); ?>