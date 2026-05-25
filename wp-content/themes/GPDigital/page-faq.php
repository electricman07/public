<?php
/**
 * Template Name: FAQ
 */
get_header(); 
?>

<main class="faq-main-index-wrapper">
    <!-- FAQ Hero Section Header: Matches your portfolio/services left-aligned layout precisely -->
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

    <!-- FAQ Accordion Layout Section -->
    <section class="section faq-content-section">
        <div class="container">
            <div class="accordion-container" style="margin: 0 auto;">

                <?php
                // Fetch the full dynamic repeater list block out from Smart Custom Fields
                $faq_dataset_loop = SCF::get('faq_repeater_list');

                if (!empty($faq_dataset_loop)) : 
                    foreach ($faq_dataset_loop as $faq_item) :
                        $faq_question = isset($faq_item['faq_question_text']) ? $faq_item['faq_question_text'] : '';
                        $faq_answer   = isset($faq_item['faq_answer_text']) ? $faq_item['faq_answer_text'] : '';

                        // Skip rendering the accordion block completely if an input row lacks a question title
                        if (empty($faq_question)) continue;
                ?>
                        <!-- Dynamic Accordion Row Element: Hooked straight to your script.js logic -->
                        <div class="faq-accordion-item">
                            <button class="accordion-trigger" aria-expanded="false">
                                <span class="question-text"><?php echo esc_html($faq_question); ?></span>
                                <svg class="accordion-arrow-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                            <div class="accordion-content-panel">
                                <div class="accordion-inner-text">
                                    <p><?php echo esc_html($faq_answer); ?></p>
                                </div>
                            </div>
                        </div> <!-- End .faq-accordion-item -->
                <?php 
                    endforeach; 
                else :
                    echo '<p class="text-center" style="padding: 40px; color: var(--text-color); opacity: 0.7;">No automated accordion rows have been configured inside the backend panel entries yet.</p>';
                endif; 
                ?>

            </div>
        </div>
    </section>
</main>

<?php 

get_footer(); 
?>