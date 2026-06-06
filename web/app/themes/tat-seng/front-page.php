<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="site-content">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('entry entry--front-page'); ?>>
                <div class="entry__content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <section class="entry entry--front-page">
            <h1 class="entry__title"><?php echo esc_html(get_bloginfo('name')); ?></h1>
        </section>
    <?php endif; ?>
</div>
<?php
get_footer();
