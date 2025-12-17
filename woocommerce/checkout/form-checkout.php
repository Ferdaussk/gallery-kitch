<?php
defined( 'ABSPATH' ) || exit;

get_header();

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo '<p>You must be logged in to checkout.</p>';
    return;
}
?>

<h1>Checkout</h1>

<form name="checkout" method="post" class="checkout woocommerce-checkout"
      action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
      enctype="multipart/form-data">

    <?php if ( $checkout->get_checkout_fields() ) : ?>

        <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

        <div class="checkout-columns" style="display:flex;gap:40px;">

            <div class="checkout-left" style="flex:1;">
                <?php do_action( 'woocommerce_checkout_billing' ); ?>
                <?php do_action( 'woocommerce_checkout_shipping' ); ?>
            </div>

            <div class="checkout-right" style="flex:1;">
                <h3>Your Order</h3>
                <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
                <?php do_action( 'woocommerce_checkout_order_review' ); ?>
            </div>

        </div>

        <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

    <?php endif; ?>

</form>

<?php
do_action( 'woocommerce_after_checkout_form', $checkout );
get_footer();
