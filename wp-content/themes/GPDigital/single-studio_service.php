<?php
/**
 * Description: Dynamic Single subpage view template for individual Studio Services.
 */
get_header();
?>

<main class="service-detail-main-wrapper">
    <div class="container">
        
        <!-- Synchronized Non-Link Flat Back Navigation Trigger Link -->
        <div class="back-navigation-row-wrapper" style="margin-bottom: 35px; margin-top: 15px;">
            <p class="back-navigation-text" onclick="location.href='<?php echo esc_url(home_url('/services')); ?>';">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Return to Services main page
            </p>
        </div>

        <?php if (have_posts()) : while (have_posts()) : the_post(); 
            // FIXED: Reaches straight into this specific page dataset to pull the unique Font Awesome class string
            $current_page_icon = get_post_meta(get_the_ID(), 'service_icon_type', true);
            $final_header_icon = !empty($current_page_icon) ? trim($current_page_icon) : 'fa-solid fa-code'; 
        ?>
            <!-- Profile Overview Block: Icon Left, Title Right, Rich Text Content Below -->
            <section class="service-profile-block card">
                <div class="service-profile-header">
                    <div class="service-detail-icon-wrapper" style="width: 60px; height: 60px; background: rgba(0,123,255,0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <?php 
                        // Reads the icon code input directly on this active page edit screen
                        $single_service_icon = get_post_meta(get_the_ID(), 'service_icon_type', true) ?: 'fa-solid fa-code'; 
                        ?>
                        <i class="<?php echo esc_attr($single_service_icon); ?>" style="font-size: 24px; color: var(--primary-blue, #007bff);"></i>
                    </div>
                    <h2 class="hero-title"><?php the_title(); ?></h2>
                </div>
                
                <!-- Renders the full body content layouts filled out in Gutenberg -->
                <div class="service-profile-body">
                    <?php the_content(); ?>
                </div>
            </section>
        <?php endwhile; endif; ?>

        <!-- Category B: Alternative Related Services Recommendation Deck -->
        <section class="detail-carousel-section">
            <div class="carousel-section-header">
                <h3>Explore Other Services</h3>
            </div>
            
            <!-- Swiper Container Target Element -->
            <div class="swiper detail-services-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query alternative service cards, explicitly excluding the one currently open on screen
                    $related_services_query = new WP_Query(array(
                        'post_type'      => 'studio_service',
                        'posts_per_page' => 4,
                        'post__not_in'   => array(get_the_ID()), // Excludes the current active post
                        'orderby'        => 'rand'
                    ));

                    if ($related_services_query->have_posts()) : while ($related_services_query->have_posts()) : $related_services_query->the_post();
                        $rec_card_icon = trim(get_post_meta(get_the_ID(), 'service_icon_type', true)) ?: 'fa-solid fa-code';
                    ?>
                        <!-- Dynamic Recommendation Slide Card Box -->
                        <div class="swiper-slide service-hub-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="service-icon-wrapper">
                                <i class="<?php echo esc_attr($rec_card_icon); ?> service-library-icon"></i>
                            </div>
                            <div class="service-hub-card-body">
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html(get_the_excerpt()); ?></p>
                                <span class="service-read-more">Learn More &rarr;</span>
                            </div>
                        </div>
                    <?php 
                    endwhile; wp_reset_postdata(); endif; 
                    ?>
                </div>
                <!-- Navigation Arrows & Dot Pagination Layout Tracks -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>