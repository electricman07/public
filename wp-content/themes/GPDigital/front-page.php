<?php 
/**
 * Template Name: Custom Homepage Canvas
 * Description: Dynamic master front-page engine for GP Digital Web Studio.
 */
get_header(); 
?>

<main>
    <!-- 1. HERO SECTION HEADER -->
    <header class="hero">
        <div class="hero-glow-orb"></div>
        <div class="container hero-container">
            <h1 class="hero-title"><?php bloginfo('name'); ?></h1>
            <h3 class="hero-subtitle"><?php bloginfo('description'); ?></h3>
            <div class="hero-lead">
                <?php 
                if (have_posts()) : while (have_posts()) : the_post();
                    the_content();
                endwhile; endif; 
                ?>
            </div>
        </div>
    </header>

    <!-- 2. SERVICES CAROUSEL SLIDER (FIXED: 100% Dynamic Post Stream) -->
    <section class="section services-summary-section">
        <div class="container">
            <h2 class="section-heading">Our Services</h2>
            
            <div class="swiper service-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query the database to extract your active Studio Services
                    $homepage_services_query = new WP_Query(array(
                        'post_type'      => 'studio_service',
                        'posts_per_page' => -1,          // Pulls all published services onto the slider deck
                        'orderby'        => 'menu_order', // Sort items using native Page Attributes backend order
                        'order'          => 'ASC'
                    ));

                    if ($homepage_services_query->have_posts()) : 
                        while ($homepage_services_query->have_posts()) : $homepage_services_query->the_post();
                            
                            // Extract the custom text input icon code from this specific post's meta box
                            $dynamic_fa_icon = trim(get_post_meta(get_the_ID(), 'service_icon_type', true));
                            $final_slider_icon = !empty($dynamic_fa_icon) ? $dynamic_fa_icon : 'fa-solid fa-code';
                    ?>
                            <!-- Dynamic Swiper Slide Card: Clicking routes directly to the unique service details page -->
                            <div class="swiper-slide service-card clickable-card card" onclick="location.href='<?php the_permalink(); ?>';">
                                <div class="service-icon-wrapper" style="margin-bottom: 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="<?php echo esc_attr($final_slider_icon); ?> service-library-icon" style="font-size: 26px; color: var(--primary-blue, #007bff);"></i>
                                </div>
                                <h3 class="service-card-title" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--text-color);"><?php the_title(); ?></h3>
                            </div>
                    <?php 
                        endwhile; 
                        wp_reset_postdata(); // CRITICAL: Flush custom service pointers immediately out from memory
                    else : 
                        echo '<p class="text-center" style="width:100%; color:var(--text-color); opacity:0.7;">No studio services have been published inside your dashboard yet.</p>';
                    endif; 
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 3. RECENT PROJECTS SLIDER -->
    <section class="section project-summary-section">
        <div class="container">
            <h2 class="section-heading">Recent Projects</h2>
            
            <div class="swiper project-slider">
                <div class="swiper-wrapper">
                    <?php
                    $homepage_projects = new WP_Query(array(
                        'post_type'      => 'portfolio',
                        'posts_per_page' => 6,
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ));

                    if ($homepage_projects->have_posts()) : while ($homepage_projects->have_posts()) : $homepage_projects->the_post();
                        $img_url = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '';
                    ?>
                        <div class="swiper-slide project-card clickable-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="project-img-container">
                                <?php if (!empty($img_url)) : ?>
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <div class="placeholder-fallback" style="background:#eaeaea; width:100%; height:100%;"></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-content">
                                <h3><?php the_title(); ?></h3>
                                <a href="<?php the_permalink(); ?>" class="project-link-action">View Details</a>
                            </div>
                        </div>
                    <?php 
                    endwhile; wp_reset_postdata(); 
                    else : 
                        echo '<p class="text-center" style="width:100%; color:var(--text-color);">No projects published inside your dashboard yet.</p>';
                    endif; 
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 4. LATEST BLOGS CAROUSEL -->
    <section class="section blog-summary-section">
        <div class="container">
            <h2 class="section-heading">Latest Blogs</h2>
            
            <div class="swiper blog-slider">
                <div class="swiper-wrapper">
                    <?php
                    $homepage_blogs = new WP_Query(array(
                        'post_type'      => 'post',
                        'posts_per_page' => 5,
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ));

                    if ($homepage_blogs->have_posts()) : while ($homepage_blogs->have_posts()) : $homepage_blogs->the_post();
                        $blog_img_url = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '';
                    ?>
                        <div class="swiper-slide blog-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="blog-img-container">
                                <?php if (!empty($blog_img_url)) : ?>
                                    <img src="<?php echo esc_url($blog_img_url); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <div class="placeholder-fallback" style="background:#eaeaea; width:100%; height:100%;"></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-content">
                                <h3 class="blog-card-title"><?php the_title(); ?></h3>
                                <p class="blog-card-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                                <a href="<?php the_permalink(); ?>" class="blog-more-link">...more</a>
                            </div>
                        </div>
                    <?php 
                    endwhile; wp_reset_postdata(); 
                    else : 
                        echo '<p class="text-center" style="width:100%; color:var(--text-color);">No insight articles written yet.</p>';
                    endif; 
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 5. FIXED RESTORED: CALL TO ACTION MODULE -->
    <section class="section cta-section">
        <div class="container">
            
            <?php 
            // Fetch your custom typography input parameters straight from the page metadata tables
            $cta_subtitle = get_post_meta(get_the_ID(), 'homepage_cta_subtitle', true) ?: 'Ready to Build Something Great?';
            $cta_title    = get_post_meta(get_the_ID(), 'homepage_cta_title', true) ?: 'Let’s bring your digital vision to life.';
            $cta_desc     = get_post_meta(get_the_ID(), 'homepage_cta_description', true) ?: 'Whether you have a fully-formed idea or just a spark of inspiration, I’m here to help you develop a high-performance solution.';
            $cta_btn_text = get_post_meta(get_the_ID(), 'homepage_cta_button_text', true) ?: 'Start a Conversation';
            ?>

            <div class="cta-card-panel card">
                <h3 class="cta-subtitle-badge"><?php echo esc_html($cta_subtitle); ?></h3>
                <h2 class="cta-main-headline"><?php echo esc_html($cta_title); ?></h2>
                <p class="cta-description-copy"><?php echo esc_html($cta_desc); ?></p>
                <div class="cta-button-row">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="portfolio-btn btn-primary cta-pill-action">
                        <?php echo esc_html($cta_btn_text); ?>
                    </a>
                </div>
            </div>

        </div>
    </section>
</main>

<?php 
// This line loads your foot.php / footer.php file cleanly to terminate the document execution timeline
get_footer(); 
?>