<?php
/**
 * Template Name: Portfolio Case Study Detail
 * Description: Dynamic single post template layout for Portfolio Custom Post Types.
 */
get_header();
?>

<main class="portfolio-detail-main">
    <?php if (have_posts()) : while (have_posts()) : the_post(); 
        $live_site_link = get_post_meta(get_the_ID(), 'project_live_url', true) ?: '#';
        $github_repository_link = get_post_meta(get_the_ID(), 'project_github_url', true) ?: '#';
    ?>
        
        <!-- Project Hero Presentation Canvas -->
        <section class="section portfolio-hero-section">
            <div class="hero-glow-orb"></div>
            <div class="container portfolio-hero-container">
                
                <!-- Flat Text Non-Link Back Trigger -->
                <p class="back-navigation-text" onclick="location.href='<?php echo esc_url(home_url('/portfolio')); ?>';">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Back to Portfolio Main Page
                </p>

                <h1 class="portfolio-title hero-title"><?php the_title(); ?></h1>
                <p class="portfolio-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
            </div>
        </section>

        <!-- Main Case Breakdown Editorial Layout Block -->
        <section class="section portfolio-detail-content-section">
            <div class="container portfolio-detail-narrow-box">
                
                <!-- Large Top Feature Graphic Image Box -->
                <div class="portfolio-detail-feature-image-wrapper">
                    <?php 
                    // Fetches the raw image URL path string directly, matching our optimized homepage setup
                    $detail_image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    
                    if (!empty($detail_image_url)) : ?>
                        <img src="<?php echo esc_url($detail_image_url); ?>" alt="<?php the_title_attribute(); ?>">
                    <?php else : ?>
                        <!-- Clear fallback structural background box model ensures layout sizing remains active -->
                        <div class="placeholder-fallback" style="background:#eaeaea; width:100%; height:400px; border-radius:16px; display:block;"></div>
                    <?php endif; ?>
                </div>

                <!-- Dynamic Actions Control Strip Panel -->
                <div class="portfolio-detail-actions-strip card">
                    <h3>Project Gateways</h3>
                    <div class="project-btn-group" style="max-width: 500px; margin: 20px auto 0 auto;">
                        <!-- FIXED: Class name changed to portfolio-btn to hook your theme button styles -->
                        <a href="<?php echo esc_url($github_repository_link); ?>" target="_blank" class="portfolio-btn btn-secondary">See Code Repository</a>
                        <a href="<?php echo esc_url($live_site_link); ?>" target="_blank" class="portfolio-btn btn-primary">Launch Live Site</a>
                    </div>
                </div>

                <!-- Rich Text Project Editorial Body Content -->
                <div class="portfolio-detail-article-body">
                    <?php the_content(); ?>
                </div>

            </div>
        </section>

    <?php endwhile; endif; ?>

    <!-- Bottom Recommendations Slider Carousel Block -->
    <section class="section portfolio-detail-sliders-block">
        <div class="container">
            <div class="slider-header-strip">
                <h3>Explore Other Work</h3>
                <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>" class="slider-redirect-link">View All Projects</a>
            </div>
            
            <!-- Swiper Dynamic Slider Footprint Element -->
            <div class="swiper related-projects-detail-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query alternative project records, skipping the current active case study item
                    $other_projects_query = new WP_Query(array(
                        'post_type'      => 'portfolio',
                        'posts_per_page' => 4,
                        'post__not_in'   => array(get_the_ID()), // Excludes the current active post
                        'orderby'        => 'rand'                // Randomizes recommendation deck variations
                    ));

                    if ($other_projects_query->have_posts()) : while ($other_projects_query->have_posts()) : $other_projects_query->the_post();
                    ?>
                        <div class="swiper-slide project-card clickable-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="project-img-container">
                                <?php if (has_post_thumbnail()) : the_post_thumbnail('medium'); else : ?>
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
                        echo '<p>No other projects logged in the directory yet.</p>';
                    endif; 
                    ?>
                </div>
                <!-- Navigation Arrows & Dot Pagination Indicators Layers -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </section>
</main>

<!-- Inlines unique initialization logic loops specifically matching this carousel identifier target -->
<script>
    window.addEventListener('load', () => {
        if (document.querySelector('.related-projects-detail-slider')) {
            Swiper.use([Swiper.Navigation, Swiper.Pagination, Swiper.Autoplay]);

            new Swiper('.related-projects-detail-slider', {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 25,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true
                },
                breakpoints: {
                    650: { slidesPerView: 2 },
                    950: { slidesPerView: 3 }
                }
            });
        }
    });
</script>

<?php get_footer(); ?>