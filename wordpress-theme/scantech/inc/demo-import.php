<?php
/**
 * One Click Demo Import Configuration
 * For use with One Click Demo Import plugin
 */

function scantech_import_files() {
    return array(
        array(
            'import_file_name'           => 'Scan Tech Group Complete Demo',
            'categories'                 => array('Business', 'Corporate'),
            'import_file_url'            => get_template_directory_uri() . '/demo-content/sample-data.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/screenshot.png',
            'import_notice'              => __('After import, go to Pages and edit each page with Elementor to see the full design.', 'scantech'),
            'preview_url'                => 'https://demo.scantechgroup.com',
        ),
    );
}
add_filter('pt-ocdi/import_files', 'scantech_import_files');

function scantech_after_import_setup() {
    // Assign menus to their locations
    $main_menu = get_term_by('name', 'Primary Menu', 'nav_menu');
    $footer_menu = get_term_by('name', 'Footer Menu', 'nav_menu');
    
    set_theme_mod('nav_menu_locations', array(
        'primary' => $main_menu->term_id,
        'footer' => $footer_menu->term_id,
    ));

    // Assign front page and posts page
    $front_page_id = get_page_by_title('Home');
    $blog_page_id = get_page_by_title('Blog');

    update_option('show_on_front', 'page');
    update_option('page_on_front', $front_page_id->ID);
    update_option('page_for_posts', $blog_page_id->ID);
    
    // Set permalink structure
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure('/%postname%/');
    flush_rewrite_rules();
}
add_action('pt-ocdi/after_import', 'scantech_after_import_setup');

function scantech_ocdi_intro_text($default_text) {
    $default_text .= '<div class="ocdi__intro-text">';
    $default_text .= '<h3>' . esc_html__('Quick Start Guide', 'scantech') . '</h3>';
    $default_text .= '<p>' . esc_html__('Click the Import Demo Data button below to install all demo content, including pages, services, and settings.', 'scantech') . '</p>';
    $default_text .= '<ul>';
    $default_text .= '<li>' . esc_html__('All pages will be created with Elementor designs', 'scantech') . '</li>';
    $default_text .= '<li>' . esc_html__('6 sample services will be added', 'scantech') . '</li>';
    $default_text .= '<li>' . esc_html__('Menus will be configured automatically', 'scantech') . '</li>';
    $default_text .= '<li>' . esc_html__('Theme settings will be applied', 'scantech') . '</li>';
    $default_text .= '</ul>';
    $default_text .= '<p><strong>' . esc_html__('Note:', 'scantech') . '</strong> ' . esc_html__('The import process may take a few minutes. Please do not close this window.', 'scantech') . '</p>';
    $default_text .= '</div>';

    return $default_text;
}
add_filter('pt-ocdi/plugin_intro_text', 'scantech_ocdi_intro_text');
