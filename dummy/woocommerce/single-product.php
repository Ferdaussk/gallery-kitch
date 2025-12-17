<?php
/**
 * The Template for displaying all single products
 *
 * @package Gallery-Kitch
 * @subpackage WooCommerce
 */

defined('ABSPATH') || exit;

get_header('shop'); ?>

<div class="single-product-wrapper">
    <?php while (have_posts()) : the_post(); ?>
        
        <?php global $product; ?>
        
        <div class="product-container">
            <!-- Breadcrumb -->
            <div class="breadcrumb-section">
                <?php
                if (function_exists('woocommerce_breadcrumb')) {
                    woocommerce_breadcrumb(array(
                        'delimiter' => ' / ',
                        'wrap_before' => '<nav class="woocommerce-breadcrumb">',
                        'wrap_after' => '</nav>',
                        'before' => '',
                        'after' => '',
                        'home' => _x('Home', 'breadcrumb', 'woocommerce'),
                    ));
                }
                ?>
            </div>

            <div class="product-main-content">
                <!-- Left Side: Gallery Thumbnails + Main Image -->
                <div class="product-images-section">
                    <div class="gallery-thumbnails">
                        <?php
                        $attachment_ids = $product->get_gallery_image_ids();
                        
                        // Add featured image as first thumbnail
                        $featured_id = $product->get_image_id();
                        if ($featured_id) {
                            echo '<div class="gallery-thumb active" data-image-id="' . $featured_id . '">';
                            echo wp_get_attachment_image($featured_id, 'thumbnail');
                            echo '</div>';
                        }
                        
                        // Add gallery thumbnails
                        if ($attachment_ids) {
                            foreach ($attachment_ids as $attachment_id) {
                                echo '<div class="gallery-thumb" data-image-id="' . $attachment_id . '">';
                                echo wp_get_attachment_image($attachment_id, 'thumbnail');
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>

                    <div class="product-main-image">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('large', array('class' => 'main-product-img'));
                        } else {
                            echo '<img src="' . wc_placeholder_img_src('large') . '" alt="Placeholder" class="main-product-img" />';
                        }
                        ?>
                        <span class="zoom-icon">🔍</span>
                    </div>
                </div>

                <!-- Right Side: Product Info -->
                <div class="product-info-section">
                    <!-- Categories -->
                    <div class="product-categories">
                        <?php echo wc_get_product_category_list($product->get_id(), ', ', '<span class="posted_in">', '</span>'); ?>
                    </div>

                    <!-- Product Title -->
                    <h1 class="product-title"><?php the_title(); ?></h1>

                    <!-- Product Price -->
                    <div class="product-price">
                        <?php echo $product->get_price_html(); ?>
                    </div>

                    <!-- Product Description -->
                    <div class="product-short-description">
                        <?php echo $product->get_short_description(); ?>
                    </div>

                    <!-- Add to Cart Form -->
                    <div class="product-add-to-cart">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                    </div>

                    <!-- Product Meta -->
                    <div class="product-meta">
                        <?php if (wc_product_sku_enabled() && ($product->get_sku() || $product->is_type('variable'))) : ?>
                            <span class="sku-wrapper">
                                <strong><?php esc_html_e('SKU:', 'woocommerce'); ?></strong> 
                                <span class="sku"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'woocommerce'); ?></span>
                            </span>
                        <?php endif; ?>

                        <?php echo wc_get_product_category_list($product->get_id(), ', ', '<span class="posted_in"><strong>' . _n('Category:', 'Categories:', count($product->get_category_ids()), 'woocommerce') . '</strong> ', '</span>'); ?>

                        <?php echo wc_get_product_tag_list($product->get_id(), ', ', '<span class="tagged_as"><strong>' . _n('Tag:', 'Tags:', count($product->get_tag_ids()), 'woocommerce') . '</strong> ', '</span>'); ?>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs-section">
                <?php woocommerce_output_product_data_tabs(); ?>
            </div>

            <!-- Checkout Section -->
            <div class="checkout-section-wrapper">
                <h2 class="checkout-title"><?php esc_html_e('Checkout', 'gallery-kitch'); ?></h2>
                
                <div class="checkout-container">
                    <?php
                    // Check if WooCommerce is active
                    if (class_exists('WooCommerce')) {
                        ?>
                        <div class="checkout-form-wrapper">
                            <?php
                            // Set up checkout context
                            if (!defined('WOOCOMMERCE_CHECKOUT')) {
                                define('WOOCOMMERCE_CHECKOUT', true);
                            }
                            
                            // Get checkout object
                            $checkout = WC()->checkout();
                            
                            // Show cart summary first
                            if (!WC()->cart->is_empty()) {
                                ?>
                                <div class="billing-details-section">
                                    
                                    <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
                                        
                                        <?php if ($checkout->get_checkout_fields()) : ?>
                                            <?php do_action('woocommerce_checkout_before_customer_details'); ?>
                                            
                                            <div class="customer-details-wrapper">
                                                <div class="billing-fields">
                                                    <?php do_action('woocommerce_checkout_billing'); ?>
                                                </div>
                                                
                                                <div class="shipping-fields">
                                                    <?php do_action('woocommerce_checkout_shipping'); ?>
                                                </div>
                                            </div>
                                            
                                            <?php do_action('woocommerce_checkout_after_customer_details'); ?>
                                        <?php endif; ?>
                                        
                                        <div class="payment-section">
                                            <h3><?php esc_html_e('Payment', 'woocommerce'); ?></h3>
                                            <?php woocommerce_checkout_payment(); ?>
                                        </div>
                                    </form>
                                </div>
                                <div class="order-review-section">
                                    <h3><?php esc_html_e('Order Summary', 'gallery-kitch'); ?></h3>
                                    <table class="shop_table woocommerce-checkout-review-order-table">
                                        <thead>
                                            <tr>
                                                <th class="product-name"><?php esc_html_e('Product', 'woocommerce'); ?></th>
                                                <th class="product-total"><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                                                $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                                if ($_product && $_product->exists() && $cart_item['quantity'] > 0) {
                                                    ?>
                                                    <tr class="cart_item">
                                                        <td class="product-name">
                                                            <?php echo wp_kses_post($_product->get_name()); ?>
                                                            <strong class="product-quantity">× <?php echo $cart_item['quantity']; ?></strong>
                                                        </td>
                                                        <td class="product-total">
                                                            <?php echo WC()->cart->get_product_subtotal($_product, $cart_item['quantity']); ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="cart-subtotal">
                                                <th><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
                                                <td><?php wc_cart_totals_subtotal_html(); ?></td>
                                            </tr>
                                            <?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
                                                <tr class="cart-discount coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
                                                    <th><?php wc_cart_totals_coupon_label($coupon); ?></th>
                                                    <td><?php wc_cart_totals_coupon_html($coupon); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php foreach (WC()->cart->get_fees() as $fee) : ?>
                                                <tr class="fee">
                                                    <th><?php echo esc_html($fee->name); ?></th>
                                                    <td><?php wc_cart_totals_fee_html($fee); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php if (wc_tax_enabled() && !WC()->cart->display_prices_including_tax()) : ?>
                                                <?php foreach (WC()->cart->get_tax_totals() as $code => $tax) : ?>
                                                    <tr class="tax-rate tax-rate-<?php echo esc_attr(sanitize_title($code)); ?>">
                                                        <th><?php echo esc_html($tax->label); ?></th>
                                                        <td><?php echo wp_kses_post($tax->formatted_amount); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <tr class="order-total">
                                                <th><?php esc_html_e('Total', 'woocommerce'); ?></th>
                                                <td><?php wc_cart_totals_order_total_html(); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                
                                <?php
                            } else {
                                echo '<p>' . esc_html__('Your cart is empty. Please add items to proceed to checkout.', 'gallery-kitch') . '</p>';
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <!-- Related Products -->
            <div class="related-products-section">
                <?php woocommerce_output_related_products(); ?>
            </div>
        </div>

    <?php endwhile; ?>
</div>

<?php get_footer('shop'); ?>