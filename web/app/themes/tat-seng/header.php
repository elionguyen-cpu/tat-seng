<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if (!tat_seng_is_elementor_editing_builder_post()) : ?>
    <?php if (!tat_seng_render_theme_header()) : ?>
        <header class="site-header" role="banner">
            <div class="site-header__inner">
                <div class="site-branding">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php echo esc_html(get_bloginfo('name')); ?></a>
                    <?php endif; ?>
                </div>
                <nav class="site-navigation" aria-label="<?php echo esc_attr__('Primary Menu', 'tat-seng'); ?>">
                    <?php
                    wp_nav_menu(
                        [
                            'theme_location' => 'primary',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'menu_class'     => 'site-navigation__menu',
                            'depth'          => 2,
                        ],
                    );
    ?>
                </nav>
            </div>
        </header>
    <?php endif; ?>
<?php endif; ?>
<main id="content" class="site-main">
