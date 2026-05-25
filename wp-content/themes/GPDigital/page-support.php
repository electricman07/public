<?php
/**
 * Template Name: Support
 */
get_header(); 
?>

<main class="support-hub-main-wrapper">
    <!-- Support Hero Section Header -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title"><?php the_title(); ?></h2>
            <div class="portfolio-lead">
                <?php 
                if (have_posts()) : while (have_posts()) : the_post();
                    the_content();
                endwhile; endif; 
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

    <!-- Support Systems Grid Section -->
     <section class="section portfolio-grid-section">
        <div class="container">
            
            <div class="support-showcase-grid">
                
                <!-- Card 1: Direct Assistance Portal -->
                <div class="support-system-card card" onclick="if(!event.target.closest('.portfolio-btn')) location.href='<?php echo esc_url(home_url('/contact')); ?>';">
                    <div class="support-icon-box-wrapper">
                        <div class="inner-icon-box">
                        <i class="fa-solid fa-headset support-library-icon"></i>
                        </div>
                    </div>
                    <div class="support-card-content">
                        <h3>Direct Assistance</h3>
                        <p>Need direct system optimization help? Submit a secure message transmission log directly to our help desk matrix loop.</p>
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="portfolio-btn btn-primary support-action-btn">Contact Support</a>
                    </div>
                </div>

                <!-- Card 2: General FAQ Portal -->
                <div class="support-system-card card" onclick="if(!event.target.closest('.portfolio-btn')) location.href='<?php echo esc_url(home_url('/faq')); ?>';">
                    <div class="support-icon-box-wrapper">
                        <div class="inner-icon-box">
                        <i class="fa-solid fa-circle-question support-library-icon"></i>
                    </div>
                    </div>
                    <div class="support-card-content">
                        <h3>General FAQ's</h3>
                        <p>Find instant, automated answers to standard onboarding queries, billing rules, and light/dark theme toggle optimizations.</p>
                        <a href="<?php echo esc_url(home_url('/faq')); ?>" class="portfolio-btn btn-primary support-action-btn">View FAQs</a>
                    </div>
                </div>

                <!-- Card 3: Knowledge Base Portal -->
                <div class="support-system-card card" onclick="if(!event.target.closest('.portfolio-btn')) location.href='<?php echo esc_url(home_url('/kb')); ?>';">
                    <div class="support-icon-box-wrapper">
                        <div class="inner-icon-box">
                        <i class="fa-solid fa-book-bookmark support-library-icon"></i>
                    </div>
                    </div>
                    <div class="support-card-content">
                        <h3>Knowledge Base</h3>
                        <p>Search our complete documentation directory logs, server audit blueprints, and standard troubleshooting configurations.</p>
                        <a href="<?php echo esc_url(home_url('/kb')); ?>" class="portfolio-btn btn-primary support-action-btn">Search Articles</a>
                    </div>
                </div>

            </div>

        </div>
    </section>
</main>

<?php 

get_footer(); 
?>