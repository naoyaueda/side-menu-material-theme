<?php
/*
Template Name: Custom Front Page Template
Template Post Type: page
*/

get_header('custom-template'); ?>

<div class="content-container custom-template-container">




    <main id="primary" class="site-main custom-template-main">
        <?php while (have_posts()) : the_post(); ?>
            <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                <div class="front-page-grid">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="page-thumbnail grid-item-main">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Custom query to fetch 4 latest posts from "news" category only
                    $news_feed_query = new WP_Query(array(
                        'posts_per_page' => 4,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'ignore_sticky_posts' => true,
                        'category_name'  => 'news',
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

                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                </header>
                
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>

            <?php 
            if ( ! is_page_template( 'template-contact.php' ) ) : ?>
                <div class="contact-form-after-page">
                    <?php 
                    $contact_form_id = get_theme_mod('contact_form_id', '3351455');
                    echo do_shortcode( "[contact-form-7 id=\"{$contact_form_id}\" title=\"Inquiry_en\"]" ); 
                    ?>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
    </main><!-- #primary -->


</div><!-- .content-container -->

<?php get_footer('custom-template'); ?>