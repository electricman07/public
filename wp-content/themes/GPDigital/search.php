<?php
/**
 * Search Results Template
 */
get_header();
?>

<main class="search-main-wrapper">

    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">
                Search Results for: "<?php echo esc_html(get_search_query()); ?>"
            </h2>
        </div>
    </section>

    <section class="section search-results-section">
        <div class="container">
            <div class="search-results-grid">

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <article class="search-card card" onclick="location.href='<?php the_permalink(); ?>';">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                        <span class="blog-more-link">...more</span>
                    </article>
                <?php endwhile; else : ?>

                    <p class="text-center" style="padding:40px; opacity:0.7;">
                        No results found.
                    </p>

                <?php endif; ?>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>