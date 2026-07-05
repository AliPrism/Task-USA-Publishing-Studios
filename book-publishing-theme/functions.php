<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Includes
 */

require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/theme-support.php';
require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/widgets.php';

// Uncomment when needed
// require_once get_template_directory() . '/inc/custom-post-types.php';
// require_once get_template_directory() . '/inc/customizer.php';
// require_once get_template_directory() . '/inc/helpers.php';

function book_theme_scripts() {

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        get_template_directory_uri() . '/assets/css/bootstrap.min.css',
        [],
        '5.3.8'
    );
    wp_enqueue_style(
        'main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '5.3.8'
    );

    // Theme CSS
    wp_enqueue_style(
        'theme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        ['bootstrap-css'],
        '1.0'
    );

    // Bootstrap JS
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery.min.js', [], '3.6.0', true);
    wp_enqueue_script(
        'bootstrap-js',
        get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
        [],
        '5.3.8',
        true
    );

    // Theme JS
    wp_enqueue_script(
        'theme-js',
        get_template_directory_uri() . '/assets/js/main.js',
        ['bootstrap-js'],
        '1.0',
        true
    );
        wp_enqueue_script(
        'purecounter',
        'https://cdn.jsdelivr.net/npm/@srexi/purecounterjs/dist/purecounter_vanilla.js',
        [],
        null,
        true
    );
    wp_enqueue_script(
    'bootstrap-js',
    get_template_directory_uri().'/assets/js/bootstrap.bundle.min.js',
    [],
    '5.3.7',
    true
);

    wp_add_inline_script(
        'purecounter',
        'new PureCounter();'
    );

}

add_action('wp_enqueue_scripts', 'book_theme_scripts');

function book_theme_setup(){

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);

}

add_action('after_setup_theme','book_theme_setup');