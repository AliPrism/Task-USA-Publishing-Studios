<?php

if (!defined('ABSPATH')) {
    exit;
}

function bpt_widgets_init()
{
    register_sidebar([
        'name'          => __('Sidebar', 'book-theme'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ]);
}

add_action('widgets_init', 'bpt_widgets_init');