<?php

if (!defined('ABSPATH')) {
    exit;
}

function bpt_register_menus()
{
    register_nav_menus([
        'primary' => __('Primary Menu', 'book-theme'),
        'footer'  => __('Footer Menu', 'book-theme')
    ]);
}

add_action('after_setup_theme', 'bpt_register_menus');