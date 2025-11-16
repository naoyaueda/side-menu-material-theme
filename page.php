<?php get_header(); ?>

<div class="content-container">
    <?php while (have_posts()) : the_post(); ?>
        <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
            
            <?php
            if (is_front_page()) :
            ?>
                <div class="front-page-grid">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="page-thumbnail grid-item-main">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Custom query to fetch 4 latest posts (excluding "news" category)
                    $news_feed_query = new WP_Query(array(
                        'posts_per_page' => 4,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'ignore_sticky_posts' => true,
                        'category__not_in' => array(get_category_by_slug('news')->term_id),
                    ));

                    if ($news_feed_query->have_posts()) :
                        while ($news_feed_query->have_posts()) :
                            $news_feed_query->the_post();
                            ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card grid-item'); ?>>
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
                                            <?php // goseelearning_material_posted_by(); ?>
                                        </div>
                                    </header>
                                    
                                    <div class="read-more-container">
                                        <a href="<?php the_permalink(); ?>" class="read-more-btn"><?php esc_html_e('Read More', 'goseelearning_material'); ?></a>
                                    </div>
                                </div>
                            </article>
                        <?php
                        endwhile;
                        wp_reset_postdata(); // Reset post data to the original query
                    endif;
                    ?>
                </div>
            <?php
            endif;
            ?>

            <header class="entry-header">
                <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
            </header>

            
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>

        <?php 
        // To display a contact form on this page, you can use a shortcode from a contact form plugin.

        if ( ! is_page_template( 'template-contact.php' ) ) : ?>
            <div class="contact-form-after-page">
                <?php 
                $contact_form_id = get_theme_mod('contact_form_id', '338785c');
                echo do_shortcode( "[contact-form-7 id=\"{$contact_form_id}\" title=\"pageform_flex\"]" ); 
                ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>