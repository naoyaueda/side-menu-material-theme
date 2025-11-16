        </main><!-- .site-main -->

        <footer class="site-footer">
            <?php if (has_nav_menu('footer')) : ?>
                <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Menu', 'goseelearning-material'); ?>">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'depth'          => 1,
                        )
                    );
                    ?>
                </nav>
            <?php endif; ?>

            <div class="site-info">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.
            </div><!-- .site-info -->
        </footer><!-- .site-footer -->

    </div><!-- .site-content -->
</div><!-- #page -->



<?php wp_footer(); ?>
</body>
</html>
