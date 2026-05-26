<?php
/**
 * Template Name: Contact
 */
get_header(); 
?>

<main class="contact-main-index-wrapper">
    <!-- Contact Hero Section Header: Matches your portfolio/services left-aligned layout precisely -->
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title"><?php the_title(); ?></h2>
            <div class="portfolio-lead">
                <?php 
                // FIXED: Direct text content extractor handles Gutenberg paragraph blocks safely without running a loop cache lock
                echo wp_kses_post(apply_filters('the_content', get_post_field('post_content', get_the_ID())));
                ?>
            </div>
        </div>
    </section>

    <!-- Asymmetric Two-Column Contact Section -->
    <section class="section contact-content-section">
        <div class="container contact-split-layout-grid">
            
            <!-- Left Column: Direct Studio Communication Channels -->
            <div class="contact-info-column-panel">
                <div class="contact-gateways-stack">
                    
                    <div class="contact-gateway-card card">
                        <div class="contact-icon-wrapper-shell">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-gateway-text-block">
                            <h4>Direct Email</h4>
                            <p><a href="mailto:hello@gpdigital.studio">info@gpdigitalwebstudio.ca</a></p>
                        </div>
                    </div>

                    <div class="contact-gateway-card card">
                        <div class="contact-icon-wrapper-shell">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-gateway-text-block">
                            <h4>Studio Operations Location</h4>
                            <p>Kamloops, BC, Canada</p>
                        </div>
                    </div>

                    <div class="contact-gateway-card card">
                        <div class="contact-icon-wrapper-shell">
                            <i class="fa-solid fa-share-nodes"></i>
                        </div>
                        <div class="contact-gateway-text-block">
                            <h4>Professional Connectivity</h4>
                            <div class="contact-social-strip-row">
                                <?php 
                                // Fetch and clean your absolute raw option string directly out from native core tables records
                                $contact_json_string = wp_unslash(get_option('gp_studio_dynamic_social_links_data', ''));
                                $contact_socials_array = !empty($contact_json_string) ? json_decode($contact_json_string, true) : array();

                                if (!empty($contact_socials_array) && is_array($contact_socials_array)) : 
                                    foreach ($contact_socials_array as $social_profile) :
                                        
                                        $profile_name = isset($social_profile['name']) ? trim($social_profile['name']) : 'Profile';
                                        $profile_icon = isset($social_profile['icon']) ? trim($social_profile['icon']) : 'fa-solid fa-link';
                                        $profile_link = isset($social_profile['url']) ? trim($social_profile['url']) : '#';

                                        if (empty($profile_link) || $profile_link === '#') continue;
                                ?>
                                        <!-- Dynamic Channel Link: Inherits your interactive theme icons flawlessly -->
                                        <a href="<?php echo esc_url($profile_link); ?>" target="_blank" aria-label="<?php echo esc_attr($profile_name); ?>">
                                            <i class="<?php echo esc_attr($profile_icon); ?>"></i>
                                        </a>
                                <?php 
                                    endforeach; 
                                endif; 
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Interactive HTML5 Form Processing Block -->
            <div class="contact-form-column-panel card">
                <form action="#" method="POST" class="studio-interactive-form">
                    
                    <div class="form-input-group-row">
                        <div class="form-field-wrapper">
                            <label for="client_full_name">Full Name</label>
                            <input type="text" id="client_full_name" name="client_name" placeholder="Alex Mercer" required>
                        </div>
                        <div class="form-field-wrapper">
                            <label for="client_email_address">Email Address</label>
                            <input type="email" id="client_email_address" name="client_email" placeholder="alex@example.com" required>
                        </div>
                    </div>

                    <!-- Reason to Contact Dropdown Menu -->
                    <div class="form-field-wrapper">
                        <label for="client_contact_reason">Reason to Contact</label>
                        <select id="client_contact_reason" name="client_reason" required>
                            <option value="" disabled selected hidden>Select a reason...</option>
                            <option value="support">Support</option>
                            <option value="web-site">Web Site</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-field-wrapper">
                        <label for="client_project_subject">Subject</label>
                        <input type="text" id="client_project_subject" name="client_subject" placeholder="Project Scaling Optimization Help" required>
                    </div>

                    <div class="form-field-wrapper">
                        <label for="client_message_textarea">Message Details</label>
                        <textarea id="client_message_textarea" name="client_message" rows="6" placeholder="Describe your software system architecture goals or technical system audit timeline milestones..." required></textarea>
                    </div>

                    <div class="form-submit-action-row" style="text-align: center; margin-top: 25px;">
                        <button type="submit" class="portfolio-btn btn-primary contact-pill-submit">Transmit Message</button>
                    </div>

                </form>
            </div>

        </div> <!-- End .contact-split-layout-grid -->
    </section>
</main>

<?php 
// FORCE TERMINATION: Clears lingering cache indicators completely before loading the footer structure
wp_reset_postdata();
wp_reset_query();

get_footer(); 
?>