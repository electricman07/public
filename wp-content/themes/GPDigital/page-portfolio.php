<?php
/**
 * Template Name: Portfolio
 */
get_header(); 
?>

<main>
    <section class="section portfolio-hero-section">
        <div class="hero-glow-orb"></div>
        <div class="container portfolio-hero-container">
            <h2 class="portfolio-title hero-title">Portfolio</h2>
            <p class="portfolio-lead">Explore our ten most recent case studies. Click any card or title link to view detailed breakdown workflows, integrated tech stacks, and modular architectures.</p>
        </div>
    </section>

    <section class="section portfolio-grid-section">
        <div class="container">
            <div class="portfolio-showcase-grid">

                <?php 
                $portfolio_query = new WP_Query(array(
                    'post_type'      => 'portfolio',
                    'posts_per_page' => 10,
                    'orderby'        => 'date',
                    'order'          => 'DESC'
                ));

                if ($portfolio_query->have_posts()) : while ($portfolio_query->have_posts()) : $portfolio_query->the_post(); 
                    $live_site_link = get_post_meta(get_the_ID(), 'project_live_url', true) ?: '#';
                    $github_repository_link = get_post_meta(get_the_ID(), 'project_github_url', true) ?: '#';
                    
                    $portfolio_img = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '';
                ?>
                        <div class="portfolio-card card" onclick="if(!event.target.closest('.portfolio-btn')) location.href='<?php the_permalink(); ?>';">
                            <div class="portfolio-img-wrapper">
                                <?php if (!empty($portfolio_img)) : ?>
                                    <img src="<?php echo esc_url($portfolio_img); ?>" class="portfolio-featured-img" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <div class="placeholder-fallback" style="background:#eaeaea; width:100%; height:200px; display:block;"></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="project-card-details">
                                <h3 class="project-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="project-btn-group">
                                    <a href="<?php echo esc_url($github_repository_link); ?>" target="_blank" class="portfolio-btn btn-secondary">See Code</a>
                                    <a href="<?php echo esc_url($live_site_link); ?>" target="_blank" class="portfolio-btn btn-primary">Live Site</a>
                                </div>
                            </div>
                        </div>
                <?php 
                endwhile; wp_reset_postdata(); 
                else : 
                    echo '<p class="text-center" style="grid-column:1/-1; padding:40px; color:var(--text-color);">No project case study entries published yet.</p>';
                endif; 
                ?>

            </div>
        </div>
    </section>
</main>

<?php 

get_footer(); 
?>