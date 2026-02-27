<?php
/**
 * Template Name: Full Width (Elementor)
 * Description: Full width template for Elementor page builder
 */

get_header();
?>

<main id="main" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
