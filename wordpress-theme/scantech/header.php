<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Check if Elementor header is set
if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('header')) :
?>
<!-- Default Header -->
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-xl">STG</span>
                        </div>
                        <span class="text-xl font-bold text-gray-900 hidden xl:block">
                            <?php bloginfo('name'); ?>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-12">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex items-center gap-12',
                    'fallback_cb'    => false,
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                ));
                ?>
            </nav>
            
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hidden lg:block">
                <button class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-base px-6 py-2.5 rounded-xl transition-all whitespace-nowrap shadow-md hover:shadow-lg">
                    <?php _e('Contact Us', 'scantech'); ?>
                </button>
            </a>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-toggle" class="lg:hidden text-gray-900">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden hidden py-4 border-t border-gray-200">
            <nav>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col space-y-4',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>
        </div>
    </div>
</header>

<!-- Spacer for fixed header -->
<div class="h-20"></div>
<?php endif; ?>
