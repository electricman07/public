<?php
/**
 * Description: Universal Site-Wide Search Results Directory Canvas.
 */
get_header(); 
?>

<main class="search-results-main-canvas">
    <!-- Search Banner Presentation Header -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">Search Results</h2>
            <p class="portfolio-lead" style="font-size: 1.2rem; opacity: 0.85;">
                Returned <?php global $wp_query; echo $wp_query->found_posts; ?> results matching your query keyword: 
                <strong style="color: var(--primary-blue); font-family: monospace;">"<?php echo get_search_query(); ?>"</strong>
            </p>
        </div>
    </section>

    <!-- Results Cards Grid Loop Section -->
    <section class="section portfolio-grid-section" style="padding-top: 20px; padding-bottom: 100px;">
        <div class="container">
            
            <!-- Forces a side-by-side balanced 3-column mesh display -->
            <div class="universal-search-results-grid">

                <?php 
                if (have_posts()) : 
                    while (have_posts()) : the_post(); 
                        
                        // 1. EXTRACT DATA POST TYPE TYPE LABELS
                        $current_content_type = get_post_type();
                        $display_badge_label = 'Article'; // Fallback
                        $custom_card_class = 'search-blog-match-card';
                        
                        if ($current_content_type === 'portfolio') {
                            $display_badge_label = 'Portfolio Project';
                            $custom_card_class = 'search-portfolio-match-card';
                        } elseif ($current_content_type === 'studio_service') {
                            $display_badge_label = 'Studio Service';
                            $custom_card_class = 'search-service-match-card';
                        } elseif ($current_content_type === 'page') {
                            $display_badge_label = 'Site Page';
                            $custom_card_class = 'search-page-match-card';
                        } elseif ($current_content_type === 'knowledge_base') {
                            $display_badge_label = 'Knowledge Base';
                            $custom_card_class = 'search-kb-match-card';
                        }
                ?>
                        <!-- Dynamic Result Target Hit Card Block Container -->
                        <div class="universal-result-hit-card card <?php echo esc_attr($custom_card_class); ?>" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="search-result-card-body">
                                
                                <!-- Content Type Badge Label -->
                                <span class="search-result-type-badge"><?php echo esc_html($display_badge_label); ?></span>
                                
                                <h3 class="search-result-item-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <p class="search-result-excerpt-text">
                                    <?php echo wp_trim_words(get_the_excerpt(), 18, '...'); ?>
                                </p>
                                
                                <span class="search-result-action-link">View Match &rarr;</span>
                            </div>
                        </div>

                <?php 
                    endwhile; 
                else : ?>
                    <!-- Zero Matches Fallback Structural Layout Panel Box -->
                    <div style="grid-column: 1/-1; padding: 50px 30px; background: var(--card-bg); border: 1px dashed rgba(0,123,255,0.2); border-radius: 12px; text-align: center; color: var(--text-color);">
                        <i class="fa-solid fa-magnifying-glass-blur" style="font-size: 38px; color: var(--primary-blue); margin-bottom: 20px; display: block;"></i>
                        <h3 style="font-size: 1.4rem; margin-bottom: 10px;">No exact content matches found</h3>
                        <p style="opacity: 0.8; max-width: 500px; margin: 0 auto; line-height: 1.6;">We searched through all blog posts, site pages, portfolio studies, and services, but couldn't locate data matching that term. Please try alternative keywords.</p>
                    </div>
                <?php endif; ?>

            </div> <!-- End .universal-search-results-grid -->
            
        </div>
    </section>
</main>

<?php 
wp_reset_query();
get_footer(); 
?>

<?php get_footer(); ?>