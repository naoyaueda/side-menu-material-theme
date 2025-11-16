<?php
/**
 * Theme Setup
 */

if (!function_exists('goseelearning_material_setup')) {
    function goseelearning_material_setup() {
        // Core WordPress features
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('responsive-embeds');
        add_theme_support('align-wide');

        // Custom logo support
        add_theme_support('custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ));

        // Navigation menus
        register_nav_menus(array(
            'primary' => esc_html__('Primary Menu', 'goseelearning-material'),
            'footer'  => esc_html__('Footer Menu', 'goseelearning-material'),
        ));
    }
}
add_action('after_setup_theme', 'goseelearning_material_setup');