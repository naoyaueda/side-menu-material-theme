<?php
/**
 * Enqueue Scripts and Styles
 */

function goseelearning_material_enqueue_assets() {
    // Google Fonts - Roboto (Material Design standard)
    wp_enqueue_style(
        'goseelearning-material-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
        array(),
        null
    );

    // Material Icons
    wp_enqueue_style(
        'material-icons',
        'https://fonts.googleapis.com/icon?family=Material+Icons',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'goseelearning-material-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    // Main CSS
    wp_enqueue_style(
        'goseelearning-material-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('goseelearning-material-style'),
        wp_get_theme()->get('Version')
    );

    // Main JavaScript
    wp_enqueue_script(
        'goseelearning-material-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Localize script for AJAX URL
    wp_localize_script(
        'goseelearning-material-main',
        'goseelearning_material_ajax',
        array('ajaxurl' => admin_url('admin-ajax.php'))
    );

    // Scroll Effects JavaScript
    wp_enqueue_script(
        'goseelearning-material-scroll-effects',
        get_template_directory_uri() . '/assets/js/scroll-effects.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'goseelearning_material_enqueue_assets');