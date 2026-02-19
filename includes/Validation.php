<?php
if (!defined('ABSPATH')) exit;

add_action('wp_footer', function() {
    if (!is_page()) return;
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector('#bookly-form');
        if(form){
            form.addEventListener('submit', function(e){
                const phone = document.querySelector('#bookly-customer-phone');
                if(phone && phone.value.length < 10){
                    e.preventDefault();
                    alert('Phone number must contain at least 10 digits.');
                }
            });
        }
    });
    </script>
    <?php
});
