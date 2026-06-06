<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function tat_seng_register_footer_post_type(): void
{
    register_post_type('theme_footer', tat_seng_builder_post_type_args('Footer', 'Footers'));
}
add_action('init', 'tat_seng_register_footer_post_type');

function tat_seng_add_footer_meta_box(): void
{
    add_meta_box(
        'tat-seng-active-footer',
        esc_html__('Footer Status', 'tat-seng'),
        'tat_seng_render_footer_meta_box',
        'theme_footer',
        'side',
        'high',
    );
}
add_action('add_meta_boxes_theme_footer', 'tat_seng_add_footer_meta_box');

function tat_seng_render_footer_meta_box(\WP_Post $post): void
{
    wp_nonce_field('tat_seng_save_footer_status', 'tat_seng_footer_status_nonce');
    $is_active = get_post_meta($post->ID, 'is_active', true) === '1';
    ?>
    <p>
        <label>
            <input type="checkbox" name="tat_seng_footer_is_active" value="1" <?php checked($is_active); ?>>
            <?php echo esc_html__('Set as active Footer', 'tat-seng'); ?>
        </label>
    </p>
    <?php
}

function tat_seng_save_footer_status(int $post_id): void
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['tat_seng_footer_status_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tat_seng_footer_status_nonce'])), 'tat_seng_save_footer_status')
    ) {
        return;
    }

    $is_active = isset($_POST['tat_seng_footer_is_active']) ? 1 : 0;
    update_post_meta($post_id, 'is_active', (string) $is_active);

    if ($is_active === 1) {
        $footers = get_posts(
            [
                'post_type'              => 'theme_footer',
                'post_status'            => 'any',
                'posts_per_page'         => -1,
                'fields'                 => 'ids',
                'post__not_in'           => [$post_id],
                'meta_key'               => 'is_active',
                'meta_value'             => '1',
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            ],
        );

        foreach ($footers as $footer_id) {
            update_post_meta((int) $footer_id, 'is_active', '0');
        }
    }
}
add_action('save_post_theme_footer', 'tat_seng_save_footer_status');

function tat_seng_add_footer_admin_columns(array $columns): array
{
    $columns['tat_seng_is_active'] = esc_html__('Active', 'tat-seng');
    return $columns;
}
add_filter('manage_theme_footer_posts_columns', 'tat_seng_add_footer_admin_columns');

function tat_seng_render_footer_admin_columns(string $column, int $post_id): void
{
    if ($column === 'tat_seng_is_active') {
        echo get_post_meta($post_id, 'is_active', true) === '1' ? esc_html__('Yes', 'tat-seng') : esc_html__('No', 'tat-seng');
    }
}
add_action('manage_theme_footer_posts_custom_column', 'tat_seng_render_footer_admin_columns', 10, 2);

function tat_seng_render_theme_footer(): bool
{
    static $rendering = false;

    if ($rendering || tat_seng_is_elementor_editing_builder_post()) {
        return false;
    }

    $rendering = true;
    $footer_id = tat_seng_resolve_footer_id();
    $rendered  = $footer_id > 0 && tat_seng_render_elementor_content($footer_id);
    $rendering = false;

    return $rendered;
}
