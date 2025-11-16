<?php
/**
 * The template part for displaying an author biography
 *
 * @package goseelearning-material
 */
?>

<div class="author-box">
    <div class="author-avatar">
        <?php echo get_avatar( get_the_author_meta( 'ID' ), 100 ); ?>
    </div>
    <div class="author-info">
        <h3 class="author-title"><?php printf( esc_html__( 'Author: %s', 'goseelearning-material' ), get_the_author() ); ?></h3>
        <div class="author-description">
            <?php the_author_meta( 'description' ); ?>
        </div>
    </div>
</div>
