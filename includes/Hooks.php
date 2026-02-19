<?php
if (!defined('ABSPATH')) exit;

add_action('bookly_appointment_created', function($appointment) {
    update_post_meta($appointment->getId(), '_bcea_flag', 'created_via_custom_logic');
});
