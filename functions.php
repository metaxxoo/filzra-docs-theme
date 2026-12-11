<?php
/**
 * Filzra Docs Theme Functions
 *
 * Ultra-fast, 100/100 PageSpeed WordPress Resource & Documentation Directory Theme.
 *
 * @package FilzraDocs
 * @version 1.0.0
 * @license GPL-2.0-or-later
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FILZRA_DOCS_VERSION', '1.0.0');

/**
 * Theme setup: supports, menus, and text domain.
 */
function filzra_docs_setup() {
    load_theme_textdomain('filzra-docs', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('custom-logo', array(
        'height'      => 68,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    register_nav_menus(array(
        'primary' => esc_html__('Primary Navigation', 'filzra-docs'),
        'footer'  => esc_html__('Footer Navigation', 'filzra-docs'),
    ));
}
add_action('after_setup_theme', 'filzra_docs_setup');

/**
 * Enqueue theme stylesheet with cache busting.
 */
function filzra_docs_enqueue_assets() {
    $css_path = get_template_directory() . '/style.css';
    $ver = file_exists($css_path) ? (string) filemtime($css_path) : FILZRA_DOCS_VERSION;
    wp_enqueue_style('filzra-docs-style', get_stylesheet_uri(), array(), $ver);
}
add_action('wp_enqueue_scripts', 'filzra_docs_enqueue_assets');

/**
 * Core Web Vitals / PageSpeed optimizations: strip WP emoji bloat & generator meta.
 */
function filzra_docs_performance_cleanup() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    remove_action('wp_head', 'wp_generator');
}
add_action('init', 'filzra_docs_performance_cleanup');

/**
 * Register Custom Post Type: resource, plus Category & Region taxonomies.
 */
function filzra_docs_register_content_types() {
    register_post_type('resource', array(
        'labels' => array(
            'name'               => __('Resources', 'filzra-docs'),
            'singular_name'      => __('Resource', 'filzra-docs'),
            'add_new'            => __('Add New', 'filzra-docs'),
            'add_new_item'       => __('Add New Resource', 'filzra-docs'),
            'edit_item'          => __('Edit Resource', 'filzra-docs'),
            'new_item'           => __('New Resource', 'filzra-docs'),
            'view_item'          => __('View Resource', 'filzra-docs'),
            'search_items'       => __('Search Resources', 'filzra-docs'),
            'not_found'          => __('No resources found', 'filzra-docs'),
            'not_found_in_trash' => __('No resources found in Trash', 'filzra-docs'),
            'menu_name'          => __('Resources', 'filzra-docs'),
        ),
        'public'             => true,
        'has_archive'        => 'resources',
        'rewrite'            => array('slug' => 'resources', 'with_front' => false),
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'taxonomies'         => array('resource_category', 'resource_country'),
    ));

    register_taxonomy('resource_category', array('resource'), array(
        'labels' => array(
            'name'          => __('Resource Categories', 'filzra-docs'),
            'singular_name' => __('Resource Category', 'filzra-docs'),
            'search_items'  => __('Search Categories', 'filzra-docs'),
            'all_items'     => __('All Categories', 'filzra-docs'),
            'edit_item'     => __('Edit Category', 'filzra-docs'),
            'add_new_item'  => __('Add New Category', 'filzra-docs'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'resource-category', 'with_front' => false),
    ));

    register_taxonomy('resource_country', array('resource'), array(
        'labels' => array(
            'name'          => __('Regions / Countries', 'filzra-docs'),
            'singular_name' => __('Region / Country', 'filzra-docs'),
            'search_items'  => __('Search Regions', 'filzra-docs'),
            'all_items'     => __('All Regions', 'filzra-docs'),
            'edit_item'     => __('Edit Region', 'filzra-docs'),
            'add_new_item'  => __('Add New Region', 'filzra-docs'),
        ),
        'hierarchical'      => false,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'resource-country', 'with_front' => false),
    ));
}
add_action('init', 'filzra_docs_register_content_types');

/**
 * Flush rewrite rules on theme activation.
 */
function filzra_docs_activate() {
    filzra_docs_register_content_types();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'filzra_docs_activate');

/**
 * Resource Details Meta Box (Download URL, Format, File Size, Live Preview URL).
 */
function filzra_docs_add_meta_boxes() {
    add_meta_box(
        'filzra_resource_details',
        __('Resource Details', 'filzra-docs'),
        'filzra_docs_render_meta_box',
        'resource',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'filzra_docs_add_meta_boxes');

function filzra_docs_render_meta_box($post) {
    wp_nonce_field('filzra_docs_save_meta', 'filzra_docs_meta_nonce');
    $download_url = get_post_meta($post->ID, '_filzra_download_url', true);
    $demo_url     = get_post_meta($post->ID, '_filzra_demo_url', true);
    $file_format  = get_post_meta($post->ID, '_filzra_file_format', true);
    $file_size    = get_post_meta($post->ID, '_filzra_file_size', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="filzra_download_url"><?php esc_html_e('Download URL', 'filzra-docs'); ?></label></th>
            <td><input type="url" id="filzra_download_url" name="filzra_download_url" value="<?php echo esc_attr($download_url); ?>" class="large-text" placeholder="https://example.com/files/template.zip" /></td>
        </tr>
        <tr>
            <th><label for="filzra_demo_url"><?php esc_html_e('Live Preview / Demo URL', 'filzra-docs'); ?></label></th>
            <td><input type="url" id="filzra_demo_url" name="filzra_demo_url" value="<?php echo esc_attr($demo_url); ?>" class="large-text" placeholder="https://example.com/demo/" /></td>
        </tr>
        <tr>
            <th><label for="filzra_file_format"><?php esc_html_e('File Format', 'filzra-docs'); ?></label></th>
            <td><input type="text" id="filzra_file_format" name="filzra_file_format" value="<?php echo esc_attr($file_format); ?>" class="regular-text" placeholder="PSD / PDF / DOCX / FIG" /></td>
        </tr>
        <tr>
            <th><label for="filzra_file_size"><?php esc_html_e('File Size', 'filzra-docs'); ?></label></th>
            <td><input type="text" id="filzra_file_size" name="filzra_file_size" value="<?php echo esc_attr($file_size); ?>" class="regular-text" placeholder="12.4 MB" /></td>
        </tr>
    </table>
    <?php
}

function filzra_docs_save_meta_box($post_id) {
    if (!isset($_POST['filzra_docs_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['filzra_docs_meta_nonce'])), 'filzra_docs_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'filzra_download_url' => '_filzra_download_url',
        'filzra_demo_url'     => '_filzra_demo_url',
        'filzra_file_format'  => '_filzra_file_format',
        'filzra_file_size'    => '_filzra_file_size',
    );
    foreach ($fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            $raw = wp_unslash($_POST[$input]);
            $val = in_array($input, array('filzra_download_url', 'filzra_demo_url'), true)
                ? esc_url_raw($raw)
                : sanitize_text_field($raw);
            update_post_meta($post_id, $meta_key, $val);
        }
    }
}
add_action('save_post_resource', 'filzra_docs_save_meta_box');

/* ========================================================================
   Template Helper Functions
   ======================================================================== */

if (!function_exists('filzra_is_en')) {
    function filzra_is_en() {
        return strpos(strtolower((string) get_locale()), 'zh') !== 0;
    }
}

if (!function_exists('filzra_get_first_image')) {
    function filzra_get_first_image($post_id = 0) {
        $post_id = $post_id ? (int) $post_id : get_the_ID();
        if (has_post_thumbnail($post_id)) {
            $src = get_the_post_thumbnail_url($post_id, 'medium_large');
            if ($src) {
                return $src;
            }
        }
        $content = get_post_field('post_content', $post_id);
        if ($content && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m)) {
            return $m[1];
        }
        return '';
    }
}

if (!function_exists('filzra_get_doc_type')) {
    function filzra_get_doc_type($post_id = 0) {
        $post_id = $post_id ? (int) $post_id : get_the_ID();
        $terms = get_the_terms($post_id, 'resource_category');
        if (!empty($terms) && !is_wp_error($terms)) {
            return $terms[0]->name;
        }
        return __('Resource', 'filzra-docs');
    }
}

if (!function_exists('filzra_get_country')) {
    function filzra_get_country($post_id = 0) {
        $post_id = $post_id ? (int) $post_id : get_the_ID();
        $terms = get_the_terms($post_id, 'resource_country');
        if (!empty($terms) && !is_wp_error($terms)) {
            return $terms[0]->name;
        }
        return __('Global', 'filzra-docs');
    }
}

if (!function_exists('filzra_thumb_abbr')) {
    function filzra_thumb_abbr($title) {
        $clean = trim(wp_strip_all_tags((string) $title));
        if ($clean === '') {
            return 'DOC';
        }
        $parts = preg_split('/\s+/', $clean);
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return strtoupper(mb_substr($clean, 0, 3));
    }
}

if (!function_exists('filzra_tag_class')) {
    function filzra_tag_class($label) {
        $slug = sanitize_title((string) $label);
        $map = array(
            'passport'           => 'tag-green',
            'driver-license'     => 'tag-blue',
            'identity-document'  => 'tag-purple',
            'financial-document' => 'tag-amber',
            'proof-of-address'   => 'tag-teal',
        );
        return $map[$slug] ?? 'tag-default';
    }
}

if (!function_exists('filzra_translate_text')) {
    function filzra_translate_text($text) {
        return (string) $text;
    }
}

if (!function_exists('filzra_translate_country')) {
    function filzra_translate_country($country) {
        return (string) $country;
    }
}

/**
 * Include resource post type in frontend search queries.
 */
function filzra_docs_search_filter($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('post_type', array('resource', 'post', 'page'));
    }
}
add_action('pre_get_posts', 'filzra_docs_search_filter');
