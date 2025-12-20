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
                        'delimiter' => '/ ',
                        'wrap_before' => '<nav class="woocommerce-breadcrumb">',
                        'wrap_after' => '</nav>',
                        'before' => '',
                        'after' => '',
                        'home' => _x('Home', 'breadcrumb', 'gallerykitch'),
                    ));
                }
                ?>
            </div>

            <div class="product-main-content">
                <!-- Left Side: Gallery Thumbnails + Main Image -->
                <div class="product-images-section">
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

                    <?php
                    $deliver_date = get_post_meta( $product->get_id(), '_delivery_date', true );
                    if ( $deliver_date ) {
                        echo '<div class="gallery-kitch-menu-rating-info gallery-kitch-date-single-delivery">';
                            echo '<div class="gallery-kitch-deliver-date">🚚 ' . esc_html( $deliver_date ) . '</div>';
                        echo '</div>';
                    }
                    ?>
                    <?php if ( $product->get_average_rating() > 0 ) : ?>
                        <div class="gallery-kitch-seller-badge">
                            <?php
                            $average = $product->get_average_rating();
                            $count   = $product->get_review_count();
                            ?>

                            <?php if ( $count > 0 ) : ?>
                                <div class="custom-star-rating">
                                    <?php
                                    for ( $i = 1; $i <= 5; $i++ ) {
                                        if ( $average >= $i ) {
                                            echo '<span class="star full">&#9733;</span>';
                                        } elseif ( $average > $i - 1 ) {
                                            echo '<span class="star half">&#9733;</span>';
                                        } else {
                                            echo '<span class="star empty">&#9733;</span>';
                                        }
                                    }
                                    ?>
                                </div>
                                | 
                                <span class="rating-number"><?php echo esc_html( number_format( $average, 1 ) ); ?></span>
                                <span class="review-count">(<?php echo esc_html( $count ); ?>) </span> 
                                    <?php if ( $product->get_total_sales() ) : ?>
                                        <span class="gallery-kitch-single-page-sold">
                                            <?php echo esc_html( $product->get_total_sales() ); ?>+ sold
                                        </span>
                                    <?php endif; ?>
                            <?php else : ?>
                                <span><?php esc_html_e( 'No reviews yet', 'gallery-kitch' ); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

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
                                <strong><?php esc_html_e('SKU:', 'gallerykitch'); ?></strong> 
                                <span class="sku"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'gallerykitch'); ?></span>
                            </span>
                        <?php endif; ?>

                        <?php echo wc_get_product_category_list($product->get_id(), ', ', '<span class="posted_in"><strong>' . _n('Category:', 'Categories:', count($product->get_category_ids()), 'gallerykitch') . '</strong> ', '</span>'); ?>

                        <?php echo wc_get_product_tag_list($product->get_id(), ', ', '<span class="tagged_as"><strong>' . _n('Tag:', 'Tags:', count($product->get_tag_ids()), 'gallerykitch') . '</strong> ', '</span>'); ?>
                    </div>
                </div>
            </div>

            <!-- Checkout Section -->
            <div class="checkout-section-wrapper">
                <h2 class="checkout-title">
                    <?php esc_html_e( 'Checkout', 'gallery-kitch' ); ?>
                </h2>

                <div class="checkout-container">

                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>

                        <?php if ( ! WC()->cart->is_empty() ) : ?>

                            <?php
                            if ( ! defined( 'WOOCOMMERCE_CHECKOUT' ) ) {
                                define( 'WOOCOMMERCE_CHECKOUT', true );
                            }

                            $checkout = WC()->checkout();
                            ?>

                            <form name="checkout"
                                method="post"
                                class="checkout woocommerce-checkout two-column-checkout"
                                action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
                                enctype="multipart/form-data">

                                <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

                                <div class="checkout-columns">

                                    <!-- LEFT COLUMN : CUSTOMER DETAILS -->
                                    <div class="checkout-left">

                                        <?php if ( $checkout->get_checkout_fields() ) : ?>

                                            <div class="billing-fields">
                                                <h3><?php esc_html_e( 'Billing Details', 'gallery-kitch' ); ?></h3>
                                                <?php do_action( 'woocommerce_checkout_billing' ); ?>
                                            </div>

                                            <div class="shipping-fields">
                                                <h3><?php esc_html_e( 'Shipping Details', 'gallery-kitch' ); ?></h3>
                                                <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                    <!-- RIGHT COLUMN : ORDER REVIEW -->
                                    <div class="checkout-right">

                                        <h3><?php esc_html_e( 'Your Order', 'gallery-kitch' ); ?></h3>

                                        <?php
                                        /**
                                         * Renders:
                                         * - Order review table
                                         * - Payment methods
                                         * - Place order button
                                         * - Handles validation & redirect
                                         */
                                        do_action( 'woocommerce_checkout_order_review' );
                                        ?>

                                    </div>

                                </div>

                                <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

                            </form>

                        <?php else : ?>

                            <p class="cart-empty-message">
                                <?php esc_html_e(
                                    'Your cart is empty. Please add products before checkout.',
                                    'gallery-kitch'
                                ); ?>
                            </p>

                        <?php endif; ?>

                    <?php else : ?>

                        <p>
                            <?php esc_html_e(
                                'WooCommerce is not active. Please activate WooCommerce.',
                                'gallery-kitch'
                            ); ?>
                        </p>

                    <?php endif; ?>

                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs-section">
                <?php woocommerce_output_product_data_tabs(); ?>
            </div>

            <!-- Related Products -->
            <div class="related-products-section">
                <?php woocommerce_output_related_products(); ?>
            </div>
        </div>

    <?php endwhile; ?>
</div>

<?php get_footer('shop'); ?>