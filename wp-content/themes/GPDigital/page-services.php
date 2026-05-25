<?php
/**
 * Template Name: Services
 */
get_header(); 
?>

<main>
    <!-- Services Hero Section Header: Matches the portfolio main page structure precisely -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title"><?php the_title(); ?></h2>
            <p class="portfolio-lead">
                <?php 
                if (have_posts()) : while (have_posts()) : the_post();
                    the_content();
                endwhile; endif; 
                ?>
            </p>
        </div>
    </section>

    <section class="section portfolio-grid-section">
        <div class="container"> <!-- FIXED: Stripped away the split-grid wrappers -->
            
            <!-- Triggers your exact 3-column mesh structure layout -->
            <div class="services-showcase-grid">

                <?php
                $services_posts_query = new WP_Query(array(
                    'post_type'      => 'studio_service',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC'
                ));

                if ($services_posts_query->have_posts()) : 
                    while ($services_posts_query->have_posts()) : $services_posts_query->the_post();
                        $service_icon = strtolower(trim(get_post_meta(get_the_ID(), 'service_icon_type', true))) ?: 'dev';
                ?>
                        <!-- Dynamic Service Card Framework Box Model -->
                        <div class="service-hub-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="service-icon-wrapper">
                                <?php 
                                // THE FIX: This function reaches INSIDE the unique service post ID currently in the loop
                                $font_awesome_class = trim(get_post_meta(get_the_ID(), 'service_icon_type', true));
                                
                                // Fallback placeholder icon code if the dashboard box field sits completely empty inside that post
                                $final_icon_class = !empty($font_awesome_class) ? $font_awesome_class : 'fa-solid fa-code';
                                ?>
                                <!-- Injects the icon class string pulled straight from the service post details dataset -->
                                <i class="<?php echo esc_attr($final_icon_class); ?> service-library-icon"></i>
                            </div>
                            
                            <div class="service-hub-card-body">
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html(get_the_excerpt()); ?></p>
                                <span class="service-read-more">Learn More &rarr;</span>
                            </div>
                        </div>
                <?php 
                    endwhile; 
                    wp_reset_postdata(); 
                else :
                    echo '<p class="text-center" style="grid-column: 1/-1; padding: 40px; color: var(--text-color); opacity: 0.7;">No detailed dynamic service subpages published yet.</p>';
                endif; 
                ?>

            </div> <!-- End .services-showcase-grid -->
        </div> <!-- End .container -->
    </section> <!-- End .portfolio-grid-section -->
</main>

<?php 
wp_reset_postdata();

get_footer(); 
?>