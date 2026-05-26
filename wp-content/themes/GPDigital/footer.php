<?php
/**
 * Description: Master Theme Footer Layout Canvas.
 */
?>

</div><!-- CLOSE #page-wrapper -->

<footer class="site-footer">
    <div class="container footer-container">
        <div class="footer-grid">

            <div class="footer-col">
                <h4>Explore</h4>
                <?php wp_nav_menu(array('theme_location' => 'footer-explore-column', 'container' => false, 'menu_class' => 'footer-links')); ?>
            </div>

            <div class="footer-col">
                <h4>Services</h4>
                <?php wp_nav_menu(array('theme_location' => 'footer-services-column', 'container' => false, 'menu_class' => 'footer-links')); ?>
            </div>

            <div class="footer-col">
                <h4>Support</h4>
                <?php wp_nav_menu(array('theme_location' => 'footer-support-column', 'container' => false, 'menu_class' => 'footer-links')); ?>
            </div>

            <div class="footer-col">
                <h4>Legal Policies</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a></li>
                    <li><a href="<?php echo esc_url(home_url('/terms-and-conditions')); ?>">Terms & Conditions</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom-row">
                <div class="footer-socials">
                    <?php 
                    // Fetch the raw option array text string directly out from native core tables records
                    $raw_json_string = get_option('gp_studio_dynamic_social_links_data', '');
                    
                    // FIXED: Secondary unslash guard guarantees clean code decoding paths
                    $clean_json_string = wp_unslash($raw_json_string);
                    $social_links_array = !empty($clean_json_string) ? json_decode($clean_json_string, true) : array();

                    if (!empty($social_links_array) && is_array($social_links_array)) : 
                        foreach ($social_links_array as $social_profile) :
                            
                            $profile_name = isset($social_profile['name']) ? trim($social_profile['name']) : 'Profile';
                            $profile_icon = isset($social_profile['icon']) ? trim($social_profile['icon']) : 'fa-solid fa-link';
                            $profile_link = isset($social_profile['url']) ? trim($social_profile['url']) : '#';

                            if (empty($profile_link) || $profile_link === '#') continue;
                    ?>
                            <!-- Dynamic Infinite Social Link Element -->
                            <a href="<?php echo esc_url($profile_link); ?>" target="_blank" aria-label="<?php echo esc_attr($profile_name); ?>">
                                <i class="<?php echo esc_attr($profile_icon); ?> social-svg" style="font-size: 20px; line-height: 1;"></i>
                            </a>
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </div>
                
                <p class="copyright-string">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
<?php echo "<!-- FOOTER END -->"; ?>