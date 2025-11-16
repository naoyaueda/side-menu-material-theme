<?php
/**
 * Go and See Learning Material Theme Functions
 * 
 * @package SideMenuMaterial
 * @version 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Include core theme files
require get_template_directory() . '/inc/theme-setup.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/widget-areas.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/breadcrumb.php';
require get_template_directory() . '/inc/toc.php';

/*==================================================================================
 * Theme Configuration & Setup
 *==================================================================================*/

/**
 * Register theme navigation menus
 */
function side_menu_material_register_menus() {
    register_nav_menus(array(
        'custom_sidebar_menu' => esc_html__('Custom Sidebar Menu', 'side_menu_material'),
        'custom_footer_menu'  => esc_html__('Custom Footer Menu', 'side_menu_material'),
    ));
}
add_action('after_setup_theme', 'side_menu_material_register_menus');

/*==================================================================================
 * Contact Form 7 Integration
 *==================================================================================*/

/**
 * Prefill post title in Contact Form 7
 */
function wpcf7_prefill_post_title($tag) {
    if ($tag['name'] === 'post_title') {
        $tag['values'][] = get_the_title();
    }
    return $tag;
}
add_filter('wpcf7_form_tag', 'wpcf7_prefill_post_title', 10, 1);





/*==================================================================================
 * Search Functionality
 *==================================================================================*/

/**
 * Enhanced search functionality with category filtering
 */
function side_menu_material_search_filter($query) {
    if ($query->is_search && !is_admin()) {
        // Set basic search parameters
        $query->set('post_type', array('post', 'page'));
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');

        // Exclude "news" category from search results
        $news_category = get_category_by_slug('news');
        if ($news_category) {
            $query->set('category__not_in', array($news_category->term_id));
        }

        // Handle category filtering
        if (isset($_GET['search_categories']) && is_array($_GET['search_categories'])) {
            $category_slugs = array_map('sanitize_text_field', $_GET['search_categories']);
            $category_ids = array();
            
            foreach ($category_slugs as $slug) {
                $category = get_category_by_slug($slug);
                if ($category) {
                    $category_ids[] = $category->term_id;
                }
            }
            
            if (!empty($category_ids)) {
                $query->set('category__in', $category_ids);
            }
        }
    }
}
add_action('pre_get_posts', 'side_menu_material_search_filter');

/*==================================================================================
 * Template Handling
 *==================================================================================*/

/**
 * Redirect news category posts to custom page template
 */
function side_menu_material_news_category_template($template) {
    if (is_single() && has_category('news')) {
        $new_template = locate_template(array('page-custom-template.php'));
        if ($new_template) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('template_include', 'side_menu_material_news_category_template');

/**
 * Sort search results: pages alphabetically, then posts by date
 */
function side_menu_material_sort_search_results($posts, $query) {
    if ($query->is_search && !is_admin()) {
        $pages = array();
        $posts_array = array();

        foreach ($posts as $post) {
            if ($post->post_type == 'page') {
                $pages[] = $post;
            } else {
                $posts_array[] = $post;
            }
        }

        usort($pages, function($a, $b) {
            return strcmp($a->post_title, $b->post_title);
        });

        return array_merge($pages, $posts_array);
    }
    return $posts;
}
add_filter('the_posts', 'side_menu_material_sort_search_results', 10, 2);

/*==================================================================================
 * Table of Contents Functionality
 *==================================================================================*/

/**
 * Add IDs to headings for TOC functionality
 */
function side_menu_material_add_heading_ids($content) {
    $pattern = '/<h([2-3])([^>]*)>(.*?)<\/h[2-3]>/i';
    $i = 0;
    
    $content = preg_replace_callback($pattern, function($matches) use (&$i) {
        $i++;
        $level = $matches[1];
        $attributes = $matches[2];
        $text = $matches[3];
        
        // Check if heading already has an ID
        if (preg_match('/id="([^"]*)"/', $attributes, $id_matches)) {
            $id = $id_matches[1];
        } else {
            $id = 'toc-' . $i . '-' . sanitize_title(strip_tags($text));
            $attributes .= ' id="' . $id . '"';
        }
        
        return '<h' . $level . $attributes . '>' . $text . '</h' . $level . '>';
    }, $content);
    
    return $content;
}
add_filter('the_content', 'side_menu_material_add_heading_ids', 5);

/**
 * Generate Table of Contents for overlay display
 */
function side_menu_material_get_toc_for_overlay($filtered_content) {
    preg_match_all('/<h([2-3])(.*?)>(.*?)<\/h[2-3]>/i', $filtered_content, $matches, PREG_SET_ORDER);

    if (count($matches) < 2) {
        return '<p>' . esc_html__('No table of contents available.', 'side_menu_material') . '</p>';
    }

    $toc_html = '<div class="toc"><h3>' . esc_html__('Table of Contents', 'side_menu_material') . '</h3><ol>';
    $current_level = 2;
    $stack = array();
    $i = 0;

    foreach ($matches as $match) {
        $i++;
        $heading_level = intval($match[1]);
        $heading_text = strip_tags($match[3]);
        
        $id_attr = '';
        if (preg_match('/id="([^"]*)"/', $match[2], $id_matches)) {
            $id_attr = $id_matches[1];
        }

        $slug = !empty($id_attr) ? $id_attr : 'toc-' . $i . '-' . sanitize_title($heading_text);

        if ($i > 1) {
            $toc_html .= '</li>';
        }

        if ($heading_level > $current_level) {
            $toc_html .= '<ol>';
            array_push($stack, $current_level);
        } elseif ($heading_level < $current_level) {
            while (!empty($stack) && $heading_level <= end($stack)) {
                $toc_html .= '</ol>';
                array_pop($stack);
            }
        }

        $toc_html .= sprintf('<li class="toc-level-%s"><a href="#%s">%s</a>', $heading_level, $slug, $heading_text);
        $current_level = $heading_level;
    }

    $toc_html .= '</li>';
    while (!empty($stack)) {
        $toc_html .= '</ol>';
        array_pop($stack);
    }
    $toc_html .= '</ol></div>';

    return $toc_html;
}

/**
 * AJAX handler for TOC content
 */
function side_menu_material_ajax_get_toc_content() {
    check_ajax_referer('toc_nonce', 'nonce');
    
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    
    if (!$post_id) {
        wp_send_json_error(array('message' => __('Invalid post ID', 'side_menu_material')));
    }
    
    $post = get_post($post_id);
    if (!$post) {
        wp_send_json_error(array('message' => __('Post not found', 'side_menu_material')));
    }
    
    $content = apply_filters('the_content', $post->post_content);
    $toc_html = side_menu_material_get_toc_for_overlay($content);
    
    wp_send_json_success(array('toc_html' => $toc_html));
}
add_action('wp_ajax_get_toc_content', 'side_menu_material_ajax_get_toc_content');
add_action('wp_ajax_nopriv_get_toc_content', 'side_menu_material_ajax_get_toc_content');

/**
 * Localize script with AJAX nonce
 */
function side_menu_material_localize_ajax() {
    wp_localize_script('side-menu-material-main', 'side_menu_material_ajax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('toc_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'side_menu_material_localize_ajax');

/*==================================================================================
 * Theme Customizer Settings
 *==================================================================================*/

/**
 * Theme Customizer settings
 */
function side_menu_material_customizer_settings($wp_customize) {
    // Contact Form ID setting
    $wp_customize->add_section('contact_forms', array(
        'title' => __('Contact Forms', 'side_menu_material'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('contact_form_id', array(
        'default' => '',
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('contact_form_id', array(
        'label' => __('Default Contact Form ID', 'side_menu_material'),
        'section' => 'contact_forms',
        'type' => 'text',
    ));
}
add_action('customize_register', 'side_menu_material_customizer_settings');