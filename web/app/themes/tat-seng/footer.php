<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?>
</main>
<?php if (!tat_seng_is_elementor_editing_builder_post()) : ?>
    <?php if (!tat_seng_render_theme_footer()) : ?>
        <footer class="site-footer" role="contentinfo">
            <div class="site-footer__inner">
                <nav class="site-footer__navigation" aria-label="<?php echo esc_attr__('Footer Menu', 'tat-seng'); ?>">
                    <?php
                    wp_nav_menu(
                        [
                            'theme_location' => 'footer',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'menu_class'     => 'site-footer__menu',
                            'depth'          => 1,
                        ],
                    );
        ?>
                </nav>
                <p class="site-footer__credit">&copy; <?php echo esc_html((string) gmdate('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?></p>
            </div>
        </footer>
    <?php endif; ?>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
