<?php
/**
 * Fallback template for all single post types without a dedicated template.
 */
get_header();
?>

<main class="singular-main-wrapper">

    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title"><?php the_title(); ?></h2>
        </div>
    </section>

    <section class="section singular-content-section">
        <div class="container singular-content-box card">

            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="singular-body">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>