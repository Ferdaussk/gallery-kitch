<?php
defined( 'ABSPATH' ) || exit;

get_header();

do_action( 'woocommerce_before_cart' );
?>

<div class="custom-cart-wrapper">

    <h1 class="cart-title">Your Shopping Cart</h1>

    <?php if ( WC()->cart->is_empty() ) : ?>

        <div class="cart-empty">
            <p>Your cart is currently empty.</p>
            <a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
                Return to Shop
            </a>
        </div>

    <?php else : ?>

        <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">

            <div class="cart-layout" style="display:flex;gap:30px;">

                <!-- LEFT: Cart Items -->
                <div class="cart-items" style="flex:2;">

                    <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :

                        $product = $cart_item['data'];
                        if ( ! $product || ! $product->exists() || $cart_item['quantity'] <= 0 ) {
                            continue;
                        }

                        $product_id = $product->get_id();
                        $product_permalink = $product->is_visible() ? $product->get_permalink( $cart_item ) : '';
                    ?>

                    <div class="cart-item" style="display:flex;gap:20px;border-bottom:1px solid #ddd;padding:15px 0;">

                        <!-- Product Image -->
                        <div class="cart-thumb">
                            <?php
                            $thumbnail = $product->get_image( 'woocommerce_thumbnail' );
                            if ( $product_permalink ) {
                                echo '<a href="' . esc_url( $product_permalink ) . '">' . $thumbnail . '</a>';
                            } else {
                                echo $thumbnail;
                            }
                            ?>
                        </div>

                        <!-- Product Info -->
                        <div class="cart-info" style="flex:1;">
                            <h3 class="product-name">
                                <?php
                                if ( $product_permalink ) {
                                    echo '<a href="' . esc_url( $product_permalink ) . '">' . esc_html( $product->get_name() ) . '</a>';
                                } else {
                                    echo esc_html( $product->get_name() );
                                }
                                ?>
                            </h3>

                            <?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>

                            <p class="price">
                                <?php echo WC()->cart->get_product_price( $product ); ?>
                            </p>

                            <!-- Remove -->
                            <?php
                            echo sprintf(
                                '<a href="%s" class="remove" aria-label="%s">Remove</a>',
                                esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                esc_html__( 'Remove this item', 'woocommerce' )
                            );
                            ?>
                        </div>

                        <!-- Quantity -->
                        <div class="cart-qty">
                            <?php
                            woocommerce_quantity_input(
                                array(
                                    'input_name'  => "cart[{$cart_item_key}][qty]",
                                    'input_value' => $cart_item['quantity'],
                                    'min_value'   => 0,
                                    'max_value'   => $product->get_max_purchase_quantity(),
                                ),
                                $product
                            );
                            ?>
                        </div>

                        <!-- Subtotal -->
                        <div class="cart-subtotal">
                            <?php echo WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] ); ?>
                        </div>

                    </div>

                    <?php endforeach; ?>

                    <?php do_action( 'woocommerce_cart_actions' ); ?>

                    <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>

                </div>

                <!-- RIGHT: Cart Totals -->
                <div class="cart-summary" style="flex:1;border:1px solid #ddd;padding:20px;">

                    <h3>Cart Summary</h3>

                    <?php wc_cart_totals_subtotal_html(); ?>

                    <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
                        <?php wc_cart_totals_coupon_html( $coupon ); ?>
                    <?php endforeach; ?>

                    <?php wc_cart_totals_shipping_html(); ?>
                    <?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
                        <?php wc_cart_totals_fee_html( $fee ); ?>
                    <?php endforeach; ?>
                    <?php wc_cart_totals_taxes_total_html(); ?>
                    <?php wc_cart_totals_order_total_html(); ?>

                    <div class="cart-actions">
                        <!-- <button type="submit" class="button" name="update_cart" value="Update cart">
                            Update Cart
                        </button> -->

                        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button alt">
                            Proceed to Checkout
                        </a>
                    </div>

                </div>

            </div>

        </form>

    <?php endif; ?>

    <!-- You May Also Like Section -->
    <div class="you-may-like-products" style="margin-top:40px;">
        <h3><?php esc_html_e( 'You May Also Like', 'gallery-kitch' ); ?></h3>

        <?php
        // Display 4 related products or upsells
        $related_products = wc_get_related_products( array_keys( WC()->cart->get_cart() ), 4 );

        if ( ! empty( $related_products ) ) :

            echo '<ul class="products" style="display:flex;flex-wrap:wrap;gap:20px;">';

            foreach ( $related_products as $related_product_id ) :

                $related_product = wc_get_product( $related_product_id );
                if ( ! $related_product || ! $related_product->is_visible() ) {
                    continue;
                }
                ?>
                <li class="product" style="flex:1 1 calc(25% - 20px);border:1px solid #eee;padding:10px;border-radius:6px;">
                    <a href="<?php echo esc_url( get_permalink( $related_product_id ) ); ?>">
                        <?php echo $related_product->get_image( 'woocommerce_thumbnail' ); ?>
                        <h4 style="font-size:14px;margin:10px 0;"><?php echo esc_html( $related_product->get_name() ); ?></h4>
                        <span class="price"><?php echo wp_kses_post( $related_product->get_price_html() ); ?></span>
                    </a>
                </li>
            <?php
            endforeach;

            echo '</ul>';

        endif;
        ?>
    </div>

</div>

<?php
do_action( 'woocommerce_after_cart' );
get_footer();
