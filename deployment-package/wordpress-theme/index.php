<?php
/**
 * The main template file
 */

get_header();
?>

<main id="main" class="site-main container mx-auto px-4 py-12">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('mb-12'); ?>>
                <header class="entry-header mb-6">
                    <h1 class="text-4xl font-bold text-emerald-800">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h1>
                    <div class="text-gray-600 text-sm mt-2">
                        <?php echo get_the_date(); ?> | <?php the_category(', '); ?>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="mb-6">
                        <?php the_post_thumbnail('large', array('class' => 'rounded-xl w-full')); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content prose max-w-none">
                    <?php the_excerpt(); ?>
                </div>
                
                <a href="<?php the_permalink(); ?>" class="inline-block mt-4 text-emerald-600 hover:text-emerald-700 font-semibold">
                    <?php _e('Read More', 'scantech'); ?> &rarr;
                </a>
            </article>
            <?php
        endwhile;
        
        the_posts_navigation();
    else :
        ?>
        <p><?php _e('No content found', 'scantech'); ?></p>
        <?php
    endif;
    ?>
</main>

<?php get_footer(); ?>
