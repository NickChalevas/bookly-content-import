<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function(){
    if (!is_page('booking')) {
        wp_dequeue_script('bookly-main');
        wp_dequeue_style('bookly-style');
    }
}, 99);
