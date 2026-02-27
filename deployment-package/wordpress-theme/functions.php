<?php
/**
 * Scan Tech Group Theme Functions
 */

// Include demo import configuration
require_once get_template_directory() . '/inc/demo-import.php';

// Theme Setup
function scantech_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('elementor');
    
    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'scantech'),
        'footer' => __('Footer Menu', 'scantech'),
    ));
}
add_action('after_setup_theme', 'scantech_setup');

// Enqueue Scripts and Styles
function scantech_scripts() {
    // Tailwind CSS
    wp_enqueue_style('tailwind', 'https://cdn.tailwindcss.com', array(), null);
    
    // Theme stylesheet
    wp_enqueue_style('scantech-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Custom JS
    wp_enqueue_script('scantech-script', get_template_directory_uri() . '/js/custom.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'scantech_scripts');

// Register Widget Areas
function scantech_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area 1', 'scantech'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets for footer column 1', 'scantech'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area 2', 'scantech'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets for footer column 2', 'scantech'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area 3', 'scantech'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets for footer column 3', 'scantech'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'scantech_widgets_init');

// Register Custom Post Type: Services
function scantech_register_services() {
    $labels = array(
        'name'               => __('Services', 'scantech'),
        'singular_name'      => __('Service', 'scantech'),
        'menu_name'          => __('Services', 'scantech'),
        'add_new'            => __('Add New Service', 'scantech'),
        'add_new_item'       => __('Add New Service', 'scantech'),
        'edit_item'          => __('Edit Service', 'scantech'),
        'new_item'           => __('New Service', 'scantech'),
        'view_item'          => __('View Service', 'scantech'),
        'search_items'       => __('Search Services', 'scantech'),
        'not_found'          => __('No services found', 'scantech'),
        'not_found_in_trash' => __('No services found in Trash', 'scantech'),
    );
    
    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'services'),
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest'        => true, // Elementor support
    );
    
    register_post_type('service', $args);
}
add_action('init', 'scantech_register_services');

// Add Elementor Support for Custom Post Types
function scantech_add_elementor_support() {
    // Add CPT Support for Elementor
    add_post_type_support('service', 'elementor');
}
add_action('init', 'scantech_add_elementor_support');

// Customizer Settings
function scantech_customize_register($wp_customize) {
    // Company Information Section
    $wp_customize->add_section('scantech_company_info', array(
        'title'    => __('Company Information', 'scantech'),
        'priority' => 30,
    ));
    
    // Phone
    $wp_customize->add_setting('scantech_phone', array(
        'default'           => '+971 4 XXX XXXX',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('scantech_phone', array(
        'label'    => __('Phone Number', 'scantech'),
        'section'  => 'scantech_company_info',
        'type'     => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('scantech_email', array(
        'default'           => 'info@scantechgroup.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('scantech_email', array(
        'label'    => __('Email Address', 'scantech'),
        'section'  => 'scantech_company_info',
        'type'     => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('scantech_address', array(
        'default'           => 'Business Bay, Dubai, UAE',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('scantech_address', array(
        'label'    => __('Address', 'scantech'),
        'section'  => 'scantech_company_info',
        'type'     => 'textarea',
    ));
    
    // Working Hours
    $wp_customize->add_setting('scantech_hours', array(
        'default'           => 'Sunday - Thursday: 9:00 AM - 6:00 PM',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('scantech_hours', array(
        'label'    => __('Working Hours', 'scantech'),
        'section'  => 'scantech_company_info',
        'type'     => 'text',
    ));
    
    // Social Media Links
    $wp_customize->add_section('scantech_social', array(
        'title'    => __('Social Media', 'scantech'),
        'priority' => 31,
    ));
    
    $social_sites = array('facebook', 'twitter', 'linkedin', 'instagram');
    foreach ($social_sites as $site) {
        $wp_customize->add_setting('scantech_' . $site, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control('scantech_' . $site, array(
            'label'    => ucfirst($site) . ' URL',
            'section'  => 'scantech_social',
            'type'     => 'url',
        ));
    }
    
    // Color Settings
    $wp_customize->add_section('scantech_colors', array(
        'title'    => __('Theme Colors', 'scantech'),
        'priority' => 32,
    ));
    
    $wp_customize->add_setting('scantech_primary_color', array(
        'default'           => '#059669',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'scantech_primary_color', array(
        'label'    => __('Primary Color', 'scantech'),
        'section'  => 'scantech_colors',
    )));
}
add_action('customize_register', 'scantech_customize_register');

// Custom CSS for Color Settings
function scantech_custom_colors() {
    $primary_color = get_theme_mod('scantech_primary_color', '#059669');
    ?>
    <style type="text/css">
        :root {
            --primary-color: <?php echo esc_attr($primary_color); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'scantech_custom_colors');

// Elementor Custom Widgets Location
function scantech_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_location('header');
    $elementor_theme_manager->register_location('footer');
    $elementor_theme_manager->register_location('single');
    $elementor_theme_manager->register_location('archive');
}
add_action('elementor/theme/register_locations', 'scantech_register_elementor_locations');

// Add Custom Meta Fields for Services
function scantech_add_service_meta_boxes() {
    add_meta_box(
        'service_details',
        __('Service Details', 'scantech'),
        'scantech_service_details_callback',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'scantech_add_service_meta_boxes');

function scantech_service_details_callback($post) {
    wp_nonce_field('scantech_save_service_details', 'scantech_service_nonce');
    
    $icon = get_post_meta($post->ID, '_service_icon', true);
    $stat1_label = get_post_meta($post->ID, '_service_stat1_label', true);
    $stat1_value = get_post_meta($post->ID, '_service_stat1_value', true);
    $stat2_label = get_post_meta($post->ID, '_service_stat2_label', true);
    $stat2_value = get_post_meta($post->ID, '_service_stat2_value', true);
    $stat3_label = get_post_meta($post->ID, '_service_stat3_label', true);
    $stat3_value = get_post_meta($post->ID, '_service_stat3_value', true);
    ?>
    <p>
        <label for="service_icon"><?php _e('Icon Class (Font Awesome)', 'scantech'); ?></label><br>
        <input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr($icon); ?>" class="widefat">
        <small><?php _e('Example: fas fa-truck', 'scantech'); ?></small>
    </p>
    
    <h4><?php _e('Service Statistics', 'scantech'); ?></h4>
    <p>
        <label for="service_stat1_label"><?php _e('Stat 1 Label', 'scantech'); ?></label><br>
        <input type="text" id="service_stat1_label" name="service_stat1_label" value="<?php echo esc_attr($stat1_label); ?>" class="widefat">
    </p>
    <p>
        <label for="service_stat1_value"><?php _e('Stat 1 Value', 'scantech'); ?></label><br>
        <input type="text" id="service_stat1_value" name="service_stat1_value" value="<?php echo esc_attr($stat1_value); ?>" class="widefat">
    </p>
    
    <p>
        <label for="service_stat2_label"><?php _e('Stat 2 Label', 'scantech'); ?></label><br>
        <input type="text" id="service_stat2_label" name="service_stat2_label" value="<?php echo esc_attr($stat2_label); ?>" class="widefat">
    </p>
    <p>
        <label for="service_stat2_value"><?php _e('Stat 2 Value', 'scantech'); ?></label><br>
        <input type="text" id="service_stat2_value" name="service_stat2_value" value="<?php echo esc_attr($stat2_value); ?>" class="widefat">
    </p>
    
    <p>
        <label for="service_stat3_label"><?php _e('Stat 3 Label', 'scantech'); ?></label><br>
        <input type="text" id="service_stat3_label" name="service_stat3_label" value="<?php echo esc_attr($stat3_label); ?>" class="widefat">
    </p>
    <p>
        <label for="service_stat3_value"><?php _e('Stat 3 Value', 'scantech'); ?></label><br>
        <input type="text" id="service_stat3_value" name="service_stat3_value" value="<?php echo esc_attr($stat3_value); ?>" class="widefat">
    </p>
    <?php
}

function scantech_save_service_details($post_id) {
    if (!isset($_POST['scantech_service_nonce']) || !wp_verify_nonce($_POST['scantech_service_nonce'], 'scantech_save_service_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array('service_icon', 'service_stat1_label', 'service_stat1_value', 
                    'service_stat2_label', 'service_stat2_value', 
                    'service_stat3_label', 'service_stat3_value');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_service', 'scantech_save_service_details');

// Load Text Domain for translations
function scantech_load_textdomain() {
    load_theme_textdomain('scantech', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'scantech_load_textdomain');
