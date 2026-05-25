<?php
/**
 * Template Name: Knowledge Base Matrix Directory
 * Description: High-utility asymmetric layout filtering Q&A modules dynamically using JavaScript.
 */
get_header(); 
?>

<main class="kb-main-index-canvas">
    <!-- Hero Section Area Block Header -->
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
            
            <!-- Real-Time Interactive Search Processing Input -->
            <div style="margin-top: 35px; max-width: 600px;">
                <div class="global-search-input-wrapper" style="background: var(--card-bg); border: 1px solid rgba(0, 123, 255, 0.15); border-radius: 8px; padding: 5px 15px; display: flex; align-items: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--primary-blue)" stroke-width="2.5" style="width: 20px; height: 20px; margin-right: 12px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="kb-search-input" placeholder="Type keywords to filter help answers instantly..." style="width:100%; border:none; background:transparent; outline:none; font-size:1.05rem; padding: 10px 0; color: var(--text-color);">
                </div>
            </div>
        </div>
    </section>

    <!-- Asymmetric Main Grid Display -->
    <section class="section portfolio-grid-section" style="padding-top: 20px;">
        <div class="container kb-split-layout-grid">
            
            <!-- LEFT COLUMN: Dynamic Accordion Questions & Answers List -->
            <div class="kb-main-articles-column">
                <div id="search-fallback-message" style="display: none; padding: 30px; background: rgba(0,123,255,0.03); border-radius: 8px; border: 1px dashed rgba(0,123,255,0.2); margin-bottom: 20px; text-align: center; color: var(--text-color);">
                    <p style="margin: 0; opacity: 0.8;">No documentation entries match your current filter selection query.</p>
                </div>

                <?php
                $kb_posts_query = new WP_Query(array(
                    'post_type'      => 'knowledge_base',
                    'posts_per_page' => -1,
                    'orderby'        => 'date',
                    'order'          => 'DESC'
                ));

                if ($kb_posts_query->have_posts()) : while ($kb_posts_query->have_posts()) : $kb_posts_query->the_post();
                    // Fetch assigned topics data terms to attach to the accordion item dataset attributes
                    $assigned_topics = wp_get_post_terms(get_the_ID(), 'kb_category');
                    $topic_slugs_list = array();
                    $topic_names_list = array();
                    
                    foreach ($assigned_topics as $topic) {
                        $topic_slugs_list[] = esc_attr($topic->slug);
                        $topic_names_list[] = esc_html($topic->name);
                    }
                    
                    $data_tags_string = implode(' ', $topic_slugs_list);
                    $display_tag_label = !empty($topic_names_list) ? $topic_names_list[0] : 'General';
                ?>
                    <!-- Dynamic KB Item Block: Shared properties with script.js search engine -->
                    <div class="kb-accordion-item faq-accordion-item" data-tags="<?php echo $data_tags_string; ?>">
                        <button class="kb-accordion-trigger accordion-trigger">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <span class="article-category-tag" style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: var(--primary-blue); letter-spacing: 0.5px;"><?php echo $display_tag_label; ?></span>
                                <span class="article-question question-text"><?php the_title(); ?></span>
                            </div>
                            <svg class="accordion-arrow-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        
                        <div class="kb-accordion-content-panel accordion-content-panel">
                            <div class="kb-accordion-inner-text accordion-inner-text">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </div>
                <?php 
                endwhile; wp_reset_postdata(); endif; 
                ?>
            </div>

            <!-- RIGHT COLUMN: Dynamic Topics Filtering Sidebar Aside Panel -->
            <aside class="kb-sidebar-column">
                <div class="kb-sidebar-card card" style="padding: 30px; background: var(--card-bg); border-radius: 12px; box-shadow: var(--shadow);">
                    <h4 class="sidebar-heading" style="font-size: 1.1rem; font-weight: 700; text-transform: uppercase; color: var(--text-color); margin: 0 0 20px 0; letter-spacing: 0.5px;">Topics</h4>
                    
                    <div class="sidebar-category-buttons-list" style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Clear Master Filter Reset Button Control -->
                        <button id="clear-filters-btn" class="sidebar-category-btn is-active" style="width:100%; text-align: left; padding: 12px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; border: 1px solid rgba(0,123,255,0.15); background: transparent; color: var(--text-color);">All Documentation</button>
                        
                        <?php
                        // FETCH TOPICS DYNAMICALLY: Loops through all logged taxonomy terms completely automatically
                        $dynamic_kb_topics = get_terms(array(
                            'taxonomy'   => 'kb_category',
                            'hide_empty' => false, // Set to true if you only want to show topics with active entries
                        ));

                        if (!empty($dynamic_kb_topics) && !is_wp_error($dynamic_kb_topics)) : 
                            foreach ($dynamic_kb_topics as $topic_item) :
                        ?>
                            <!-- Category Filter Item Button: Hooks straight to data-tag listeners inside script.js -->
                            <button class="sidebar-category-btn" data-tag="<?php echo esc_attr($topic_item->slug); ?>" style="width:100%; text-align: left; padding: 12px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; border: 1px solid transparent; background: transparent; color: var(--text-color); opacity: 0.85;">
                                <?php echo esc_html($topic_item->name); ?>
                            </button>
                        <?php 
                            endforeach; 
                        endif; 
                        ?>
                    </div>
                </div>
            </aside>

        </div>
    </section>
</main>

<?php 
wp_reset_query();
get_footer(); 
?>