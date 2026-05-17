<?php
/**
 * GP Digital Web Studio - Core Theme Engine Block
 */

function gp_studio_theme_dependencies() {
    // 1. Enqueue Swiper v9 CSS Core Asset Library Framework
    wp_enqueue_style('swiper-cdn-css', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.4.1/swiper-bundle.css', array(), '9.4.1');

    // 2. Enqueue Your Restructured Local Custom Main Stylesheet
    wp_enqueue_style('gp-studio-main-styles', get_template_directory_uri() . '/css/styles.css', array('swiper-cdn-css'), '1.0.0');

    // 3. Enqueue Swiper v9 JS Production Bundle Core Library (Must load before local scripts)
    wp_enqueue_script('swiper-cdn-js', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.4.1/swiper-bundle.min.js', array(), '9.4.1', true);

    // 4. Enqueue Your Master Local Client Interactive Functionality JavaScript Script
    wp_enqueue_script('gp-studio-master-scripts', get_template_directory_uri() . '/js/script.js', array('swiper-cdn-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'gp_studio_theme_dependencies');

function gp_studio_theme_features_setup() {
    // Enable dynamic control configurations for system components inside dashboards
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails'); // Enables feature graphic image boxes on case cards
    
    add_theme_support('custom-logo', array(
        'height'      => 50,              /* Matches your Avatar50.png vertical height profile */
        'width'       => 50,              /* Matches your Avatar50.png horizontal width profile */
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title'), /* SEO structural accessibility mapping tracking */
    ));
    // Register structural menu target placement arrays
    register_nav_menus(array(
        'primary-header-navigation' => __('Top Menu Links', 'gp-digital-studio'),
        'footer-explore-column'     => __('Footer Explore Link Track', 'gp-digital-studio'),
        'footer-services-column'    => __('Footer Services Link Track', 'gp-digital-studio'),
        'footer-support-column'     => __('Footer Support Link Track', 'gp-digital-studio')
    ));
}
add_action('after_setup_theme', 'gp_studio_theme_features_setup');

// Register Custom Post Types for your Portfolio projects entries layout rows
function gp_studio_register_custom_post_types() {
    register_post_type('portfolio', array(
        'labels' => array(
            'name'          => __('Portfolio Work', 'gp-digital-studio'),
            'singular_name' => __('Project Case Study', 'gp-digital-studio'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'portfolio'),
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-portfolio'
    ));
}
add_action('init', 'gp_studio_register_custom_post_types');

function gp_studio_inject_customizer_admin_menu() {
    // Manually injects a real menu link targeting the native customize.php panel engine
    add_theme_page(
        __('Customize', 'gp-digital-studio'), // Link Text Name
        __('Customize', 'gp-digital-studio'), // Menu Sidebar Title Name
        'edit_theme_options',                  // User Permissions Layer Safety Level
        'customize.php'                        // Direct URL Redirect target path link file
    );
}
add_action('admin_menu', 'gp_studio_inject_customizer_admin_menu');

?>
