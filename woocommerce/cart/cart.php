<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); 

?>

<div class="gallery-kitch-cart-page">
    <div class="gallery-kitch-cart-header">
        <h1 class="gallery-kitch-cart-title">Your Shopping Cart</h1>
        <div class="gallery-kitch-cart-subtitle">Review your items before checkout</div>
    </div>

    <div class="gallery-kitch-cart-content">
        <div class="gallery-kitch-cart-main">
            <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                <?php do_action( 'woocommerce_before_cart_table' ); ?>

                <div class="gallery-kitch-cart-table">
                    <div class="gallery-kitch-cart-table-header">
                        <div class="gallery-kitch-cart-th-product">Product</div>
                        <div class="gallery-kitch-cart-th-price">Price</div>
                        <div class="gallery-kitch-cart-th-quantity">Quantity</div>
                        <div class="gallery-kitch-cart-th-subtotal">Subtotal</div>
                        <div class="gallery-kitch-cart-th-remove"></div>
                    </div>

                    <div class="gallery-kitch-cart-table-body">
                        <?php do_action( 'woocommerce_before_cart_contents' ); ?>

                        <?php
                        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                            if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                                $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                                ?>
                                <div class="gallery-kitch-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
                                    
                                    <!-- Product Column -->
                                    <div class="gallery-kitch-cart-td-product">
                                        <div class="gallery-kitch-cart-product-image">
                                            <?php
                                            $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                                            if ( ! $product_permalink ) {
                                                echo $thumbnail; // PHPCS: XSS ok.
                                            } else {
                                                printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
                                            }
                                            ?>
                                        </div>
                                        <div class="gallery-kitch-cart-product-details">
                                            <div class="gallery-kitch-cart-product-name">
                                                <?php
                                                if ( ! $product_permalink ) {
                                                    echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
                                                } else {
                                                    echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
                                                }
                                                ?>
                                            </div>
                                            
                                            <?php do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key ); ?>
                                            
                                            <div class="gallery-kitch-cart-product-meta">
                                                <?php
                                                // Meta data
                                                echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.
                                                ?>
                                            </div>
                                            
                                            <?php
                                            // Backorder notification
                                            if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                                                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Price Column -->
                                    <div class="gallery-kitch-cart-td-price" data-title="<?php esc_attr_e( 'Price', 'woocommerce' ); ?>">
                                        <div class="gallery-kitch-cart-price">
                                            <?php
                                            echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Quantity Column -->
                                    <div class="gallery-kitch-cart-td-quantity" data-title="<?php esc_attr_e( 'Quantity', 'woocommerce' ); ?>">
                                        <div class="gallery-kitch-cart-quantity">
                                            <?php
                                            if ( $_product->is_sold_individually() ) {
                                                $min_quantity = 1;
                                                $max_quantity = 1;
                                            } else {
                                                $min_quantity = 0;
                                                $max_quantity = $_product->get_max_purchase_quantity();
                                            }

                                            $product_quantity = woocommerce_quantity_input(
                                                array(
                                                    'input_name'   => "cart[{$cart_item_key}][qty]",
                                                    'input_value'  => $cart_item['quantity'],
                                                    'max_value'    => $max_quantity,
                                                    'min_value'    => $min_quantity,
                                                    'product_name' => $_product->get_name(),
                                                ),
                                                $_product,
                                                false
                                            );

                                            echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Subtotal Column -->
                                    <div class="gallery-kitch-cart-td-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'woocommerce' ); ?>">
                                        <div class="gallery-kitch-cart-item-subtotal">
                                            <?php
                                            echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Remove Column -->
                                    <div class="gallery-kitch-cart-td-remove">
                                        <div class="gallery-kitch-cart-remove">
                                            <?php
                                            echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                'woocommerce_cart_item_remove_link',
                                                sprintf(
                                                    '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">×</a>',
                                                    esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                                    esc_html__( 'Remove this item', 'woocommerce' ),
                                                    esc_attr( $product_id ),
                                                    esc_attr( $_product->get_sku() )
                                                ),
                                                $cart_item_key
                                            );
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>

                        <?php do_action( 'woocommerce_cart_contents' ); ?>

                        <div class="gallery-kitch-cart-actions">
                            <div class="gallery-kitch-cart-update">
                                <button type="submit" class="gallery-kitch-update-cart-btn" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>">
                                    <span class="gallery-kitch-update-icon">↻</span>
                                    <?php esc_html_e( 'Update Cart', 'woocommerce' ); ?>
                                </button>
                            </div>

                            <div class="gallery-kitch-cart-continue">
                                <a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" 
                                   class="gallery-kitch-continue-shopping-btn">
                                    ← <?php esc_html_e( 'Continue Shopping', 'woocommerce' ); ?>
                                </a>
                            </div>
                        </div>

                        <?php do_action( 'woocommerce_cart_actions' ); ?>

                        <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>

                        <?php do_action( 'woocommerce_after_cart_contents' ); ?>
                    </div>
                </div>

                <?php do_action( 'woocommerce_after_cart_table' ); ?>
            </form>
        </div>

        <div class="gallery-kitch-cart-sidebar">
            <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

            <div class="gallery-kitch-cart-collaterals">
                <div class="gallery-kitch-cart-summary">
                    <h2 class="gallery-kitch-cart-summary-title">Order Summary</h2>
                    
                    <div class="gallery-kitch-cart-totals">
                        <div class="gallery-kitch-cart-subtotal-row">
                            <span class="gallery-kitch-cart-label">Subtotal</span>
                            <span class="gallery-kitch-cart-value"><?php wc_cart_totals_subtotal_html(); ?></span>
                        </div>

                        <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
                            <div class="gallery-kitch-cart-coupon-row gallery-kitch-cart-discount">
                                <span class="gallery-kitch-cart-label">
                                    <?php wc_cart_totals_coupon_label( $coupon ); ?>
                                </span>
                                <span class="gallery-kitch-cart-value"><?php wc_cart_totals_coupon_html( $coupon ); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
                            <div class="gallery-kitch-cart-shipping-row">
                                <span class="gallery-kitch-cart-label"><?php esc_html_e( 'Shipping', 'woocommerce' ); ?></span>
                                <span class="gallery-kitch-cart-value">
                                    <?php woocommerce_shipping_calculator(); ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
                            <div class="gallery-kitch-cart-fee-row">
                                <span class="gallery-kitch-cart-label"><?php echo esc_html( $fee->name ); ?></span>
                                <span class="gallery-kitch-cart-value"><?php wc_cart_totals_fee_html( $fee ); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
                            <?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
                                <?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>
                                    <div class="gallery-kitch-cart-tax-row">
                                        <span class="gallery-kitch-cart-label"><?php echo esc_html( $tax->label ); ?></span>
                                        <span class="gallery-kitch-cart-value"><?php echo wp_kses_post( $tax->formatted_amount ); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="gallery-kitch-cart-tax-row">
                                    <span class="gallery-kitch-cart-label"><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></span>
                                    <span class="gallery-kitch-cart-value"><?php wc_cart_totals_taxes_total_html(); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>

                        <div class="gallery-kitch-cart-total-row">
                            <span class="gallery-kitch-cart-label"><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
                            <span class="gallery-kitch-cart-value"><?php wc_cart_totals_order_total_html(); ?></span>
                        </div>

                        <?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
                    </div>

                    <div class="gallery-kitch-cart-proceed">
                        <?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
                    </div>

                    <?php if ( wc_coupons_enabled() ) { ?>
                        <div class="gallery-kitch-cart-coupon">
                            <div class="gallery-kitch-coupon-toggle" onclick="galleryKitchToggleCoupon()">
                                <span class="gallery-kitch-coupon-icon">🎁</span>
                                <?php esc_html_e( 'Have a coupon?', 'woocommerce' ); ?>
                            </div>
                            <div class="gallery-kitch-coupon-form" style="display: none;">
                                <input type="text" name="coupon_code" class="gallery-kitch-coupon-input" 
                                       id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Enter coupon code', 'woocommerce' ); ?>" />
                                <button type="submit" class="gallery-kitch-apply-coupon-btn" 
                                        name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>">
                                    <?php esc_html_e( 'Apply', 'woocommerce' ); ?>
                                </button>
                                <?php do_action( 'woocommerce_cart_coupon' ); ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <?php do_action( 'woocommerce_after_cart_collaterals' ); ?>
        </div>
    </div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>

<!-- Empty cart message -->
<div class="gallery-kitch-empty-cart-message" style="display: <?php echo WC()->cart->is_empty() ? 'block' : 'none'; ?>;">
    <div class="gallery-kitch-empty-cart-icon">🛒</div>
    <h2 class="gallery-kitch-empty-cart-title">Your cart is empty</h2>
    <p class="gallery-kitch-empty-cart-text">Looks like you haven't added any items to your cart yet.</p>
    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" 
       class="gallery-kitch-empty-cart-btn">
        ← <?php esc_html_e( 'Return to Shop', 'woocommerce' ); ?>
    </a>
</div>

<!-- Add this CSS in your theme's stylesheet or in a style tag -->
<style>
.gallery-kitch-cart-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 30px 20px;
    background: #fff;
}

.gallery-kitch-cart-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e5e5;
}

.gallery-kitch-cart-title {
    color: #2c5f2d;
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
}

.gallery-kitch-cart-subtitle {
    color: #666;
    font-size: 16px;
}

.gallery-kitch-cart-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

.gallery-kitch-cart-table {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    overflow: hidden;
}

.gallery-kitch-cart-table-header {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 60px;
    background: #f8f7f4;
    padding: 20px;
    border-bottom: 1px solid #e5e5e5;
    font-weight: 600;
    color: #333;
}

.gallery-kitch-cart-table-body {
    padding: 0;
}

.gallery-kitch-cart-item {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 60px;
    align-items: center;
    padding: 25px 20px;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.3s;
}

.gallery-kitch-cart-item:hover {
    background: #fafafa;
}

.gallery-kitch-cart-td-product {
    display: flex;
    align-items: center;
    gap: 20px;
}

.gallery-kitch-cart-product-image {
    width: 100px;
    height: 100px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.gallery-kitch-cart-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-kitch-cart-product-details {
    flex: 1;
}

.gallery-kitch-cart-product-name {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.gallery-kitch-cart-product-name a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s;
}

.gallery-kitch-cart-product-name a:hover {
    color: #8b4513;
}

.gallery-kitch-cart-product-meta {
    font-size: 14px;
    color: #666;
}

.gallery-kitch-cart-price,
.gallery-kitch-cart-item-subtotal {
    font-size: 18px;
    font-weight: 700;
    color: #dc2626;
}

.gallery-kitch-cart-quantity {
    display: flex;
    align-items: center;
}

.gallery-kitch-cart-quantity .quantity {
    display: flex;
    align-items: center;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    overflow: hidden;
}

.gallery-kitch-cart-quantity .qty {
    width: 60px;
    height: 44px;
    border: none;
    text-align: center;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.gallery-kitch-cart-quantity .minus,
.gallery-kitch-cart-quantity .plus {
    width: 44px;
    height: 44px;
    background: #f8f7f4;
    border: none;
    cursor: pointer;
    font-size: 20px;
    font-weight: 600;
    color: #666;
    transition: all 0.3s;
}

.gallery-kitch-cart-quantity .minus:hover,
.gallery-kitch-cart-quantity .plus:hover {
    background: #2c5f2d;
    color: #fff;
}

.gallery-kitch-cart-remove .remove {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid #e5e5e5;
    background: #fff;
    color: #666;
    text-decoration: none;
    font-size: 24px;
    transition: all 0.3s;
}

.gallery-kitch-cart-remove .remove:hover {
    background: #dc2626;
    border-color: #dc2626;
    color: #fff;
    transform: scale(1.1);
}

.gallery-kitch-cart-actions {
    display: flex;
    justify-content: space-between;
    padding: 30px 20px;
    background: #f8f7f4;
}

.gallery-kitch-update-cart-btn {
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background 0.3s;
}

.gallery-kitch-update-cart-btn:hover {
    background: #1e4620;
}

.gallery-kitch-continue-shopping-btn {
    background: #fff;
    color: #333;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}

.gallery-kitch-continue-shopping-btn:hover {
    border-color: #8b4513;
    color: #8b4513;
}

/* Cart Sidebar */
.gallery-kitch-cart-sidebar {
    position: sticky;
    top: 100px;
}

.gallery-kitch-cart-summary {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}

.gallery-kitch-cart-summary-title {
    color: #2c5f2d;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e5e5e5;
}

.gallery-kitch-cart-totals {
    margin-bottom: 30px;
}

.gallery-kitch-cart-subtotal-row,
.gallery-kitch-cart-coupon-row,
.gallery-kitch-cart-shipping-row,
.gallery-kitch-cart-fee-row,
.gallery-kitch-cart-tax-row,
.gallery-kitch-cart-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.gallery-kitch-cart-total-row {
    border-bottom: none;
    border-top: 2px solid #e5e5e5;
    margin-top: 10px;
    padding-top: 20px;
    font-size: 20px;
    font-weight: 700;
}

.gallery-kitch-cart-label {
    color: #333;
    font-weight: 500;
}

.gallery-kitch-cart-value {
    color: #dc2626;
    font-weight: 600;
}

.gallery-kitch-cart-total-row .gallery-kitch-cart-value {
    color: #2c5f2d;
    font-size: 24px;
}

.gallery-kitch-cart-proceed .checkout-button {
    width: 100%;
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 18px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
    text-align: center;
    text-decoration: none;
    display: block;
}

.gallery-kitch-cart-proceed .checkout-button:hover {
    background: #1e4620;
}

/* Coupon Section */
.gallery-kitch-cart-coupon {
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid #e5e5e5;
}

.gallery-kitch-coupon-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #2c5f2d;
    font-weight: 600;
    cursor: pointer;
    transition: color 0.3s;
}

.gallery-kitch-coupon-toggle:hover {
    color: #1e4620;
}

.gallery-kitch-coupon-form {
    margin-top: 15px;
    display: flex;
    gap: 10px;
}

.gallery-kitch-coupon-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
}

.gallery-kitch-apply-coupon-btn {
    background: #8b4513;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

.gallery-kitch-apply-coupon-btn:hover {
    background: #6b3410;
}

/* Empty Cart Message */
.gallery-kitch-empty-cart-message {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e5e5e5;
}

.gallery-kitch-empty-cart-icon {
    font-size: 80px;
    margin-bottom: 20px;
    color: #e5e5e5;
}

.gallery-kitch-empty-cart-title {
    color: #2c5f2d;
    font-size: 32px;
    margin-bottom: 15px;
}

.gallery-kitch-empty-cart-text {
    color: #666;
    font-size: 16px;
    margin-bottom: 30px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.gallery-kitch-empty-cart-btn {
    display: inline-block;
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.3s;
}

.gallery-kitch-empty-cart-btn:hover {
    background: #1e4620;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .gallery-kitch-cart-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .gallery-kitch-cart-sidebar {
        position: static;
    }
    
    .gallery-kitch-cart-table-header,
    .gallery-kitch-cart-item {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .gallery-kitch-cart-table-header > div {
        display: none;
    }
    
    .gallery-kitch-cart-item {
        position: relative;
        padding: 20px;
    }
    
    .gallery-kitch-cart-td-product {
        grid-column: 1;
    }
    
    .gallery-kitch-cart-td-price,
    .gallery-kitch-cart-td-quantity,
    .gallery-kitch-cart-td-subtotal,
    .gallery-kitch-cart-td-remove {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-top: 1px solid #f0f0f0;
    }
    
    .gallery-kitch-cart-td-price::before,
    .gallery-kitch-cart-td-quantity::before,
    .gallery-kitch-cart-td-subtotal::before {
        content: attr(data-title);
        font-weight: 600;
        color: #333;
    }
    
    .gallery-kitch-cart-td-remove {
        position: absolute;
        top: 20px;
        right: 20px;
        border: none;
        padding: 0;
    }
    
    .gallery-kitch-cart-actions {
        flex-direction: column;
        gap: 15px;
    }
    
    .gallery-kitch-update-cart-btn,
    .gallery-kitch-continue-shopping-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .gallery-kitch-cart-title {
        font-size: 32px;
    }
    
    .gallery-kitch-cart-product-image {
        width: 80px;
        height: 80px;
    }
    
    .gallery-kitch-cart-product-name {
        font-size: 14px;
    }
    
    .gallery-kitch-cart-price,
    .gallery-kitch-cart-item-subtotal {
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .gallery-kitch-cart-page {
        padding: 20px 15px;
    }
    
    .gallery-kitch-cart-title {
        font-size: 28px;
    }
    
    .gallery-kitch-cart-product-image {
        width: 60px;
        height: 60px;
    }
    
    .gallery-kitch-cart-quantity .qty {
        width: 50px;
        height: 40px;
    }
    
    .gallery-kitch-cart-quantity .minus,
    .gallery-kitch-cart-quantity .plus {
        width: 40px;
        height: 40px;
    }
    
    .gallery-kitch-cart-summary {
        padding: 20px;
    }
}
</style>

<script>
function galleryKitchToggleCoupon() {
    const couponForm = document.querySelector('.gallery-kitch-coupon-form');
    if (couponForm) {
        couponForm.style.display = couponForm.style.display === 'none' ? 'flex' : 'none';
    }
}

// Auto update cart when quantity changes
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.gallery-kitch-cart-quantity .qty');
    
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Find the update cart button and trigger click
            const updateBtn = document.querySelector('.gallery-kitch-update-cart-btn');
            if (updateBtn) {
                updateBtn.click();
            }
        });
    });
});

// Show/hide empty cart message
document.addEventListener('DOMContentLoaded', function() {
    const cartItems = document.querySelectorAll('.gallery-kitch-cart-item');
    const emptyCartMessage = document.querySelector('.gallery-kitch-empty-cart-message');
    const cartContent = document.querySelector('.gallery-kitch-cart-content');
    
    if (cartItems.length === 0 && emptyCartMessage && cartContent) {
        emptyCartMessage.style.display = 'block';
        cartContent.style.display = 'none';
    } else if (emptyCartMessage && cartContent) {
        emptyCartMessage.style.display = 'none';
        cartContent.style.display = 'grid';
    }
});
</script>