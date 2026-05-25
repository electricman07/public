<?php
/**
 * Default Archive Template
 */
get_header();
?>

<main class="archive-main-wrapper">

    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">
                <?php the_archive_title(); ?>
            </h2>
            <p class="portfolio-lead"><?php the_archive_description(); ?></p>
        </div>
    </section>

    <section class="section archive-grid-section">
        <div class="container">
            <div class="archive-grid">

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <article class="archive-card card" onclick="location.href='<?php the_permalink(); ?>';">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                        <span class="blog-more-link">...more</span>
                    </article>
                <?php endwhile; else : ?>

                    <p class="text-center" style="padding:40px; opacity:0.7;">
                        No entries found.
                    </p>

                <?php endif; ?>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>