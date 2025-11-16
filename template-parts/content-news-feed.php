<?php
/**
 * Template part for displaying a news feed on the front page.
 *
 * @package goseelearning-material
 */

// Custom query to fetch 4 latest posts
$news_feed_query = new WP_Query(array(
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'ignore_sticky_posts' => true,
));

if ($news_feed_query->have_posts()) :
    ?>
    <section class="news-feed-section mt-4">
        <div class="news-feed-header mb-3">
            <h2 class="news-feed-title"><?php esc_html_e( 'Hot & New!', 'goseelearning-material' ); ?></h2>
        </div>
        <div class="posts-grid">
            <?php
            while ($news_feed_query->have_posts()) :
                $news_feed_query->the_post();
                ?>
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
                            <?php the_title('<h3 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h3>'); ?>
                            
                            <div class="entry-meta">
                                <span class="posted-on"><?php echo get_the_date(); ?></span>
                                <?php goseelearning_material_posted_by(); ?>
                            </div>
                        </header>
                        
                        
                        <div class="read-more-container">
                            <a href="<?php the_permalink(); ?>" class="read-more-btn"><?php esc_html_e( 'Read More', 'goseelearning-material' ); ?></a>
                        </div>
                    </div>
                </article>
            <?php
            endwhile;
            wp_reset_postdata(); // Reset post data to the original query
            ?>
        </div>
    </section>
    <?php
endif;
?>