<?php
if (!defined('ABSPATH')) exit;

function smartsite_setup() {
    load_theme_textdomain('smartsite', SMARTSITE_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height'=>80,'width'=>280,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
    register_nav_menus(array('primary'=>__('Primary Menu','smartsite'),'footer'=>__('Footer Menu','smartsite')));
}
add_action('after_setup_theme','smartsite_setup');

function smartsite_enqueue_assets() {
    wp_enqueue_style('smartsite-style', get_stylesheet_uri(), array(), filemtime(get_theme_file_path('/style.css')));
    wp_enqueue_style('smartsite-main', SMARTSITE_URI . '/assets/css/main.css', array('smartsite-style'), filemtime(get_theme_file_path('/assets/css/main.css')));
    wp_enqueue_script('smartsite-main', SMARTSITE_URI . '/assets/js/main.js', array(), SMARTSITE_VERSION, true);
    if (is_singular('post')) {
        wp_enqueue_script('smartsite-article', SMARTSITE_URI . '/assets/js/article.js', array(), SMARTSITE_VERSION, true);
    }
}
add_action('wp_enqueue_scripts','smartsite_enqueue_assets');

function smartsite_body_classes($classes) {
    if (is_front_page()) $classes[] = 'smartsite-front-page';
    if (is_page()) $classes[] = 'smartsite-page';
    return $classes;
}
add_filter('body_class','smartsite_body_classes');


function smartsite_has_elementor_content($post_id) {
    $content = trim((string) get_post_field('post_content', $post_id));
    $elementor_data = get_post_meta($post_id, '_elementor_data', true);
    $has_elementor_data = !empty($elementor_data) && $elementor_data !== '[]' && $elementor_data !== 'null';
    return ($content !== '') || $has_elementor_data;
}

function smartsite_is_elementor_request() {
    if (!did_action('elementor/loaded') || !class_exists('\Elementor\Plugin')) return false;
    try {
        $plugin = \Elementor\Plugin::$instance;
        return (isset($plugin->editor) && $plugin->editor->is_edit_mode())
            || (isset($plugin->preview) && $plugin->preview->is_preview_mode());
    } catch (Throwable $e) {
        return false;
    }
}

/* Elementor Theme Builder: use Elementor header/footer when a display condition is assigned.
   Otherwise keep the theme's accessible fallback header/footer. */
function smartsite_render_header() {
    if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('header')) return;
    get_template_part('template-parts/header','default');
}
function smartsite_render_footer() {
    if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('footer')) return;
    get_template_part('template-parts/footer','default');
}
