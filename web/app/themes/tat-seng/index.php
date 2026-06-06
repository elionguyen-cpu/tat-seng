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
            <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
                <header class="entry__header">
                    <?php the_title('<h1 class="entry__title">', '</h1>'); ?>
                </header>
                <div class="entry__content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <section class="entry">
            <h1 class="entry__title"><?php echo esc_html__('Content not found', 'tat-seng'); ?></h1>
            <div class="entry__content">
                <p><?php echo esc_html__('No content is available for this request.', 'tat-seng'); ?></p>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php
get_footer();
