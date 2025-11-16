<?php
/**
 * Theme Customizer
 */

function side_menu_material_customize_register($wp_customize) {
    // Colors Section
    $wp_customize->add_section('side_menu_material_colors', array(
        'title'    => __('Theme Colors', 'side_menu_material'),
        'priority' => 30,
    ));

    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#17c3b2',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'    => __('Primary Color', 'side_menu_material'),
        'section'  => 'side_menu_material_colors',
        'settings' => 'primary_color',
    )));

    // Secondary Color
    $wp_customize->add_setting('secondary_color', array(
        'default'           => '#ffcb77',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label'    => __('Secondary Color', 'side_menu_material'),
        'section'  => 'side_menu_material_colors',
        'settings' => 'secondary_color',
    )));
}
add_action('customize_register', 'side_menu_material_customize_register');

// Output custom CSS
function side_menu_material_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#17c3b2');
    $secondary_color = get_theme_mod('secondary_color', '#ffcb77');
    ?>
    <style type="text/css">
        :root {
            --primary-color: <?php echo esc_attr($primary_color); ?>;
            --secondary-color: <?php echo esc_attr($secondary_color); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'goseelearning_material_customizer_css');