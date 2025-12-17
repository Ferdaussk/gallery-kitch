<?php
/**
 * Custom Checkout Page Template
 * Gallery Kitch
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Ensure WooCommerce is active
if ( ! class_exists( 'WooCommerce' ) ) {
    echo '<p>WooCommerce is not active.</p>';
    get_footer();
    return;
}

// Ensure cart is not empty
if ( WC()->cart->is_empty() ) {
    echo '<p>' . esc_html__( 'Your cart is empty.', 'gallery-kitch' ) . '</p>';
    get_footer();
    return;
}

$checkout = WC()->checkout();
?>

<div class="checkout-section-wrapper">

    <h2 class="checkout-title"><?php esc_html_e( 'Checkout', 'gallery-kitch' ); ?></h2>

    <form name="checkout"
          method="post"
          class="checkout woocommerce-checkout"
          action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
          enctype="multipart/form-data">

        <?php if ( $checkout->get_checkout_fields() ) : ?>

            <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

            <div class="checkout-container">

                <!-- LEFT : CUSTOMER DETAILS -->
                <div class="checkout-left">

                    <div class="billing-fields">
                        <h3><?php esc_html_e( 'Billing Details', 'woocommerce' ); ?></h3>
                        <?php do_action( 'woocommerce_checkout_billing' ); ?>
                    </div>

                    <div class="shipping-fields">
                        <h3><?php esc_html_e( 'Shipping Details', 'woocommerce' ); ?></h3>
                        <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                    </div>

                </div>

                <!-- RIGHT : ORDER REVIEW -->
                <div class="checkout-right">

                    <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

                    <div id="order_review" class="woocommerce-checkout-review-order">
                        <?php
                        /**
                         * IMPORTANT:
                         * This hook outputs:
                         * - Order summary
                         * - Payment methods
                         * - Place order button
                         * - Required nonces
                         */
                        do_action( 'woocommerce_checkout_order_review' );
                        ?>
                    </div>

                    <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

                </div>

            </div>

            <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

        <?php endif; ?>

    </form>

</div>

<?php
get_footer();
