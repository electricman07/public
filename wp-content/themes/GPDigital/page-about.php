<?php
/**
 * Template Name: About Me Page
 * Description: Bypasses fallbacks and reads dynamic Smart Custom Fields repeater data arrays.
 */
get_header();
?>

<main>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <!-- About Hero Section -->
        <section class="section about-hero-section">
            <div class="hero-glow-orb"></div>
            <div class="container about-hero-grid">
                <div class="about-hero-text">
                    <h2 class="about-title hero-title"><?php the_title(); ?></h2>
                    <div class="about-main-body-content">
                        <?php the_content(); ?>
                    </div>
                </div>
                <div class="about-hero-image-wrapper">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('class' => 'about-profile-pic')); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/me.jpg" alt="Default Profile" class="about-profile-pic">
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endwhile; endif; ?>

    <!-- 🛠️ DYNAMIC TECHNICAL SKILLS SECTION (SMART CUSTOM FIELDS REPEATER) -->
    <section class="section skills-section">
        <div class="container">
            <h2 class="sidebar-heading" style="text-align: center; margin-bottom: 40px;">Technical Skills</h2>
            <div class="skills-showcase-grid">
                
                <?php 
                // SCF::get() extracts your full repeater block directly into an array mapping
                $skills_group = SCF::get('skills_list'); 
                
                if ( !empty($skills_group) ) : foreach ( $skills_group as $skill ) : 
                    // Parse sub-field parameters cleanly
                    $skill_title = isset($skill['skill_title']) ? $skill['skill_title'] : '';
                    $skill_desc  = isset($skill['skill_description']) ? $skill['skill_description'] : '';
                    $skill_icon  = isset($skill['skill_icon_type']) ? $skill['skill_icon_type'] : 'frontend';

                    // Safety Check: If a ghost row is generated without a title, skip it instantly
                    if ( empty($skill_title) ) continue;
                ?>
                    <div class="skill-group-card card">
                        <div class="skill-icon-box">
                            <?php 
                            // Normalize string parameters to prevent string case-matching mismatches
                            $icon_check = strtolower(trim($skill_icon));

                            // 1. MATCH: Frontend Architecture
                            if ($icon_check === 'frontend' || strpos($icon_check, 'frontend') !== false) : ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                            
                            <?php 
                            // 2. MATCH: UI/UX Optimization
                            elseif ($icon_check === 'uiux' || strpos($icon_check, 'ui/ux') !== false || strpos($icon_check, 'optimization') !== false) : ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                    <line x1="8" y1="21" x2="16" y2="21"></line>
                                    <line x1="12" y1="17" x2="12" y2="21"></line>
                                </svg>

                            <?php 
                            // 3. NEW MATCH: Backend Development (Outputs Terminal Prompt Gear Visual Anchor)
                            elseif ($icon_check === 'backend' || strpos($icon_check, 'backend') !== false) : ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="4 17 10 11 4 5"></polyline>
                                    <line x1="12" y1="19" x2="20" y2="19"></line>
                                </svg>

                            <?php 
                            // 4. NEW MATCH: Database Services (Outputs Data Server Stack Cylinder Visual Anchor)
                            elseif ($icon_check === 'database' || strpos($icon_check, 'database') !== false || strpos($icon_check, 'data') !== false) : ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                    <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                                    <path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"></path>
                                </svg>
                            
                            <?php 
                            // 5. FALLBACK MATCH: Web Systems & SEO (Folder Icon)
                            else : ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <h3><?php echo esc_html($skill_title); ?></h3>
                        <p><?php echo esc_html($skill_desc); ?></p>
                    </div>
                <?php endforeach; endif; ?>

            </div>
        </div>
    </section>

    <!-- Experience & Education Dual Timeline Section -->
    <section class="section timeline-section">
        <div class="container timeline-dual-grid">
            
            <!-- Column 1: Experience Loop -->
            <div class="timeline-column">
                <h2 class="timeline-column-title">
                    <svg class="timeline-title-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    Professional Experience
                </h2>
                
                <?php 
                $experience_group = SCF::get('experience_history');
                if ( !empty($experience_group) ) : foreach ( $experience_group as $job ) : 
                    // EXTRA REPAIR DETECTOR: Looks for years_range, year_range, or date_range parameters interchangeably
                    $exp_years = isset($job['years_range']) ? $job['years_range'] : (isset($job['year_range']) ? $job['year_range'] : (isset($job['date_range']) ? $job['date_range'] : ''));
                    $exp_title = isset($job['job_title']) ? $job['job_title'] : '';
                    $exp_comp  = isset($job['company_name']) ? $job['company_name'] : '';
                    $exp_desc  = isset($job['job_description']) ? $job['job_description'] : '';

                    if ( empty($exp_title) ) continue;
                ?>
                    <div class="about-timeline-card card">
                        <!-- If data pulls completely blank, fallback text will flag to confirm structural parsing -->
                        <p class="timeline-card-date"><?php echo !empty($exp_years) ? esc_html($exp_years) : 'Date Unassigned'; ?></p>
                        <h3 class="timeline-card-heading"><?php echo esc_html($exp_title); ?></h3>
                        <p class="timeline-card-company"><?php echo esc_html($exp_comp); ?></p>
                        <div class="timeline-card-body"><p><?php echo esc_html($exp_desc); ?></p></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <!-- Column 2: Education Loop -->
            <div class="timeline-column">
                <h2 class="timeline-column-title">
                    <svg class="timeline-title-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"></path></svg>
                    Education & Qualifications
                </h2>
                
                <?php 
                $education_group = SCF::get('education_history');
                if ( !empty($education_group) ) : foreach ( $education_group as $edu ) : 
                    // EXTRA REPAIR DETECTOR: Looks for years_range, year_range, or date_range parameters interchangeably
                    $edu_years = isset($edu['years_range']) ? $edu['years_range'] : (isset($edu['year_range']) ? $edu['year_range'] : (isset($edu['date_range']) ? $edu['date_range'] : ''));
                    $edu_title = isset($edu['degree_title']) ? $edu['degree_title'] : '';
                    $edu_inst  = isset($edu['institution_name']) ? $edu['institution_name'] : '';
                    $edu_desc  = isset($edu['degree_description']) ? $edu['degree_description'] : '';

                    if ( empty($edu_title) ) continue;
                ?>
                    <div class="about-timeline-card card">
                        <p class="timeline-card-date"><?php echo !empty($edu_years) ? esc_html($edu_years) : 'Date Unassigned'; ?></p>
                        <h3 class="timeline-card-heading"><?php echo esc_html($edu_title); ?></h3>
                        <p class="timeline-card-company"><?php echo esc_html($edu_inst); ?></p>
                        <div class="timeline-card-body"><p><?php echo esc_html($edu_desc); ?></p></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

        </div>
    </section>
</main>

<?php get_footer(); ?>