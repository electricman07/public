<?php echo "<!-- INDEX.PHP START -->"; ?>
<?php
/**
 * Fallback main engine wrapper file
 */
get_header();
?>
<main>
    <div class="container" style="padding: 160px 0 80px 0;">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h2><?php the_title(); ?></h2>
            <?php the_content(); ?>
        <?php endwhile; endif; ?>
    </div>
</main>
<?php get_footer(); ?>
<?php echo "<!-- INDEX.PHP END -->"; ?>