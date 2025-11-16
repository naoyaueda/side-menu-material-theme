<?php
/**
 * Search Form Template
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="search-input-container">
        <label>
            <span class="screen-reader-text"><?php echo _x('Search for:', 'label', 'goseelearning-material'); ?></span>
            <input type="search" class="search-field" placeholder="<?php echo esc_attr_x('Search …', 'placeholder', 'goseelearning-material'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
        </label>
        <button type="submit" class="search-submit">
            <span class="material-icons">search</span>
            <span class="screen-reader-text"><?php echo _x('Search', 'submit button', 'goseelearning-material'); ?></span>
        </button>
    </div>
    <div class="search-categories">
        <h4>Filter by Category:</h4>
        <?php
        $categories = array("school-course", "discount", "life", "prepare", "feedback");
        foreach ($categories as $category_slug) {
            $category = get_category_by_slug($category_slug);
            if ($category) {
                ?>
                <label class="category-checkbox">
                    <input type="checkbox" name="search_categories[]" value="<?php echo esc_attr($category->slug); ?>">
                    <?php echo esc_html($category->name); ?>
                </label>
                <?php
            }
        }
        ?>
    </div>
</form>