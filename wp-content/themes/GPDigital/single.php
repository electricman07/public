<?php
/**
 * Description: Master Single Post View Template for individual Blog Articles.
 * Structural markup hooked directly into central theme stylesheets.
 */
get_header();
?>

<main class="blog-post-detail-main">
    <?php 
    if (have_posts()) : 
        while (have_posts()) : the_post(); 
            // Pull the raw URL string directly from the core post ID cache explicitly
            $article_banner_src = get_the_post_thumbnail_url(get_the_ID(), 'large');
    ?>
        
        <!-- 1. ARTICLE HERO HEADER SECTION -->
        <section class="section blog-post-hero">
            <div class="hero-glow-orb"></div>
            <div class="container blog-post-header-container">
                
                <!-- Flat Text Non-Link Back Trigger -->
                <p class="back-navigation-text" onclick="location.href='<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>';">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Back to Articles Index
                </p>
                
                <h1 class="blog-post-main-title hero-title"><?php the_title(); ?></h1>
                
                <!-- Metadata Attribution Strip -->
                <div class="blog-post-meta-strip">
                    <span class="meta-item-node">Published: <?php echo get_the_date(); ?></span>
                    <span class="meta-separator">&bull;</span>
                    <span class="meta-item-node">By <?php the_author(); ?></span>
                </div>
            </div>
        </section>

        <!-- 2. CORE ARTICLE EDITORIAL BODY SECTION -->
        <section class="section blog-post-content-section">
            <div class="container blog-post-narrow-box">
                
                <!-- Dynamic Image Box linked to global stylesheets -->
                <?php if (!empty($article_banner_src)) : ?>
                    <div class="blog-post-feature-image-wrapper">
                        <img src="<?php echo esc_url($article_banner_src); ?>" alt="<?php the_title_attribute(); ?>">
                    </div>
                <?php endif; ?>

                <!-- Rich Text Document Content Injected from Gutenberg -->
                <div class="blog-post-article-body">
                    <?php the_content(); ?>
                </div>

            </div>
        </section>

    <?php 
        endwhile; 
    endif; 
    ?>

    <!-- 3. ARTICLE RECOMMENDATIONS CAROUSEL SLIDER BLOCK -->
    <section class="section blog-post-sliders-block">
        <div class="container">
            <div class="slider-header-strip">
                <h3>Other Insight Articles</h3>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="slider-redirect-link">View All Blogs</a>
            </div>
            
            <!-- Swiper Element Footprint Target -->
            <div class="swiper blog-post-carousel-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query alternative post records, explicitly grabbing up to 4 items
                    $related_blogs_query = new WP_Query(array(
                        'post_type'      => 'post',
                        'posts_per_page' => 4, // FIXED: Forces the loop database query to load exactly 4 items
                        'post__not_in'   => array(get_the_ID()), // Excludes the active article open on screen
                        'orderby'        => 'rand'
                    ));

                    if ($related_blogs_query->have_posts()) : while ($related_blogs_query->have_posts()) : $related_blogs_query->the_post();
                        $rec_blog_img = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '';
                    ?>
                        <!-- FIXED WRAPPER CLASSES: Removed raw utility rules to ensure full design box alignment -->
                        <div class="swiper-slide blog-post-rec-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="blog-rec-img-wrapper">
                                <?php if (!empty($rec_blog_img)) : ?>
                                    <img src="<?php echo esc_url($rec_blog_img); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <div class="placeholder-fallback" style="background:#eaeaea; width:100%; height:100%;"></div>
                                <?php endif; ?>
                            </div>
                            <div class="blog-rec-card-details">
                                <h4 class="blog-card-title-sub"><?php the_title(); ?></h4>
                                <p class="blog-card-excerpt-sub"><?php echo wp_trim_words(get_the_excerpt(), 12, '...'); ?></p>
                                <span class="blog-more-link">...more</span>
                            </div>
                        </div>
                    <?php 
                    endwhile; wp_reset_postdata(); endif; 
                    ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </section>
</main>

<?php get_footer(); ?>