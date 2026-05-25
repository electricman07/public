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
                    <li><a href="<?php echo esc_url(home_url('/terms-conditions')); ?>">Terms & Conditions</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom-row">
            <div class="footer-socials">
                <!-- SVG icons remain unchanged -->
            </div>

            <p class="copyright-string">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
<?php echo "<!-- FOOTER END -->"; ?>