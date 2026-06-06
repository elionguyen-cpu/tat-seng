<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function tat_seng_builder_post_types(): array
{
    return ['theme_header', 'theme_footer'];
}

function tat_seng_builder_post_type_args(string $singular, string $plural): array
{
    $singular_lower = strtolower($singular);

    return [
        'labels'              => [
            'name'                  => $plural,
            'singular_name'         => $singular,
            'menu_name'             => $plural,
            'name_admin_bar'        => $singular,
            'add_new'               => 'Add ' . $singular,
            'add_new_item'          => 'Add New ' . $singular,
            'new_item'              => 'New ' . $singular,
            'edit_item'             => 'Edit ' . $singular,
            'view_item'             => 'View ' . $singular,
            'all_items'             => $plural,
            'search_items'          => 'Search ' . $plural,
            'parent_item_colon'     => 'Parent ' . $singular . ':',
            'not_found'             => 'No ' . $singular_lower . 's found.',
            'not_found_in_trash'    => 'No ' . $singular_lower . 's found in Trash.',
            'archives'              => $singular . ' Archives',
            'attributes'            => $singular . ' Attributes',
            'insert_into_item'      => 'Insert into ' . $singular_lower,
            'uploaded_to_this_item' => 'Uploaded to this ' . $singular_lower,
            'filter_items_list'     => 'Filter ' . $singular_lower . 's list',
            'items_list_navigation' => $plural . ' list navigation',
            'items_list'            => $plural . ' list',
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => 'tat-seng-theme-builder',
        'show_in_admin_bar'   => true,
        'exclude_from_search' => true,
        'publicly_queryable'  => true,
        'query_var'           => false,
        'rewrite'             => false,
        'has_archive'         => false,
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
        'show_in_rest'        => true,
    ];
}

function tat_seng_setup_theme(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('menus');
    add_theme_support(
        'html5',
        ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'],
    );

    register_nav_menus(
        [
            'primary' => esc_html__('Primary Menu', 'tat-seng'),
            'footer'  => esc_html__('Footer Menu', 'tat-seng'),
        ],
    );
}
add_action('after_setup_theme', 'tat_seng_setup_theme');

function tat_seng_enqueue_assets(): void
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();
    $css_path  = $theme_dir . '/assets/css/main.css';
    $js_path   = $theme_dir . '/assets/js/main.js';

    if (file_exists($css_path)) {
        wp_enqueue_style('tat-seng-main', $theme_uri . '/assets/css/main.css', [], (string) filemtime($css_path));
    }

    if (file_exists($js_path)) {
        wp_enqueue_script('tat-seng-main', $theme_uri . '/assets/js/main.js', [], (string) filemtime($js_path), true);
    }
}
add_action('wp_enqueue_scripts', 'tat_seng_enqueue_assets');

function tat_seng_register_admin_menus(): void
{
    add_menu_page(
        esc_html__('Theme Builder', 'tat-seng'),
        esc_html__('Theme Builder', 'tat-seng'),
        'edit_posts',
        'tat-seng-theme-builder',
        'tat_seng_render_theme_builder_landing_page',
        'dashicons-layout',
        59,
    );

    add_theme_page(
        esc_html__('TAT SENG Settings', 'tat-seng'),
        esc_html__('TAT SENG Settings', 'tat-seng'),
        'manage_options',
        'tat-seng-settings',
        'tat_seng_render_settings_page',
    );
}
add_action('admin_menu', 'tat_seng_register_admin_menus');

function tat_seng_render_theme_builder_landing_page(): void
{
    if (!current_user_can('edit_posts')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'tat-seng'));
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html__('Theme Builder', 'tat-seng'); ?></h1>
        <p><?php echo esc_html__('Create and manage Elementor-powered structural Headers and Footers.', 'tat-seng'); ?></p>
    </div>
    <?php
}

function tat_seng_register_settings(): void
{
    register_setting(
        'tat_seng_settings',
        'tat_seng_enable_display_overrides',
        [
            'type'              => 'boolean',
            'default'           => 0,
            'sanitize_callback' => 'tat_seng_sanitize_bool_option',
        ],
    );
}
add_action('admin_init', 'tat_seng_register_settings');

function tat_seng_sanitize_bool_option(mixed $value): int
{
    return empty($value) ? 0 : 1;
}

function tat_seng_render_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'tat-seng'));
    }

    $theme       = wp_get_theme();
    $header_id   = tat_seng_get_active_builder_post_id('theme_header');
    $footer_id   = tat_seng_get_active_builder_post_id('theme_footer');
    $status_rows = [
        'Theme'                         => $theme->get('Name'),
        'Active stylesheet'             => get_stylesheet(),
        'WP_DEFAULT_THEME'              => defined('WP_DEFAULT_THEME') ? (string) WP_DEFAULT_THEME : 'Not defined',
        'Elementor'                     => tat_seng_is_elementor_loaded() ? 'Loaded' : 'Not loaded',
        'Elementor builder CPT support' => tat_seng_elementor_cpt_support_status(),
        'Yoast SEO builder exclusion'   => tat_seng_is_yoast_active() ? 'Configured when Yoast filters run' : 'Yoast SEO inactive',
        'Display Overrides'             => tat_seng_display_overrides_enabled() ? 'Enabled' : 'Disabled',
        'Active header'                 => tat_seng_get_builder_edit_status_value($header_id),
        'Active footer'                 => tat_seng_get_builder_edit_status_value($footer_id),
        'Page override support'         => tat_seng_display_overrides_enabled() ? 'Available and applied' : 'Disabled globally and ignored on frontend',
    ];
    ?>
    <div class="wrap">
        <h1><?php echo esc_html__('TAT SENG Settings', 'tat-seng'); ?></h1>
        <p><?php echo esc_html__('Theme integration status for Bedrock, Elementor, Yoast SEO, TAT SENG Builder content, and optional TAT SENG feature flags.', 'tat-seng'); ?></p>
        <style>
            .tat-seng-admin-switch {
                align-items: center;
                display: inline-flex;
                gap: 10px;
            }

            .tat-seng-admin-switch input {
                appearance: none;
                background: #8c8f94;
                border: 0;
                border-radius: 999px;
                cursor: pointer;
                height: 24px;
                margin: 0;
                position: relative;
                width: 44px;
            }

            .tat-seng-admin-switch input::before {
                background: #fff;
                border-radius: 50%;
                content: "";
                height: 18px;
                left: 3px;
                position: absolute;
                top: 3px;
                transition: transform .15s ease;
                width: 18px;
            }

            .tat-seng-admin-switch input:checked {
                background: #2271b1;
            }

            .tat-seng-admin-switch input:checked::before {
                transform: translateX(20px);
            }
        </style>

        <form method="post" action="options.php">
            <?php settings_fields('tat_seng_settings'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php echo esc_html__('Enable Display Overrides', 'tat-seng'); ?></th>
                    <td>
                        <label class="tat-seng-admin-switch">
                            <input type="checkbox" name="tat_seng_enable_display_overrides" value="1" <?php checked(tat_seng_display_overrides_enabled()); ?>>
                            <span><?php echo esc_html__('Enable Display Overrides', 'tat-seng'); ?></span>
                        </label>
                        <p class="description"><?php echo esc_html__('OFF disables page body mode and Header/Footer overrides globally. ON applies page overrides according to priority rules.', 'tat-seng'); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>

        <h2><?php echo esc_html__('Diagnostics', 'tat-seng'); ?></h2>
        <table class="widefat striped" role="presentation">
            <tbody>
            <?php foreach ($status_rows as $label => $value) : ?>
                <tr>
                    <th scope="row"><?php echo esc_html($label); ?></th>
                    <td><?php echo wp_kses_post($value); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p><?php echo esc_html__("Bedrock should define WP_DEFAULT_THEME with env('WP_DEFAULT_THEME') ?: 'tat-seng' and .env should include WP_DEFAULT_THEME=tat-seng.", 'tat-seng'); ?></p>
    </div>
    <?php
}

function tat_seng_get_builder_edit_status_value(int $post_id): string
{
    if ($post_id <= 0) {
        return esc_html__('None', 'tat-seng');
    }

    $title = get_the_title($post_id);
    if (current_user_can('edit_post', $post_id)) {
        $url = get_edit_post_link($post_id, 'raw');
        if (is_string($url) && $url !== '') {
            return sprintf(
                '<a href="%s">%s</a>',
                esc_url($url),
                esc_html($title !== '' ? $title : sprintf(__('Post #%d', 'tat-seng'), $post_id)),
            );
        }
    }

    return esc_html($title !== '' ? $title : sprintf(__('Post #%d', 'tat-seng'), $post_id));
}

function tat_seng_elementor_cpt_support_status(): string
{
    $support = get_option('elementor_cpt_support', []);
    $support = is_array($support) ? array_map('strval', $support) : [];
    $missing = array_diff(tat_seng_builder_post_types(), $support);

    return empty($missing) ? 'Includes theme_header and theme_footer' : 'Missing ' . implode(', ', $missing);
}

function tat_seng_is_yoast_active(): bool
{
    return defined('WPSEO_VERSION') || defined('WPSEO_FILE') || function_exists('YoastSEO');
}

function tat_seng_is_elementor_loaded(): bool
{
    return did_action('elementor/loaded') > 0 && class_exists('\Elementor\Plugin');
}

function tat_seng_display_overrides_enabled(): bool
{
    return (int) get_option('tat_seng_enable_display_overrides', 0) === 1;
}

function tat_seng_get_request_int(string $key): int
{
    if (!isset($_REQUEST[$key])) {
        return 0;
    }

    return absint(wp_unslash($_REQUEST[$key]));
}

function tat_seng_get_elementor_edited_post_id(): int
{
    $keys = ['post', 'post_id', 'editor_post_id', 'elementor-preview', 'preview_id'];

    foreach ($keys as $key) {
        $post_id = tat_seng_get_request_int($key);
        if ($post_id > 0 && in_array(get_post_type($post_id), tat_seng_builder_post_types(), true)) {
            return $post_id;
        }
    }

    $queried_id = get_queried_object_id();
    if ($queried_id > 0 && in_array(get_post_type($queried_id), tat_seng_builder_post_types(), true)) {
        return $queried_id;
    }

    return 0;
}

function tat_seng_is_elementor_editing_builder_post(?string $post_type = null): bool
{
    $post_id = tat_seng_get_elementor_edited_post_id();
    if ($post_id <= 0) {
        return false;
    }

    $resolved_type = get_post_type($post_id);
    if (!in_array($resolved_type, tat_seng_builder_post_types(), true)) {
        return false;
    }

    return $post_type === null || $resolved_type === $post_type;
}

function tat_seng_get_active_builder_post_id(string $post_type): int
{
    if (!in_array($post_type, tat_seng_builder_post_types(), true)) {
        return 0;
    }

    $posts = get_posts(
        [
            'post_type'              => $post_type,
            'post_status'            => 'publish',
            'posts_per_page'         => 1,
            'fields'                 => 'ids',
            'meta_key'               => 'is_active',
            'meta_value'             => '1',
            'orderby'                => 'date',
            'order'                  => 'DESC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ],
    );

    return empty($posts) ? 0 : (int) $posts[0];
}

function tat_seng_get_current_content_post_id(): int
{
    if (is_page()) {
        return get_queried_object_id();
    }

    return 0;
}

function tat_seng_resolve_body_mode(): string
{
    if (!tat_seng_display_overrides_enabled()) {
        return 'light';
    }

    $post_id = tat_seng_get_current_content_post_id();
    if ($post_id > 0) {
        $mode = (string) get_post_meta($post_id, 'tat_seng_body_mode', true);
        if (in_array($mode, ['light', 'dark'], true)) {
            return $mode;
        }
    }

    return 'light';
}

function tat_seng_get_published_override_id(int $post_id, string $meta_key, string $post_type): int
{
    if ($post_id <= 0 || !tat_seng_display_overrides_enabled()) {
        return 0;
    }

    $override_id = absint(get_post_meta($post_id, $meta_key, true));
    if ($override_id > 0 && get_post_type($override_id) === $post_type && get_post_status($override_id) === 'publish') {
        return $override_id;
    }

    return 0;
}

function tat_seng_resolve_header_id(): int
{
    if (tat_seng_display_overrides_enabled()) {
        $override_id = tat_seng_get_published_override_id(tat_seng_get_current_content_post_id(), 'tat_seng_header_override_id', 'theme_header');
        if ($override_id > 0 && tat_seng_has_non_empty_rendered_content(tat_seng_get_elementor_rendered_content($override_id))) {
            return $override_id;
        }
    }

    $active_id = tat_seng_get_active_builder_post_id('theme_header');
    if ($active_id > 0 && tat_seng_has_non_empty_rendered_content(tat_seng_get_elementor_rendered_content($active_id))) {
        return $active_id;
    }

    return 0;
}

function tat_seng_resolve_footer_id(): int
{
    if (tat_seng_display_overrides_enabled()) {
        $override_id = tat_seng_get_published_override_id(tat_seng_get_current_content_post_id(), 'tat_seng_footer_override_id', 'theme_footer');
        if ($override_id > 0 && tat_seng_has_non_empty_rendered_content(tat_seng_get_elementor_rendered_content($override_id))) {
            return $override_id;
        }
    }

    $active_id = tat_seng_get_active_builder_post_id('theme_footer');
    if ($active_id > 0 && tat_seng_has_non_empty_rendered_content(tat_seng_get_elementor_rendered_content($active_id))) {
        return $active_id;
    }

    return 0;
}

function tat_seng_get_elementor_rendered_content(int $post_id): string
{
    if ($post_id <= 0 || !tat_seng_is_elementor_loaded() || get_post_status($post_id) !== 'publish') {
        return '';
    }

    try {
        $content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display($post_id);
    } catch (\Throwable $throwable) {
        return '';
    }

    return is_string($content) ? $content : '';
}

function tat_seng_render_elementor_content(int $post_id): bool
{
    $content = tat_seng_get_elementor_rendered_content($post_id);
    if (!tat_seng_has_non_empty_rendered_content($content)) {
        return false;
    }

    echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output is already rendered HTML.
    return true;
}

function tat_seng_has_non_empty_rendered_content(string $html): bool
{
    return trim($html) !== '';
}

function tat_seng_body_class(array $classes): array
{
    $classes = array_values(array_diff($classes, ['light', 'dark']));
    $classes[] = tat_seng_resolve_body_mode() === 'dark' ? 'dark' : 'light';

    return $classes;
}
add_filter('body_class', 'tat_seng_body_class');

function tat_seng_get_published_builder_options(string $post_type): array
{
    if (!in_array($post_type, tat_seng_builder_post_types(), true)) {
        return [];
    }

    $posts = get_posts(
        [
            'post_type'              => $post_type,
            'post_status'            => 'publish',
            'posts_per_page'         => -1,
            'orderby'                => 'title',
            'order'                  => 'ASC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ],
    );

    return $posts;
}

function tat_seng_add_page_display_meta_box(): void
{
    add_meta_box(
        'tat-seng-page-display-options',
        esc_html__('TAT SENG Display Options', 'tat-seng'),
        'tat_seng_render_page_display_meta_box',
        'page',
        'side',
        'default',
    );
}
add_action('add_meta_boxes_page', 'tat_seng_add_page_display_meta_box');

function tat_seng_render_page_display_meta_box(\WP_Post $post): void
{
    wp_nonce_field('tat_seng_save_page_display_options', 'tat_seng_page_display_options_nonce');

    $disabled   = !tat_seng_display_overrides_enabled();
    $body_mode  = (string) get_post_meta($post->ID, 'tat_seng_body_mode', true);
    $body_mode  = in_array($body_mode, ['inherit', 'light', 'dark'], true) ? $body_mode : 'inherit';
    $header_id  = absint(get_post_meta($post->ID, 'tat_seng_header_override_id', true));
    $footer_id  = absint(get_post_meta($post->ID, 'tat_seng_footer_override_id', true));
    ?>
    <?php if ($disabled) : ?>
        <p><?php echo esc_html__('Display Overrides are disabled globally in TAT SENG Settings.', 'tat-seng'); ?></p>
    <?php endif; ?>

    <p>
        <label for="tat_seng_body_mode"><strong><?php echo esc_html__('Body mode', 'tat-seng'); ?></strong></label>
        <select id="tat_seng_body_mode" name="tat_seng_body_mode" <?php disabled($disabled); ?>>
            <option value="inherit" <?php selected($body_mode, 'inherit'); ?>><?php echo esc_html__('Inherit', 'tat-seng'); ?></option>
            <option value="light" <?php selected($body_mode, 'light'); ?>><?php echo esc_html__('Light', 'tat-seng'); ?></option>
            <option value="dark" <?php selected($body_mode, 'dark'); ?>><?php echo esc_html__('Dark', 'tat-seng'); ?></option>
        </select>
    </p>

    <p>
        <label for="tat_seng_header_override_id"><strong><?php echo esc_html__('Header', 'tat-seng'); ?></strong></label>
        <select id="tat_seng_header_override_id" name="tat_seng_header_override_id" <?php disabled($disabled); ?>>
            <option value="0"><?php echo esc_html__('Inherit', 'tat-seng'); ?></option>
            <?php foreach (tat_seng_get_published_builder_options('theme_header') as $header) : ?>
                <option value="<?php echo esc_attr((string) $header->ID); ?>" <?php selected($header_id, $header->ID); ?>><?php echo esc_html(get_the_title($header)); ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="tat_seng_footer_override_id"><strong><?php echo esc_html__('Footer', 'tat-seng'); ?></strong></label>
        <select id="tat_seng_footer_override_id" name="tat_seng_footer_override_id" <?php disabled($disabled); ?>>
            <option value="0"><?php echo esc_html__('Inherit', 'tat-seng'); ?></option>
            <?php foreach (tat_seng_get_published_builder_options('theme_footer') as $footer) : ?>
                <option value="<?php echo esc_attr((string) $footer->ID); ?>" <?php selected($footer_id, $footer->ID); ?>><?php echo esc_html(get_the_title($footer)); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <?php
}

function tat_seng_save_page_display_options(int $post_id): void
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['tat_seng_page_display_options_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tat_seng_page_display_options_nonce'])), 'tat_seng_save_page_display_options')
    ) {
        return;
    }

    if (!tat_seng_display_overrides_enabled()) {
        return;
    }

    $body_mode = isset($_POST['tat_seng_body_mode']) ? sanitize_key(wp_unslash($_POST['tat_seng_body_mode'])) : 'inherit';
    $body_mode = in_array($body_mode, ['inherit', 'light', 'dark'], true) ? $body_mode : 'inherit';

    $header_id = isset($_POST['tat_seng_header_override_id']) ? absint(wp_unslash($_POST['tat_seng_header_override_id'])) : 0;
    $footer_id = isset($_POST['tat_seng_footer_override_id']) ? absint(wp_unslash($_POST['tat_seng_footer_override_id'])) : 0;

    if ($header_id > 0 && (get_post_type($header_id) !== 'theme_header' || get_post_status($header_id) !== 'publish')) {
        $header_id = 0;
    }

    if ($footer_id > 0 && (get_post_type($footer_id) !== 'theme_footer' || get_post_status($footer_id) !== 'publish')) {
        $footer_id = 0;
    }

    update_post_meta($post_id, 'tat_seng_body_mode', $body_mode);
    update_post_meta($post_id, 'tat_seng_header_override_id', $header_id);
    update_post_meta($post_id, 'tat_seng_footer_override_id', $footer_id);
}
add_action('save_post_page', 'tat_seng_save_page_display_options');

function tat_seng_ensure_elementor_cpt_support(): void
{
    if (!is_admin()) {
        return;
    }

    $support = get_option('elementor_cpt_support', []);
    $support = is_array($support) ? array_map('strval', $support) : [];
    $merged  = array_values(array_unique(array_merge($support, tat_seng_builder_post_types())));

    if ($merged !== $support) {
        update_option('elementor_cpt_support', $merged);
    }
}
add_action('admin_init', 'tat_seng_ensure_elementor_cpt_support');

function tat_seng_remove_yoast_metaboxes(): void
{
    foreach (tat_seng_builder_post_types() as $post_type) {
        remove_meta_box('wpseo_meta', $post_type, 'normal');
        remove_meta_box('wpseo_meta', $post_type, 'advanced');
    }
}

function tat_seng_yoast_sitemap_exclude_post_type(bool $excluded, string $post_type): bool
{
    if (in_array($post_type, tat_seng_builder_post_types(), true)) {
        return true;
    }

    return $excluded;
}

function tat_seng_yoast_robots_noindex(array|string $robots): array|string
{
    if (!is_singular(tat_seng_builder_post_types())) {
        return $robots;
    }

    if (is_array($robots)) {
        $robots['index'] = 'noindex';
        return $robots;
    }

    return 'noindex,follow';
}

function tat_seng_yoast_exclude_schema_for_builders(array $graph): array
{
    if (is_singular(tat_seng_builder_post_types())) {
        return [];
    }

    return $graph;
}

function tat_seng_yoast_opengraph_enabled(bool $enabled): bool
{
    return is_singular(tat_seng_builder_post_types()) ? false : $enabled;
}

function tat_seng_remove_yoast_admin_columns(array $columns): array
{
    foreach (['wpseo-score', 'wpseo-score-readability', 'wpseo-title', 'wpseo-metadesc', 'wpseo-focuskw', 'wpseo-links', 'wpseo-linked'] as $column) {
        unset($columns[$column]);
    }

    return $columns;
}

function tat_seng_disable_yoast_page_analysis(bool $enabled): bool
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen instanceof \WP_Screen && in_array($screen->post_type, tat_seng_builder_post_types(), true)) {
        return false;
    }

    return $enabled;
}

function tat_seng_register_yoast_exclusion_hooks(): void
{
    if (!tat_seng_is_yoast_active()) {
        return;
    }

    add_action('add_meta_boxes', 'tat_seng_remove_yoast_metaboxes', 99);
    add_filter('wpseo_sitemap_exclude_post_type', 'tat_seng_yoast_sitemap_exclude_post_type', 10, 2);
    add_filter('wpseo_robots', 'tat_seng_yoast_robots_noindex');
    add_filter('wpseo_schema_graph', 'tat_seng_yoast_exclude_schema_for_builders');
    add_filter('wpseo_opengraph', 'tat_seng_yoast_opengraph_enabled');
    add_filter('manage_edit-theme_header_columns', 'tat_seng_remove_yoast_admin_columns');
    add_filter('manage_edit-theme_footer_columns', 'tat_seng_remove_yoast_admin_columns');
    add_filter('wpseo_use_page_analysis', 'tat_seng_disable_yoast_page_analysis');
}
add_action('init', 'tat_seng_register_yoast_exclusion_hooks');
