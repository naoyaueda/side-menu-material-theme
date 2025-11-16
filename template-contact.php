<?php
/**
 * Template Name: Contact Page
 *
 * @package goseelearning-material
 */

get_header(); ?>

<div class="content-container">
    <?php while (have_posts()) : the_post(); ?>
        <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
            <header class="entry-header">
                <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
            </header>
            
            <div class="entry-content">
                <?php the_content(); ?>
                

            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>