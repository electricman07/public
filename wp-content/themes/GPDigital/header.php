<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.svg">
    <?php wp_head(); ?> <!-- Critical plugin connection handle hook -->
</head>

<body <?php body_class(); ?>>
    <nav id="navbar">
        <div class="nav-container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <?php 
                if (has_custom_logo()) :
                    // Grab the raw image ID attached to your dashboard custom logo registry slot
                    $custom_logo_id = get_theme_mod('custom_logo');
                    // Fetch the optimized layout image asset source array path string
                    $logo_image_attributes = wp_get_attachment_image_src($custom_logo_id, 'full');
                    
                    if ($logo_image_attributes) : ?>
                        <!-- Outputs the clean, raw image tag exactly like your original static HTML -->
                        <img src="<?php echo esc_url($logo_image_attributes[0]); ?>" class="custom-logo-img" alt="<?php bloginfo('name'); ?>">
                    <?php endif; ?>
                <?php else : ?>
                    <!-- Default fallback image link if no image is uploaded to the dashboard -->
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/Avatar50.png" class="custom-logo-img" alt="Logo">
                <?php endif; ?>
                
                <h1 class="logo-name"><?php bloginfo('name'); ?></h1>
            </a>

            <!-- Dynamic Header Menu rendering framework pipeline -->
            <?php 
            wp_nav_menu(array(
                'theme_location' => 'primary-header-navigation',
                'container'      => false,
                'menu_class'     => 'nav-links'
            )); 
            ?>

            <div class="nav-right">
                <button id="theme-toggle" aria-label="Toggle Page Display Theme">
                    <svg id="icon-moon" class="theme-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                    <svg id="icon-sun" class="theme-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.22" x2="5.64" y2="17.78"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                </button>
                <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
                    <div class="line line1"></div><div class="line line2"></div><div class="line line3"></div>
                </button>
            </div>
        </div>
    </nav>

    <!-- Global Under-Navbar Search Container (Routes query parameters to your live KB filter view) -->
    <div class="global-search-bar">
        <div class="container global-search-container">
            <form action="<?php echo esc_url(home_url('/knowledge-base')); ?>" method="GET" class="global-search-form">
                <div class="global-search-input-wrapper">
                    <svg class="global-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" name="query" id="global-site-search" placeholder="Search the studio portfolio (e.g., SEO, portfolio, contact)...">
                </div>
            </form>
        </div>
    </div>