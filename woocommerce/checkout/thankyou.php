<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="thank-you-wrapper">
<h1>Thank You</h1>

<?php if ( $order ) : ?>

    <?php if ( $order->has_status( 'failed' ) ) : ?>

        <p>Your order failed. Please try again.</p>
        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button">
            Retry Checkout
        </a>

    <?php else : ?>

        <p>Order successfully placed.</p>

        <ul>
            <li><strong>Order Number:</strong> <?php echo $order->get_order_number(); ?></li>
            <li><strong>Date:</strong> <?php echo wc_format_datetime( $order->get_date_created() ); ?></li>
            <li><strong>Total:</strong> <?php echo $order->get_formatted_order_total(); ?></li>
            <li><strong>Payment Method:</strong> <?php echo wp_kses_post( $order->get_payment_method_title() ); ?></li>
        </ul>

        <?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
        <?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

    <?php endif; ?>

<?php else : ?>

    <p>Thank you. Your order has been received.</p>

<?php endif; ?>
</div>
<?php get_footer(); ?>
