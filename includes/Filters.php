<?php
if (!defined('ABSPATH')) exit;

add_filter('bookly_service_price', function($price, $service) {
    if ($service->getId() == 1) {
        $price += 15; // Enterprise surcharge example
    }
    return $price;
}, 10, 2);
