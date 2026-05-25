<?php
/**
 * GP Digital Web Studio - Core Theme Engine Block
 */

function gp_studio_theme_dependencies() {
    // 1. Enqueue Swiper v9 CSS Core Asset Library Framework CDN
    wp_enqueue_style('swiper-cdn-css', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.4.1/swiper-bundle.css', array(), '9.4.1');

    // 2. FIXED: Enqueue the FULL Font Awesome distribution kit to load Solid, Regular, and Brand shapes seamlessly
    wp_enqueue_style('font-awesome-cdn', 'https://cloudflare.com', array(), '6.4.2');

    // 3. Enqueue Your Restructured Local Custom Main Stylesheet
    wp_enqueue_style('gp-studio-main-styles', get_template_directory_uri() . '/css/styles.css', array('swiper-cdn-css', 'font-awesome-cdn'), '1.0.0');

    // 4. Enqueue Swiper v9 JS Production Bundle Core Library
    wp_enqueue_script('swiper-cdn-js', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.4.1/swiper-bundle.min.js', array(), '9.4.1', true);

    // 5. Enqueue Your Master Local Client Interactive Functionality JavaScript Script
    wp_enqueue_script('gp-studio-master-scripts', get_template_directory_uri() . '/js/script.js', array('swiper-cdn-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'gp_studio_theme_dependencies');

function gp_studio_theme_features_setup() {
    add_theme_support('post-thumbnails'); 
    add_theme_support('title-tag');
    
    // Register Dynamic Custom Logo Support
    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 50,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Register Menu Placements
    register_nav_menus(array(
        'primary-header-navigation' => __('Top Menu Links', 'gp-digital-studio'),
        'footer-explore-column'     => __('Footer Explore Link Track', 'gp-digital-studio'),
        'footer-services-column'    => __('Footer Services Link Track', 'gp-digital-studio'),
        'footer-support-column'     => __('Footer Support Link Track', 'gp-digital-studio')
    ));
}
add_action('after_setup_theme', 'gp_studio_theme_features_setup');

// Register Custom Post Types for your Portfolio projects and Studio Services entries
function gp_studio_register_all_custom_post_types() {
    
    // Portfolio Case Studies
    register_post_type('portfolio', array(
        'labels' => array(
            'name'          => __('Portfolio Work', 'gp-digital-studio'),
            'singular_name' => __('Project Case Study', 'gp-digital-studio'),
        ),
        'public'       => true,
        'has_archive'  => false, 
        'rewrite'      => array('slug' => 'portfolio-work'), 
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-portfolio'
    ));

    // Studio Services Core Post Type
    register_post_type('studio_service', array(
        'labels' => array(
            'name'               => __('Services', 'gp-digital-studio'),
            'singular_name'      => __('Service Detail', 'gp-digital-studio'),
            'add_new_item'       => __('Add New Service Page', 'gp-digital-studio'),
            'edit_item'          => __('Edit Service Details', 'gp-digital-studio'),
            'all_items'          => __('All Studio Services', 'gp-digital-studio'),
            'popup_item_title'   => __('Service Metadata', 'gp-digital-studio'),
        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'has_archive'        => false, 
        'capability_type'    => 'page',
        'rewrite'            => array('slug' => 'service-detail', 'with_front' => false), 
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
        'menu_icon'          => 'dashicons-rest-api'
    ));
     // Knowledge Base Core Post Type
    register_post_type('knowledge_base', array(
        'labels' => array(
            'name'          => __('Knowledge Base', 'gp-digital-studio'),
            'singular_name' => __('KB Article', 'gp-digital-studio'),
            'add_new_item'  => __('Add New KB Question', 'gp-digital-studio'),
            'edit_item'     => __('Edit KB Question Details', 'gp-digital-studio'),
            'all_items'     => __('All KB Questions', 'gp-digital-studio'),
        ),
        'public'       => true,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'kb-article'),
        'supports'     => array('title', 'editor'), // Title holds the question, Editor holds the answer
        'menu_icon'    => 'dashicons-welcome-learn-more'
    ));

    // Dynamic KB Categories / Topics List
    register_taxonomy('kb_category', 'knowledge_base', array(
        'labels' => array(
            'name'              => __('KB Topics', 'gp-digital-studio'),
            'singular_name'     => __('KB Topic', 'gp-digital-studio'),
            'search_items'      => __('Search Topics', 'gp-digital-studio'),
            'all_items'         => __('All Topics', 'gp-digital-studio'),
            'edit_item'         => __('Edit Topic', 'gp-digital-studio'),
            'update_item'       => __('Update Topic', 'gp-digital-studio'),
            'add_new_item'      => __('Add New Topic Option', 'gp-digital-studio'),
            'new_item_name'     => __('New Topic Name', 'gp-digital-studio'),
            'menu_name'         => __('KB Topics / Categories', 'gp-digital-studio'),
        ),
        'hierarchical'      => true, // Makes it behave exactly like regular post categories
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'kb-topic'),
    ));
}
add_action('init', 'gp_studio_register_all_custom_post_types');

function gp_studio_inject_customizer_admin_menu() {
    add_theme_page(
        __('Customize', 'gp-digital-studio'), 
        __('Customize', 'gp-digital-studio'), 
        'edit_theme_options',                  
        'customize.php'                        
    );
}
add_action('admin_menu', 'gp_studio_inject_customizer_admin_menu');

// Force classic PHP theme routing priority over FSE block json layers
// function gp_studio_disable_block_template_routing() {
//     remove_theme_support('block-templates');
//     add_filter('wp_is_block_theme', '__return_false', 999);
// }
// add_action('after_setup_theme', 'gp_studio_disable_block_template_routing', 1);


// ==========================================================================
// CENTRALIZED MASTER ROUTING SWITCHBOARD: Handles All Template Logic Safely
// ==========================================================================
function gp_studio_master_template_routing_switchboard($template) {
    
    // Force Clickable Blog Cards Main Index or Single Posts Match
    if (is_single() && get_post_type() === 'post') {
        $forced_single = locate_template(array('single.php'));
        if (!empty($forced_single)) return $forced_single;
    }

    // Force your custom 10-card portfolio main grid page template override
    if (is_post_type_archive('portfolio') || is_page('portfolio')) {
        $custom_portfolio = locate_template(array('page-portfolio.php'));
        if (!empty($custom_portfolio)) {
            wp_reset_postdata();
            return $custom_portfolio;
        }
    }
    
    // Force your custom full width 3-column services index showcase page template override
    if (is_post_type_archive('studio_service') || is_page('services')) {
        $custom_services = locate_template(array('page-services.php'));
        if (!empty($custom_services)) {
            wp_reset_postdata();
            return $custom_services;
        }
    }

    // SECURE GUARD: If rendering a standard static page, drop all background archive filters
    if (is_page() && !is_front_page()) {
        $page_slug = get_post_field('post_name', get_the_ID());
        $page_template = locate_template(array('page-' . $page_slug . '.php', 'page.php'));
        if (!empty($page_template)) {
            wp_reset_postdata(); // Flushes local query pointers cleanly out of active memory
            return $page_template;
        }
    }

    // Force your custom Knowledge Base showcase layout template override
    if (is_post_type_archive('knowledge_base') || is_page('kb') || is_page('knowledge-base')) {
        $custom_kb = locate_template(array('page-kb.php'));
        if (!empty($custom_kb)) {
            wp_reset_postdata();
            return $custom_kb;
        }
    }

    if (is_page() && !is_front_page()) {
        $page_slug = get_post_field('post_name', get_the_ID());
        $page_template = locate_template(array('page-' . $page_slug . '.php', 'page.php'));
        if (!empty($page_template)) {
            wp_reset_postdata();
            return $page_template;
        }
    }


    
    return $template;
}
add_filter('template_include', 'gp_studio_master_template_routing_switchboard', 99);


// ==========================================================================
// MANUAL METABOX INJECTION FRAMEWORK: Handle Custom Post Type Meta Fields
// ==========================================================================
function gp_studio_add_services_manual_meta_box() {
    add_meta_box(
        'gp_studio_service_icon_box',                  
        __('Service Icon Settings', 'gp-digital-studio'), 
        'gp_studio_render_services_icon_box_callback', 
        'studio_service',                               
        'normal',                                       
        'high'                                          
    );
}
add_action('add_meta_boxes', 'gp_studio_add_services_manual_meta_box');

function gp_studio_render_services_icon_box_callback($post) {
    wp_nonce_field('gp_studio_save_service_icon_action', 'gp_studio_service_icon_nonce');
    $saved_icon_code = get_post_meta($post->ID, 'service_icon_type', true);
    ?>
    <div style="padding: 10px 0;">
        <label for="service_icon_type" style="display:block; font-weight:700; margin-bottom:10px; font-size:1rem; color:#23282d;">Font Awesome Icon Code Class</label>
        <p style="color:#646970; margin-top:-5px; margin-bottom:12px; font-style:italic;">Type any complete icon class string from the fontawesome.com library website directory (e.g., <code>fa-solid fa-laptop-code</code> or <code>fa-brands fa-html5</code>).</p>
        <input type="text" name="service_icon_type" id="service_icon_type" value="<?php echo esc_attr($saved_icon_code); ?>" style="width:100%; max-width:500px; padding:10px; font-size:1rem; border:1px solid #8c8f94; border-radius:4px; font-family:monospace;" placeholder="fa-solid fa-code">
    </div>
    <?php
}

function gp_studio_save_services_icon_meta_data($post_id) {
    if (!isset($_POST['gp_studio_service_icon_nonce']) || !wp_verify_nonce($_POST['gp_studio_service_icon_nonce'], 'gp_studio_save_service_icon_action')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_page', $post_id)) return;

    if (isset($_POST['service_icon_type'])) {
        $clean_icon_string = sanitize_text_field($_POST['service_icon_type']);
        update_post_meta($post_id, 'service_icon_type', $clean_icon_string);
    }
}
add_action('save_post', 'gp_studio_save_services_icon_meta_data');

// --- THE MASTER REPAIR HOOK: Force WordPress to Block All Ghost FSE Templates ---
function gp_studio_annihilate_fse_template_bleeding() {
    // Strips away Full Site Editing theme template routing checks completely
    remove_theme_support('block-templates');
    remove_theme_support('block-template-parts');
    
    // Explicitly overrides the block-theme state check to return absolute false
    add_filter('wp_is_block_theme', '__return_false', 9999);
    
    // Forces the template locator to ignore empty/ghost page.html database records
    add_filter('blueprint_block_templates_render', '__return_false', 9999);
}
add_action('after_setup_theme', 'gp_studio_annihilate_fse_template_bleeding', 1);