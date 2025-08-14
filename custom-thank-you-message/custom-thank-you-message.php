<?php
/**
 * Plugin Name: WooCommerce Custom Thank You Page Message
 * Plugin URI:  https://github.com/cryptoball7/custom-thank-you-message
 * Description: Adds a custom message or promotion to the WooCommerce order confirmation page, with dynamic order/customer details.
 * Version:     1.0
 * Author:      Cryptoball cryptoball7@gmail.com
 * Author URI:  https://github.com/cryptoball7
 * License:     GPL3
 * Text Domain: wc-custom-thank-you
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Main function to display the message
function wccustom_thank_you_message( $order_id ) {
    if ( ! $order_id ) return;

    $order = wc_get_order( $order_id );

    // Bail if no order found
    if ( ! $order ) return;

    // Example dynamic info
    $first_name  = $order->get_billing_first_name();
    $items       = $order->get_items();
    $product_names = [];

    foreach ( $items as $item ) {
        $product_names[] = $item->get_name();
    }

    $product_list = implode( ', ', $product_names );

    // Example conditional: show special promo if order total > $100
    $promo_message = '';
    if ( $order->get_total() > 100 ) {
        $promo_message = '<p><strong>Bonus:</strong> Because your order was over $100, enjoy 10% off your next purchase with code <code>THANKYOU10</code>!</p>';
    }

    // Your main custom message
    echo '<div class="wc-custom-thank-you-message" style="margin:20px 0; padding:15px; background:#f9f9f9; border:1px solid #ddd;">';
    echo '<h2>' . sprintf( __( 'Thank you, %s!', 'wc-custom-thank-you' ), esc_html( $first_name ) ) . '</h2>';
    echo '<p>' . sprintf( __( 'We hope you enjoy your purchase of: %s.', 'wc-custom-thank-you' ), esc_html( $product_list ) ) . '</p>';
    echo '<p>' . __( 'As a valued customer, here’s a special offer just for you:', 'wc-custom-thank-you' ) . '</p>';
    echo '<p style="font-size:1.2em; color:#d54e21;"><strong>Free shipping on your next order!</strong></p>';
    echo $promo_message;
    echo '</div>';
}

// Hook into WooCommerce Thank You page (after order table)
add_action( 'woocommerce_thankyou', 'wccustom_thank_you_message', 20 );
