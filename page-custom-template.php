<?php
/*
Template Name: Custom Page Template
Template Post Type: page
*/

get_header('custom-template'); ?>

<div class="content-container custom-template-container">




    <main id="primary" class="site-main custom-template-main">
        <?php while (have_posts()) : the_post(); ?>
            <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="page-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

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