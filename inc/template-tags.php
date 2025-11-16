<?php
/**
 * Template Tags
 */



if (!function_exists('goseelearning_material_posted_by')) {
    function goseelearning_material_posted_by() {
        $byline = sprintf(
            esc_html_x('by %s', 'post author', 'goseelearning-material'),
            '<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>'
        );

        echo '<span class="byline"> ' . $byline . '</span>';
    }
}
