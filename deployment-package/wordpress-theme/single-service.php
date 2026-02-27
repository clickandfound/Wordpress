<?php
/**
 * Single Service Template
 */

get_header();
?>

<main id="main" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
        
        // Check if Elementor template exists
        if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')) {
            // Elementor template loaded
        } else {
            // Default template
            ?>
            <!-- Hero Section -->
            <section class="relative h-96 bg-gradient-to-br from-emerald-50 to-green-50">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="absolute inset-0">
                        <?php the_post_thumbnail('full', array('class' => 'w-full h-full object-cover opacity-15')); ?>
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50 via-white/95 to-green-50/90"></div>
                    </div>
                <?php endif; ?>
                
                <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                    <div class="max-w-4xl">
                        <a href="<?php echo get_post_type_archive_link('service'); ?>" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 mb-4">
                            &larr; <?php _e('Back to Services', 'scantech'); ?>
                        </a>
                        <h1 class="text-5xl md:text-7xl font-bold bg-gradient-to-r from-emerald-700 to-emerald-600 bg-clip-text text-transparent mb-4">
                            <?php the_title(); ?>
                        </h1>
                        <div class="text-xl text-gray-700">
                            <?php the_excerpt(); ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Content Section -->
            <section class="py-20 bg-white">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-4xl mx-auto">
                        <div class="prose max-w-none mb-12">
                            <?php the_content(); ?>
                        </div>

                        <!-- Stats -->
                        <?php
                        $stat1_label = get_post_meta(get_the_ID(), '_service_stat1_label', true);
                        $stat1_value = get_post_meta(get_the_ID(), '_service_stat1_value', true);
                        $stat2_label = get_post_meta(get_the_ID(), '_service_stat2_label', true);
                        $stat2_value = get_post_meta(get_the_ID(), '_service_stat2_value', true);
                        $stat3_label = get_post_meta(get_the_ID(), '_service_stat3_label', true);
                        $stat3_value = get_post_meta(get_the_ID(), '_service_stat3_value', true);
                        
                        if ($stat1_value || $stat2_value || $stat3_value) :
                        ?>
                        <div class="grid md:grid-cols-3 gap-6 mb-16">
                            <?php if ($stat1_value) : ?>
                                <div class="bg-gradient-to-br from-emerald-50 to-green-50 border-2 border-emerald-100 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo esc_html($stat1_value); ?></div>
                                    <div class="text-gray-600"><?php echo esc_html($stat1_label); ?></div>
                                </div>
                            <?php endif; ?>
                            <?php if ($stat2_value) : ?>
                                <div class="bg-gradient-to-br from-emerald-50 to-green-50 border-2 border-emerald-100 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo esc_html($stat2_value); ?></div>
                                    <div class="text-gray-600"><?php echo esc_html($stat2_label); ?></div>
                                </div>
                            <?php endif; ?>
                            <?php if ($stat3_value) : ?>
                                <div class="bg-gradient-to-br from-emerald-50 to-green-50 border-2 border-emerald-100 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo esc_html($stat3_value); ?></div>
                                    <div class="text-gray-600"><?php echo esc_html($stat3_label); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-20 bg-gradient-to-br from-emerald-600 via-green-600 to-emerald-700">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-4xl font-bold text-white mb-6">
                        <?php printf(__('Interested in %s?', 'scantech'), get_the_title()); ?>
                    </h2>
                    <p class="text-xl text-emerald-50 mb-8 max-w-2xl mx-auto">
                        <?php _e('Contact us to discuss how we can help your business', 'scantech'); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>">
                        <button class="bg-white hover:bg-emerald-50 text-emerald-600 px-8 py-4 text-lg font-semibold rounded-xl transition-all shadow-lg hover:shadow-2xl">
                            <?php _e('Get In Touch', 'scantech'); ?>
                        </button>
                    </a>
                </div>
            </section>
            <?php
        }
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
