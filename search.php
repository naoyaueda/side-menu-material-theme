<?php get_header(); ?>

<div class="content-container">
    <header class="page-header">
        <h1 class="page-title">
                        <?php printf(esc_html__('Search Results for: %s', 'goseelearning_material'), '<span>' . get_search_query() . '</span>'); ?>
                    </h1>
                </header>
                
                <?php if (have_posts()) : ?>
                    <div class="posts-grid">
                        <?php while (have_posts()) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="post-thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="post-content">
                                    <header class="entry-header">
                                        <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '"> ', '</a></h2>'); ?>
                                        
                                        <div class="entry-meta">
                                            <span class="posted-on"><?php echo get_the_date(); ?></span>
                                        </div>
                                    </header>
                                    
                                    <div class="entry-summary">
                                        <?php the_excerpt(); ?>
                                    </div>
                                    
                                    <a href="<?php the_permalink(); ?>" class="read-more-btn"><?php esc_html_e( 'Read More', 'goseelearning-material' ); ?></a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="pagination">
                        <?php
                        the_posts_pagination(array(
                            'prev_text' => esc_html__('← Previous', 'goseelearning_material'),
                            'next_text' => esc_html__('Next →', 'goseelearning_material'),
                        ));
                        ?>
                    </div>
                <?php else : ?>
                    <div class="no-results">
                        <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'goseelearning_material'); ?></p>
                        <?php get_search_form(); ?>
                    </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
