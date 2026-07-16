<?php
/**
 * Front Page Template - Gutenberg First Approach
 */

get_header();
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        
        <article <?php post_class(); ?>>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>

    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>