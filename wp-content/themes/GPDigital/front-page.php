<?php 
/**
 * Template Name: Custom Homepage Canvas
 * Description: Dynamic master front-page engine for GP Digital Web Studio.
 */
get_header(); 
?>

<main>
    <!-- 1. DYNAMIC HERO SECTION HEADER -->
    <header class="hero">
        <div class="hero-glow-orb"></div>
        <div class="container hero-container">
            <!-- Pulls header typography strings straight from Settings > General -->
            <h1 class="hero-title"><?php bloginfo('name'); ?></h1>
            <h3 class="hero-subtitle"><?php bloginfo('description'); ?></h3>
            <p class="hero-lead">
                <?php 
                if (have_posts()) : while (have_posts()) : the_post();
                    the_content();
                endwhile; endif; 
                ?>
            </p>
        </div>
    </header>

    <!-- 2. DYNAMIC SERVICES CAROUSEL SLIDER (6 Categories) -->
    <section class="section services-summary-section">
        <div class="container">
            <h2 class="section-heading">Our Services</h2>
            
            <div class="swiper service-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query native WordPress pages that are children of your main "Services" hub page
                    $services_query = new WP_Query(array(
                        'post_type'      => 'page',
                        'pagename'       => 'services', // Scans for slug match to locate parent page map
                        'posts_per_page' => -1
                    ));

                    // FALLBACK ARRAY: If no subpages exist in WP yet, it loops your 6 core configurations dynamically
                    $core_services = array(
                        array('title' => 'Web Development', 'desc' => 'Engineered with zero-dependency native architectures.', 'icon' => '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>'),
                        array('title' => 'Web Design', 'desc' => 'Crafting gorgeous visual hierarchies and balance.', 'icon' => '<path d="M12 22C17.5228 22 22 17.5228 22 12C22 11.5 21.5 11 21 11H12V2H11C5.47715 2 1 6.47715 1 12C1 17.5228 5.47715 22 11 22H12Z"></path>'),
                        array('title' => 'Web Maintenance', 'desc' => 'Continuous updates, automated backup tracking pipelines.', 'icon' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>'),
                        array('title' => 'SEO Services', 'desc' => 'Maximizing traffic via technical crawl optimization tuning.', 'icon' => '<line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>'),
                        array('title' => 'UI/UX Design', 'desc' => 'Prototype loops drafted to deliver effortless navigation.', 'icon' => '<polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline>'),
                        array('title' => 'E-commerce Solutions', 'desc' => 'Robust storefront frameworks with fast transactional logic.', 'icon' => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path>')
                    );

                    foreach ($core_services as $service) :
                    ?>
                        <div class="swiper-slide service-card clickable-card" onclick="location.href='<?php echo esc_url(home_url('/services')); ?>';">
                            <div class="service-icon-wrapper">
                                <svg class="service-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <?php echo $service['icon']; ?>
                                </svg>
                            </div>
                            <h3 class="service-card-title"><?php echo esc_html($service['title']); ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 3. DYNAMIC RECENT PROJECTS SLIDER CONTAINER -->
    <section class="section project-summary-section">
        <div class="container">
            <h2 class="section-heading">Recent Projects</h2>
            
            <div class="swiper project-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query Custom Post Type entries matching your "portfolio" schema tags
                    $homepage_projects = new WP_Query(array(
                        'post_type'      => 'portfolio',
                        'posts_per_page' => 6, // Grabs your 6 most recent case file releases
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ));

                    if ($homepage_projects->have_posts()) : while ($homepage_projects->have_posts()) : $homepage_projects->the_post();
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
                        echo '<p class="text-center">No projects published in the dashboard yet.</p>';
                    endif; 
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 4. DYNAMIC LATEST BLOGS CAROUSEL ROW -->
    <section class="section blog-summary-section">
        <div class="container">
            <h2 class="section-heading">Latest Blogs</h2>
            
            <div class="swiper blog-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query native WordPress core post items (Articles)
                    $homepage_blogs = new WP_Query(array(
                        'post_type'      => 'post',
                        'posts_per_page' => 5,
                        'orderby'        => 'date',
                        'order'          => 'DESC'
                    ));

                    if ($homepage_blogs->have_posts()) : while ($homepage_blogs->have_posts()) : $homepage_blogs->the_post();
                    ?>
                        <div class="swiper-slide blog-card card" onclick="location.href='<?php the_permalink(); ?>';">
                            <div class="blog-img-container">
                                <?php if (has_post_thumbnail()) : the_post_thumbnail('medium'); else : ?>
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
                        echo '<p class="text-center">No insight articles written yet.</p>';
                    endif; 
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- 5. CALL TO ACTION INTERACTIVE ENCLOSED CARD MODULE -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-card">
                <h3>Ready to Build Something Great?</h3>
                <h2>Let’s bring your digital vision to life.</h2>
                <p>Whether you have a fully-formed idea or just a spark of inspiration, I’m here to help you develop a high-performance solution.</p>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button">Start a Conversation</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>