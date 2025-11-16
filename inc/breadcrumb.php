<?php
/**
 * Breadcrumb Function
 */

function goseelearning_material_breadcrumb() {
    // Settings
    $separator  = '/';
    $home_title = esc_html__('Home', 'goseelearning_material');

    // Get the query & post information
    global $post, $wp_query;

    // Do not display on the homepage
    if (!is_front_page()) {

        // Build the breadcrums
        echo '<nav class="breadcrumb"><ol>';

        // Home page
        echo '<li class="breadcrumb-item"><a href="' . get_home_url() . '">' . $home_title . '</a></li>';

        if (is_category() || is_single()) {
            // Category page
            $category = get_the_category();
            if (!empty($category)) {
                echo '<li class="breadcrumb-item"><a href="' . get_category_link($category[0]->term_id) . '">' . $category[0]->cat_name . '</a></li>';
            }

            // Single page
            if (is_single()) {
                echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
            }

        } elseif (is_page()) {
            // Standard page
            if ($post->post_parent) {
                $anc = get_post_ancestors($post->ID);
                $anc = array_reverse($anc);
                foreach ($anc as $ancestor) {
                    echo '<li class="breadcrumb-item"><a href="' . get_permalink($ancestor) . '">' . get_the_title($ancestor) . '</a></li>';
                }
            }
            echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';

        } elseif (is_search()) {
            // Search results
            echo '<li class="breadcrumb-item active">' . esc_html__('Search results for:', 'goseelearning_material') . ' ' . get_search_query() . '</li>';

        } elseif (is_404()) {
            // 404 page
            echo '<li class="breadcrumb-item active">' . esc_html__('404 - Page Not Found', 'goseelearning_material') . '</li>';
        } else {
            // All other pages
            echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
        }

        echo '</ol></nav>';
    }
}
