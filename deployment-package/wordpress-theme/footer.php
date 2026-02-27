<?php
// Check if Elementor footer is set
if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) :
?>
<!-- Default Footer -->
<footer class="bg-gradient-to-br from-emerald-50 via-green-50 to-gray-50 border-t-2 border-emerald-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- About Column -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-xl">STG</span>
                        </div>
                        <span class="text-2xl font-bold text-gray-900"><?php bloginfo('name'); ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed max-w-md">
                    <?php echo get_bloginfo('description'); ?>
                </p>
                <div class="flex items-center space-x-4">
                    <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                        <span class="font-bold text-emerald-600">40+</span>
                        <span class="text-xs text-gray-500 ml-1"><?php _e('Years', 'scantech'); ?></span>
                    </div>
                    <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                        <span class="font-bold text-emerald-600">8</span>
                        <span class="text-xs text-gray-500 ml-1"><?php _e('Countries', 'scantech'); ?></span>
                    </div>
                    <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                        <span class="font-bold text-emerald-600">20+</span>
                        <span class="text-xs text-gray-500 ml-1"><?php _e('Companies', 'scantech'); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="font-bold text-lg mb-6 text-emerald-700"><?php _e('Quick Links', 'scantech'); ?></h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'space-y-3',
                    'fallback_cb'    => false,
                ));
                ?>
            </div>
            
            <!-- Widget Area -->
            <div>
                <?php if (is_active_sidebar('footer-3')) : ?>
                    <?php dynamic_sidebar('footer-3'); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Contact Info -->
        <div class="mt-12 pt-8 border-t-2 border-emerald-100">
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-1 text-emerald-800"><?php _e('Location', 'scantech'); ?></h5>
                        <p class="text-gray-600 text-sm"><?php echo esc_html(get_theme_mod('scantech_address', 'Business Bay, Dubai, UAE')); ?></p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-1 text-emerald-800"><?php _e('Phone', 'scantech'); ?></h5>
                        <p class="text-gray-600 text-sm"><?php echo esc_html(get_theme_mod('scantech_phone', '+971 4 XXX XXXX')); ?></p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-1 text-emerald-800"><?php _e('Email', 'scantech'); ?></h5>
                        <p class="text-gray-600 text-sm"><?php echo esc_html(get_theme_mod('scantech_email', 'info@scantechgroup.com')); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="text-center pt-8 border-t-2 border-emerald-100">
            <p class="text-gray-500 text-sm">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'scantech'); ?>
            </p>
        </div>
    </div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
