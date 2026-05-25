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
            <p class="portfolio-lead">
                <?php 
                if (have_posts()) : while (have_posts()) : the_post();
                    // Process block codes and text paragraph taglines dynamically
                    // the_content();
                endwhile; endif; 
                ?>
            </p>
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
                            <p><a href="mailto:hello@gpdigital.studio">hello@gpdigital.studio</a></p>
                        </div>
                    </div>

                    <div class="contact-gateway-card card">
                        <div class="contact-icon-wrapper-shell">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-gateway-text-block">
                            <h4>Studio Operations Location</h4>
                            <p>Thompson-Nicola, BC, Canada</p>
                        </div>
                    </div>

                    <div class="contact-gateway-card card">
                        <div class="contact-icon-wrapper-shell">
                            <i class="fa-solid fa-share-nodes"></i>
                        </div>
                        <div class="contact-gateway-text-block">
                            <h4>Professional Connectivity</h4>
                            <div class="contact-social-strip-row">
                                <a href="#" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                                <a href="#" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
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

                    <!-- ADDED: Reason to Contact Dynamic Dropdown Menu -->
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

get_footer(); 
?>