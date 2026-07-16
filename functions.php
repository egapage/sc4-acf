<?php
/**
 * Theme functions
 */

// Register custom block category
function sc4_block_categories($categories) {
    return array_merge(
        [
            [
                'slug'  => 'sc4-blocks',
                'title' => __('SC4 Theme Blocks', 'sc4'),
                'icon'  => 'layout',
            ],
        ],
        $categories
    );
}
add_filter('block_categories_all', 'sc4_block_categories', 10, 1);

function sc4_register_blocks() {
    register_block_type(get_template_directory() . '/blocks/testimonial');
    register_block_type(get_template_directory() . '/blocks/hero');
}
add_action('init', 'sc4_register_blocks');

foreach (glob(get_template_directory() . '/inc/acf/*.php') as $file) {
    require_once $file;
}

// Enqueue styles
function sc4_theme_scripts() {
    wp_enqueue_style(
        'sc4-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'sc4_theme_scripts');

// Add Lato to both frontend and editor
function sc4_enqueue_fonts() {
    // Frontend
    wp_enqueue_style(
        'lato-font',
        'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'sc4_enqueue_fonts');

// Editor
function sc4_editor_assets() {
    wp_enqueue_style(
        'lato-font-editor',
        'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap',
        [],
        null
    );
}
add_action('enqueue_block_editor_assets', 'sc4_editor_assets');