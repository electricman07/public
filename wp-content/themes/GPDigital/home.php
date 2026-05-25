<?php
/**
 * Description: Master Blog Listing Index - Displays dynamic article posts as clickable cards.
 */
get_header();
?>

<main class="blog-main-index-canvas">

    <!-- Blog Section Hero Header Canvas -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>

        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">Insights & Blog</h2>
            <p class="portfolio-lead">
                Explore our latest web engineering case logs, technical workflow deep-dives, 
                and performance tuning strategies.
            </p>
        </div>
    </section>

    <!-- Clickable Cards Grid Section -->
    <section class="section portfolio-grid-section">
        <div class="container">

            <div class="blog-showcase-grid-row">

                <?php 
                if (have_posts()) : 
                    while (have_posts()) : the_post(); 

                        $article_cover_img = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '';
                ?>

                    <!-- Dynamic Clickable Card -->
                    <div class="blog-card card" onclick="location.href='<?php the_permalink(); ?>';">

                        <div class="blog-img-container">
                            <?php if (!empty($article_cover_img)) : ?>
                                <img src="<?php echo esc_url($article_cover_img); ?>" 
                                     alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <div class="placeholder-fallback"
                                     style="background:#eaeaea; width:100%; height:100%; display:block;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-content">
                            <h3 class="blog-card-title"><?php the_title(); ?></h3>
                            <p class="blog-card-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                            </p>
                            <a href="<?php the_permalink(); ?>" class="blog-more-link">...more</a>
                        </div>

                    </div><!-- .blog-card -->

                <?php 
                    endwhile;
                else :
                ?>

                    <p class="text-center" 
                       style="grid-column: 1/-1; padding: 40px; color: var(--text-color); opacity:0.7;">
                        No insight articles written inside your dashboard panel yet.
                    </p>

                <?php endif; ?>

            </div><!-- .blog-showcase-grid-row -->

        </div><!-- .container -->
    </section><!-- .portfolio-grid-section -->

</main>

<?php get_footer(); ?>