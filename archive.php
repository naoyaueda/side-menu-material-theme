<?php
// Check if this is the "news" category
if (is_category('news')) {
    get_header('custom-template');
} else {
    get_header();
}
?>

<div class="content-container<?php if (is_category('news')) echo ' custom-template-container'; ?>">
    <?php goseelearning_material_breadcrumb(); ?>
    <header class="page-header">
        <?php
        if (is_category()) {
            // Category title with quotation marks
            $category_name = single_cat_title('', false);
            echo '<h1 class="page-title">"' . esc_html($category_name) . '"</h1>';
        } else {
            the_archive_title('<h1 class="page-title">', '</h1>');
        }
        the_archive_description('<div class="archive-description">', '</div>');
        ?>
    </header>
    
    <?php if (have_posts()) : ?>
        <div class="posts-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <header class="entry-header">
                            <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                            
                            <div class="entry-meta">
                                <span class="posted-on"><?php echo get_the_date(); ?></span>
                            </div>
                        </header>
                        
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <div class="read-more-container">
                            <a href="<?php the_permalink(); ?>" class="read-more-btn"><?php esc_html_e( 'Read More', 'goseelearning-material' ); ?></a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        
        <div class="pagination">
            <?php
            the_posts_pagination(array(
                'prev_text' => esc_html__('← Previous', 'goseelearning-material'),
                'next_text' => esc_html__('Next →', 'goseelearning-material'),
            ));
            ?>
        </div>
    <?php else : ?>
        <p><?php esc_html_e('No posts found.', 'goseelearning-material'); ?></p>
    <?php endif; ?>
</div>

<?php
if (is_category('news')) {
    get_footer('custom-template');
} else {
    get_footer();
}
?>
