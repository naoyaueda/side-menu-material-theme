<?php get_header(); ?>

<div class="content-container">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            <header class="entry-header">
                <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                
                <div class="entry-meta">
                    <span class="posted-on"><?php echo get_the_date(); ?></span>
                    <span class="author">by <?php the_author(); ?></span>
                    <?php if (has_category()) : ?>
                        <span class="categories"><?php the_category(', '); ?></span>
                    <?php endif; ?>
                </div>
            </header>
            
            <?php goseelearning_material_breadcrumb(); ?>

            <?php if (has_post_thumbnail()) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>
            
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
            
            <?php if (has_tag()) : ?>
                <footer class="entry-footer">
                    <div class="tags">
                        <?php the_tags('<span class="tags-label">Tags:</span> ', ', '); ?>
                    </div>
                </footer>
            <?php endif; ?>
        </article>

        <?php get_template_part( 'template-parts/content', 'author' ); ?>

        <div class="contact-form-after-post">
            <?php 
            $contact_form_id = get_theme_mod('contact_form_id', '338785c');
            echo do_shortcode( "[contact-form-7 id=\"{$contact_form_id}\" title=\"pageform_flex\"]" ); 
            ?>
        </div>
        
        <?php
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        ?>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
