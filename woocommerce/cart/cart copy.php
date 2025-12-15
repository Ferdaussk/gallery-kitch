<?php
defined('ABSPATH') || exit;

get_header();

do_action('woocommerce_before_main_content');

if ( WC()->cart->is_empty() ) {
    echo '<p>Your cart is empty.</p>';
} else {
    wc_get_template('cart/cart.php');
}

do_action('woocommerce_after_main_content');

get_footer();
