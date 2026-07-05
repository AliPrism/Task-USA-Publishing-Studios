<?php

if (!defined('ABSPATH')) {
    exit;
}

function bpt_theme_setup()
{
    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

    add_theme_support(
        'html5',
        [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        ]
    );

    add_theme_support('custom-background');

    add_theme_support('custom-header');

    add_theme_support('automatic-feed-links');

    add_theme_support('responsive-embeds');
}

add_action('after_setup_theme', 'bpt_theme_setup');