        </main><!-- .site-main -->

        <footer class="site-footer">
            <?php // Custom Footer Menu for Custom Template ?>
            <nav class="footer-navigation" aria-label="<?php esc_attr_e('Custom Footer Menu', 'side_menu_material'); ?>">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'custom_footer_menu',
                        'menu_class'     => 'footer-menu',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    )
                );
                ?>
            </nav>

            <div class="site-info">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.
            </div><!-- .site-info -->
        </footer><!-- .site-footer -->

    </div><!-- .site-content -->
</div><!-- #page -->



<?php wp_footer(); ?>
</body>
</html>
