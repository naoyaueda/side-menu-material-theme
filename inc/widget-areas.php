<?php
/**
 * Widget Areas
 */

function goseelearning_material_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Main Sidebar', 'goseelearning-material'),
        'id'            => 'sidebar-main',
        'description'   => esc_html__('Add widgets here to appear in the main sidebar.', 'goseelearning-material'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widgets', 'goseelearning-material'),
        'id'            => 'footer-widgets',
        'description'   => esc_html__('Add widgets here to appear in the footer.', 'goseelearning-material'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'goseelearning_material_widgets_init');
