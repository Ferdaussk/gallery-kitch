<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>

<div class="gallery-kitch-single-product">
    <div class="gallery-kitch-product-breadcrumb">
        <?php
        /**
         * Hook: woocommerce_before_main_content.
         *
         * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
         * @hooked woocommerce_breadcrumb - 20
         * @hooked WC_Structured_Data::generate_website_data() - 30
         */
        do_action( 'woocommerce_before_main_content' );
        ?>
    </div>

    <div class="gallery-kitch-product-container">
        <div class="gallery-kitch-product-main">
            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>

                <div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
                    
                    <!-- Product Gallery -->
                    <div class="gallery-kitch-product-gallery">
                        <?php
                        /**
                         * Hook: woocommerce_before_single_product_summary.
                         *
                         * @hooked woocommerce_show_product_sale_flash - 10
                         * @hooked woocommerce_show_product_images - 20
                         */
                        do_action( 'woocommerce_before_single_product_summary' );
                        ?>
                    </div>

                    <!-- Product Summary -->
                    <div class="gallery-kitch-product-summary">
                        <div class="gallery-kitch-product-header">
                            <?php
                            /**
                             * Hook: woocommerce_single_product_summary.
                             *
                             * @hooked woocommerce_template_single_title - 5
                             * @hooked woocommerce_template_single_rating - 10
                             * @hooked woocommerce_template_single_price - 10
                             * @hooked woocommerce_template_single_excerpt - 20
                             * @hooked woocommerce_template_single_add_to_cart - 30
                             * @hooked woocommerce_template_single_meta - 40
                             * @hooked woocommerce_template_single_sharing - 50
                             * @hooked WC_Structured_Data::generate_product_data() - 60
                             */
                            do_action( 'woocommerce_single_product_summary' );
                            ?>
                        </div>

                        <!-- Custom Product Badges -->
                        <div class="gallery-kitch-product-badges">
                            <?php if ( $product->is_on_sale() ) : ?>
                                <span class="gallery-kitch-badge-sale">SALE</span>
                            <?php endif; ?>
                            
                            <?php if ( $product->is_featured() ) : ?>
                                <span class="gallery-kitch-badge-featured">FEATURED</span>
                            <?php endif; ?>
                            
                            <?php if ( $product->get_stock_status() === 'onbackorder' ) : ?>
                                <span class="gallery-kitch-badge-preorder">PRE-ORDER</span>
                            <?php elseif ( $product->get_stock_quantity() < 10 && $product->get_stock_quantity() > 0 ) : ?>
                                <span class="gallery-kitch-badge-lowstock">LOW STOCK</span>
                            <?php endif; ?>
                            
                            <?php if ( $product->is_downloadable() ) : ?>
                                <span class="gallery-kitch-badge-digital">INSTANT DOWNLOAD</span>
                            <?php endif; ?>
                        </div>

                        <!-- Product Actions -->
                        <div class="gallery-kitch-product-actions">
                            <div class="gallery-kitch-action-wishlist">
                                <button class="gallery-kitch-wishlist-btn" onclick="galleryKitchAddToWishlist(<?php echo get_the_ID(); ?>)">
                                    <span class="gallery-kitch-wishlist-icon">♥</span>
                                    Add to Wishlist
                                </button>
                            </div>
                            
                            <div class="gallery-kitch-action-share">
                                <button class="gallery-kitch-share-btn" onclick="galleryKitchShareProduct()">
                                    <span class="gallery-kitch-share-icon">↷</span>
                                    Share
                                </button>
                            </div>
                        </div>

                        <!-- Product Highlights -->
                        <div class="gallery-kitch-product-highlights">
                            <div class="gallery-kitch-highlight-item">
                                <span class="gallery-kitch-highlight-icon">✓</span>
                                <span class="gallery-kitch-highlight-text">Fresh Ingredients Daily</span>
                            </div>
                            <div class="gallery-kitch-highlight-item">
                                <span class="gallery-kitch-highlight-icon">🚚</span>
                                <span class="gallery-kitch-highlight-text">Free Delivery over $50</span>
                            </div>
                            <div class="gallery-kitch-highlight-item">
                                <span class="gallery-kitch-highlight-icon">⭐</span>
                                <span class="gallery-kitch-highlight-text">Premium Quality Guaranteed</span>
                            </div>
                            <div class="gallery-kitch-highlight-item">
                                <span class="gallery-kitch-highlight-icon">🔄</span>
                                <span class="gallery-kitch-highlight-text">Easy Returns within 30 Days</span>
                            </div>
                        </div>

                        <!-- Product Tabs -->
                        <div class="gallery-kitch-product-tabs">
                            <?php
                            /**
                             * Hook: woocommerce_after_single_product_summary.
                             *
                             * @hooked woocommerce_output_product_data_tabs - 10
                             * @hooked woocommerce_upsell_display - 15
                             * @hooked woocommerce_output_related_products - 20
                             */
                            do_action( 'woocommerce_after_single_product_summary' );
                            ?>
                        </div>
                    </div>
                </div>

            <?php endwhile; // end of the loop. ?>
        </div>

        <!-- Product Sidebar -->
        <div class="gallery-kitch-product-sidebar">
            <!-- Chef's Recommendation -->
            <div class="gallery-kitch-chef-recommendation">
                <h3 class="gallery-kitch-chef-title">
                    <span class="gallery-kitch-chef-icon">👨‍🍳</span>
                    Chef's Recommendation
                </h3>
                <p class="gallery-kitch-chef-text">
                    This exquisite dish is prepared by our master chefs using the finest seasonal ingredients.
                </p>
                <div class="gallery-kitch-chef-rating">
                    <span class="gallery-kitch-chef-stars">★★★★★</span>
                    <span class="gallery-kitch-chef-score">4.9/5</span>
                </div>
            </div>

            <!-- Preparation Time -->
            <div class="gallery-kitch-preparation-info">
                <h4 class="gallery-kitch-prep-title">Preparation Info</h4>
                <div class="gallery-kitch-prep-details">
                    <div class="gallery-kitch-prep-item">
                        <span class="gallery-kitch-prep-label">Prep Time</span>
                        <span class="gallery-kitch-prep-value">15-20 mins</span>
                    </div>
                    <div class="gallery-kitch-prep-item">
                        <span class="gallery-kitch-prep-label">Cooking Time</span>
                        <span class="gallery-kitch-prep-value">25-30 mins</span>
                    </div>
                    <div class="gallery-kitch-prep-item">
                        <span class="gallery-kitch-prep-label">Difficulty</span>
                        <span class="gallery-kitch-prep-value">Intermediate</span>
                    </div>
                    <div class="gallery-kitch-prep-item">
                        <span class="gallery-kitch-prep-label">Serves</span>
                        <span class="gallery-kitch-prep-value">2-4 People</span>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div class="gallery-kitch-sidebar-products">
                <h3 class="gallery-kitch-sidebar-title">You May Also Like</h3>
                <?php
                // Get related products
                $related_products = wc_get_related_products( $product->get_id(), 2 );
                
                if ( ! empty( $related_products ) ) :
                    foreach ( $related_products as $related_product_id ) :
                        $related_product = wc_get_product( $related_product_id );
                        if ( $related_product ) :
                ?>
                    <div class="gallery-kitch-sidebar-product">
                        <a href="<?php echo esc_url( $related_product->get_permalink() ); ?>" class="gallery-kitch-sidebar-product-link">
                            <div class="gallery-kitch-sidebar-product-image">
                                <?php echo $related_product->get_image( 'thumbnail' ); ?>
                            </div>
                            <div class="gallery-kitch-sidebar-product-info">
                                <h4 class="gallery-kitch-sidebar-product-title">
                                    <?php echo esc_html( $related_product->get_name() ); ?>
                                </h4>
                                <div class="gallery-kitch-sidebar-product-price">
                                    <?php echo $related_product->get_price_html(); ?>
                                </div>
                                <div class="gallery-kitch-sidebar-product-rating">
                                    <?php echo wc_get_rating_html( $related_product->get_average_rating() ); ?>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php
                        endif;
                    endforeach;
                endif;
                ?>
            </div>

            <!-- Store Info -->
            <div class="gallery-kitch-store-info">
                <h4 class="gallery-kitch-store-title">Store Information</h4>
                <div class="gallery-kitch-store-details">
                    <div class="gallery-kitch-store-item">
                        <span class="gallery-kitch-store-icon">🛒</span>
                        <span class="gallery-kitch-store-text">Order before 3PM for same-day dispatch</span>
                    </div>
                    <div class="gallery-kitch-store-item">
                        <span class="gallery-kitch-store-icon">📞</span>
                        <span class="gallery-kitch-store-text">Need help? Call (555) 123-4567</span>
                    </div>
                    <div class="gallery-kitch-store-item">
                        <span class="gallery-kitch-store-icon">📧</span>
                        <span class="gallery-kitch-store-text">Email: support@gallerykitch.com</span>
                    </div>
                    <div class="gallery-kitch-store-item">
                        <span class="gallery-kitch-store-icon">📍</span>
                        <span class="gallery-kitch-store-text">Free delivery in Manhattan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recently Viewed -->
    <div class="gallery-kitch-recently-viewed">
        <h2 class="gallery-kitch-recent-title">Recently Viewed</h2>
        <div class="gallery-kitch-recent-products">
            <?php
            // Display recently viewed products
            $viewed_products = ! empty( $_COOKIE['woocommerce_recently_viewed'] ) ? 
                (array) explode( '|', $_COOKIE['woocommerce_recently_viewed'] ) : array();
            
            $viewed_products = array_reverse( array_filter( array_map( 'absint', $viewed_products ) ) );
            $viewed_products = array_slice( $viewed_products, 0, 4 ); // Show 4 products
            
            if ( ! empty( $viewed_products ) ) :
                foreach ( $viewed_products as $viewed_product_id ) :
                    if ( $viewed_product_id === $product->get_id() ) continue; // Skip current product
                    
                    $viewed_product = wc_get_product( $viewed_product_id );
                    if ( $viewed_product && $viewed_product->is_visible() ) :
            ?>
                <div class="gallery-kitch-recent-product">
                    <a href="<?php echo esc_url( $viewed_product->get_permalink() ); ?>" class="gallery-kitch-recent-product-link">
                        <div class="gallery-kitch-recent-product-image">
                            <?php echo $viewed_product->get_image( 'woocommerce_thumbnail' ); ?>
                        </div>
                        <div class="gallery-kitch-recent-product-info">
                            <h3 class="gallery-kitch-recent-product-title">
                                <?php echo esc_html( $viewed_product->get_name() ); ?>
                            </h3>
                            <div class="gallery-kitch-recent-product-price">
                                <?php echo $viewed_product->get_price_html(); ?>
                            </div>
                            <button class="gallery-kitch-recent-add-btn" 
                                    onclick="event.preventDefault(); galleryKitchAddToCartFromRecent(<?php echo $viewed_product_id; ?>)">
                                Add to Cart
                            </button>
                        </div>
                    </a>
                </div>
            <?php
                    endif;
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>

<?php get_footer( 'shop' ); ?>

<style>
/* GalleryKitch Single Product Styles */
.gallery-kitch-single-product {
    max-width: 1400px;
    margin: 0 auto;
    padding: 30px 20px;
    background: #fff;
}

.gallery-kitch-product-breadcrumb {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e5e5;
}

.gallery-kitch-product-breadcrumb .woocommerce-breadcrumb {
    color: #666;
    font-size: 14px;
}

.gallery-kitch-product-breadcrumb .woocommerce-breadcrumb a {
    color: #2c5f2d;
    text-decoration: none;
    transition: color 0.3s;
}

.gallery-kitch-product-breadcrumb .woocommerce-breadcrumb a:hover {
    color: #8b4513;
    text-decoration: underline;
}

.gallery-kitch-product-container {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 40px;
    margin-bottom: 60px;
}

/* Product Gallery */
.gallery-kitch-product-gallery {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 30px;
}

.gallery-kitch-product-gallery .woocommerce-product-gallery {
    position: relative;
}

/* Product Summary */
.gallery-kitch-product-summary {
    padding: 0 20px;
}

.gallery-kitch-product-header {
    margin-bottom: 25px;
}

.gallery-kitch-product-header .product_title {
    color: #2c5f2d;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.3;
}

.gallery-kitch-product-header .woocommerce-product-rating {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.gallery-kitch-product-header .star-rating {
    color: #fbbf24;
    font-size: 18px;
}

.gallery-kitch-product-header .woocommerce-review-link {
    color: #666;
    font-size: 14px;
    text-decoration: none;
}

.gallery-kitch-product-header .woocommerce-review-link:hover {
    color: #2c5f2d;
}

.gallery-kitch-product-header .price {
    font-size: 28px;
    font-weight: 700;
    color: #dc2626;
    margin-bottom: 20px;
}

.gallery-kitch-product-header .price del {
    font-size: 20px;
    color: #999;
    margin-right: 10px;
}

.gallery-kitch-product-header .price ins {
    text-decoration: none;
}

.gallery-kitch-product-header .woocommerce-product-details__short-description {
    color: #666;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 25px;
}

/* Custom Product Badges */
.gallery-kitch-product-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.gallery-kitch-badge-sale,
.gallery-kitch-badge-featured,
.gallery-kitch-badge-preorder,
.gallery-kitch-badge-lowstock,
.gallery-kitch-badge-digital {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.gallery-kitch-badge-sale {
    background: #dc2626;
    color: #fff;
}

.gallery-kitch-badge-featured {
    background: #2c5f2d;
    color: #fff;
}

.gallery-kitch-badge-preorder {
    background: #6366f1;
    color: #fff;
}

.gallery-kitch-badge-lowstock {
    background: #f59e0b;
    color: #fff;
}

.gallery-kitch-badge-digital {
    background: #8b5cf6;
    color: #fff;
}

/* Add to Cart Form */
.gallery-kitch-product-header form.cart {
    margin-bottom: 25px;
}

.gallery-kitch-product-header .quantity {
    display: flex;
    align-items: center;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    overflow: hidden;
    margin-right: 15px;
}

.gallery-kitch-product-header .qty {
    width: 70px;
    height: 50px;
    border: none;
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.gallery-kitch-product-header .minus,
.gallery-kitch-product-header .plus {
    width: 50px;
    height: 50px;
    background: #f8f7f4;
    border: none;
    cursor: pointer;
    font-size: 24px;
    font-weight: 600;
    color: #666;
    transition: all 0.3s;
}

.gallery-kitch-product-header .minus:hover,
.gallery-kitch-product-header .plus:hover {
    background: #2c5f2d;
    color: #fff;
}

.gallery-kitch-product-header button.single_add_to_cart_button {
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 15px 40px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

.gallery-kitch-product-header button.single_add_to_cart_button:hover {
    background: #1e4620;
}

.gallery-kitch-product-header .product_meta {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
    font-size: 14px;
    color: #666;
}

/* Product Actions */
.gallery-kitch-product-actions {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

.gallery-kitch-wishlist-btn,
.gallery-kitch-share-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    transition: all 0.3s;
}

.gallery-kitch-wishlist-btn:hover {
    border-color: #dc2626;
    color: #dc2626;
}

.gallery-kitch-share-btn:hover {
    border-color: #2c5f2d;
    color: #2c5f2d;
}

/* Product Highlights */
.gallery-kitch-product-highlights {
    background: #f8f7f4;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 30px;
}

.gallery-kitch-highlight-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}

.gallery-kitch-highlight-item:last-child {
    margin-bottom: 0;
}

.gallery-kitch-highlight-icon {
    font-size: 18px;
    color: #2c5f2d;
}

.gallery-kitch-highlight-text {
    color: #333;
    font-size: 14px;
    font-weight: 500;
}

/* Product Tabs */
.gallery-kitch-product-tabs .woocommerce-tabs {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    overflow: hidden;
}

.gallery-kitch-product-tabs .wc-tabs {
    display: flex;
    background: #f8f7f4;
    border-bottom: 1px solid #e5e5e5;
    margin: 0;
    padding: 0;
    list-style: none;
}

.gallery-kitch-product-tabs .wc-tabs li {
    flex: 1;
}

.gallery-kitch-product-tabs .wc-tabs li a {
    display: block;
    padding: 20px;
    text-align: center;
    color: #666;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    border-bottom: 3px solid transparent;
}

.gallery-kitch-product-tabs .wc-tabs li.active a {
    color: #2c5f2d;
    border-bottom-color: #2c5f2d;
    background: #fff;
}

.gallery-kitch-product-tabs .woocommerce-Tabs-panel {
    padding: 30px;
}

.gallery-kitch-product-tabs .woocommerce-Tabs-panel h2 {
    color: #2c5f2d;
    font-size: 24px;
    margin-bottom: 20px;
}

.gallery-kitch-product-tabs .woocommerce-Tabs-panel p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

/* Product Sidebar */
.gallery-kitch-product-sidebar {
    position: sticky;
    top: 100px;
    height: fit-content;
}

.gallery-kitch-chef-recommendation {
    background: #2c5f2d;
    color: #fff;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
}

.gallery-kitch-chef-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 20px;
    margin-bottom: 15px;
}

.gallery-kitch-chef-icon {
    font-size: 24px;
}

.gallery-kitch-chef-text {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 15px;
    opacity: 0.9;
}

.gallery-kitch-chef-rating {
    display: flex;
    align-items: center;
    gap: 10px;
}

.gallery-kitch-chef-stars {
    color: #fbbf24;
    font-size: 18px;
}

.gallery-kitch-chef-score {
    font-weight: 600;
}

/* Preparation Info */
.gallery-kitch-preparation-info {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
}

.gallery-kitch-prep-title {
    color: #2c5f2d;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e5e5e5;
}

.gallery-kitch-prep-details {
    display: grid;
    gap: 12px;
}

.gallery-kitch-prep-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.gallery-kitch-prep-item:last-child {
    border-bottom: none;
}

.gallery-kitch-prep-label {
    color: #666;
    font-size: 14px;
}

.gallery-kitch-prep-value {
    color: #333;
    font-weight: 600;
}

/* Sidebar Products */
.gallery-kitch-sidebar-products {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
}

.gallery-kitch-sidebar-title {
    color: #2c5f2d;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e5e5e5;
}

.gallery-kitch-sidebar-product {
    margin-bottom: 20px;
}

.gallery-kitch-sidebar-product:last-child {
    margin-bottom: 0;
}

.gallery-kitch-sidebar-product-link {
    display: flex;
    gap: 15px;
    text-decoration: none;
    transition: transform 0.3s;
}

.gallery-kitch-sidebar-product-link:hover {
    transform: translateX(5px);
}

.gallery-kitch-sidebar-product-image {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.gallery-kitch-sidebar-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-kitch-sidebar-product-info {
    flex: 1;
}

.gallery-kitch-sidebar-product-title {
    color: #333;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
    line-height: 1.3;
}

.gallery-kitch-sidebar-product-price {
    color: #dc2626;
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 5px;
}

.gallery-kitch-sidebar-product-rating .star-rating {
    font-size: 12px;
    color: #fbbf24;
}

/* Store Info */
.gallery-kitch-store-info {
    background: #f8f7f4;
    border-radius: 12px;
    padding: 25px;
}

.gallery-kitch-store-title {
    color: #2c5f2d;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
}

.gallery-kitch-store-details {
    display: grid;
    gap: 15px;
}

.gallery-kitch-store-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.gallery-kitch-store-icon {
    font-size: 18px;
    color: #8b4513;
    flex-shrink: 0;
}

.gallery-kitch-store-text {
    color: #666;
    font-size: 14px;
    line-height: 1.4;
}

/* Recently Viewed */
.gallery-kitch-recently-viewed {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #e5e5e5;
}

.gallery-kitch-recent-title {
    color: #2c5f2d;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
}

.gallery-kitch-recent-products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.gallery-kitch-recent-product {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.gallery-kitch-recent-product:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.gallery-kitch-recent-product-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.gallery-kitch-recent-product-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
}

.gallery-kitch-recent-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.gallery-kitch-recent-product:hover .gallery-kitch-recent-product-image img {
    transform: scale(1.05);
}

.gallery-kitch-recent-product-info {
    padding: 20px;
}

.gallery-kitch-recent-product-title {
    color: #333;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.3;
    height: 42px;
    overflow: hidden;
}

.gallery-kitch-recent-product-price {
    color: #dc2626;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 15px;
}

.gallery-kitch-recent-add-btn {
    width: 100%;
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

.gallery-kitch-recent-add-btn:hover {
    background: #1e4620;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .gallery-kitch-product-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .gallery-kitch-product-sidebar {
        position: static;
        order: -1;
    }
    
    .gallery-kitch-recent-products {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .gallery-kitch-single-product {
        padding: 20px 15px;
    }
    
    .gallery-kitch-product-header .product_title {
        font-size: 28px;
    }
    
    .gallery-kitch-product-header .price {
        font-size: 24px;
    }
    
    .gallery-kitch-product-actions {
        flex-direction: column;
    }
    
    .gallery-kitch-wishlist-btn,
    .gallery-kitch-share-btn {
        width: 100%;
        justify-content: center;
    }
    
    .gallery-kitch-product-header .quantity {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .gallery-kitch-product-header form.cart {
        display: flex;
        flex-direction: column;
    }
    
    .gallery-kitch-product-header button.single_add_to_cart_button {
        width: 100%;
    }
    
    .gallery-kitch-recent-products {
        grid-template-columns: 1fr;
    }
    
    .gallery-kitch-recent-title {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .gallery-kitch-product-header .product_title {
        font-size: 24px;
    }
    
    .gallery-kitch-product-header .price {
        font-size: 22px;
    }
    
    .gallery-kitch-product-tabs .wc-tabs {
        flex-direction: column;
    }
    
    .gallery-kitch-product-tabs .wc-tabs li a {
        padding: 15px;
        border-bottom: 1px solid #e5e5e5;
        border-right: none;
    }
    
    .gallery-kitch-product-tabs .wc-tabs li.active a {
        border-bottom-color: #2c5f2d;
        border-right: none;
    }
    
    .gallery-kitch-product-tabs .woocommerce-Tabs-panel {
        padding: 20px;
    }
    
    .gallery-kitch-chef-recommendation,
    .gallery-kitch-preparation-info,
    .gallery-kitch-sidebar-products,
    .gallery-kitch-store-info {
        padding: 20px;
    }
}

/* Custom Gallery Styles */
.gallery-kitch-product-gallery .flex-viewport {
    border-radius: 8px;
    overflow: hidden;
}

.gallery-kitch-product-gallery .flex-control-thumbs {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    padding: 0;
    list-style: none;
}

.gallery-kitch-product-gallery .flex-control-thumbs li {
    flex: 1;
    cursor: pointer;
}

.gallery-kitch-product-gallery .flex-control-thumbs img {
    width: 100%;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid transparent;
    transition: border-color 0.3s;
}

.gallery-kitch-product-gallery .flex-control-thumbs img.flex-active {
    border-color: #2c5f2d;
}

/* Review Form */
.woocommerce-Reviews .comment-form-rating label {
    display: block;
    margin-bottom: 10px;
    color: #333;
    font-weight: 600;
}

.woocommerce-Reviews .stars {
    display: flex;
    gap: 5px;
}

.woocommerce-Reviews .stars a {
    color: #fbbf24;
    font-size: 20px;
    text-decoration: none;
}

.woocommerce-Reviews .comment-form-comment label {
    display: block;
    margin-bottom: 10px;
    color: #333;
    font-weight: 600;
}

.woocommerce-Reviews textarea {
    width: 100%;
    padding: 15px;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.woocommerce-Reviews textarea:focus {
    outline: none;
    border-color: #2c5f2d;
}

/* Related Products */
.related.products {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #e5e5e5;
}

.related.products > h2 {
    color: #2c5f2d;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
}

.related.products ul.products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.related.products ul.products li.product {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    margin: 0;
}

.related.products ul.products li.product:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.related.products ul.products li.product a {
    text-decoration: none;
    color: inherit;
}

.related.products ul.products li.product img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.related.products ul.products li.product .woocommerce-loop-product__title {
    color: #333;
    font-size: 16px;
    font-weight: 600;
    margin: 15px 15px 10px;
    line-height: 1.3;
}

.related.products ul.products li.product .price {
    color: #dc2626;
    font-size: 18px;
    font-weight: 700;
    margin: 0 15px 15px;
}

.related.products ul.products li.product .button {
    display: block;
    background: #2c5f2d;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px;
    margin: 0 15px 15px;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: background 0.3s;
}

.related.products ul.products li.product .button:hover {
    background: #1e4620;
}

@media (max-width: 1200px) {
    .related.products ul.products {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .related.products ul.products {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function galleryKitchAddToWishlist(productId) {
    const wishlistBtn = document.querySelector('.gallery-kitch-wishlist-btn');
    const originalText = wishlistBtn.innerHTML;
    
    // Show loading state
    wishlistBtn.innerHTML = '<span class="gallery-kitch-loading-icon">⏳</span> Adding...';
    wishlistBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        wishlistBtn.innerHTML = '<span class="gallery-kitch-success-icon">✓</span> Added to Wishlist';
        wishlistBtn.style.borderColor = '#dc2626';
        wishlistBtn.style.color = '#dc2626';
        
        // Reset after 2 seconds
        setTimeout(() => {
            wishlistBtn.innerHTML = originalText;
            wishlistBtn.style.borderColor = '';
            wishlistBtn.style.color = '';
            wishlistBtn.disabled = false;
        }, 2000);
        
        // Show notification
        galleryKitchShowNotification('Product added to your wishlist!');
    }, 1000);
}

function galleryKitchShareProduct() {
    const productTitle = document.querySelector('.product_title').textContent;
    const productUrl = window.location.href;
    
    if (navigator.share) {
        // Use Web Share API if available
        navigator.share({
            title: productTitle,
            text: 'Check out this amazing product from GalleryKitch!',
            url: productUrl,
        });
    } else {
        // Fallback to copying to clipboard
        navigator.clipboard.writeText(productUrl).then(() => {
            galleryKitchShowNotification('Link copied to clipboard!');
        });
    }
}

function galleryKitchAddToCartFromRecent(productId) {
    // Get product data
    const productElement = document.querySelector(`.gallery-kitch-recent-product a[href*="${productId}"]`);
    if (!productElement) return;
    
    const productTitle = productElement.querySelector('.gallery-kitch-recent-product-title').textContent;
    const productPrice = productElement.querySelector('.gallery-kitch-recent-product-price').textContent;
    
    // Show loading on button
    const addBtn = productElement.querySelector('.gallery-kitch-recent-add-btn');
    const originalText = addBtn.textContent;
    addBtn.textContent = 'Adding...';
    addBtn.disabled = true;
    
    // Simulate adding to cart (in real implementation, use AJAX)
    setTimeout(() => {
        addBtn.textContent = '✓ Added';
        addBtn.style.background = '#16a34a';
        
        // Reset after 2 seconds
        setTimeout(() => {
            addBtn.textContent = originalText;
            addBtn.style.background = '';
            addBtn.disabled = false;
        }, 2000);
        
        // Show notification
        galleryKitchShowNotification(`${productTitle} added to cart!`);
        
        // Update cart count
        updateCartCount();
    }, 1000);
}

function galleryKitchShowNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'gallery-kitch-notification';
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: #2c5f2d;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: galleryKitchSlideIn 0.3s ease;
    `;
    
    // Add animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes galleryKitchSlideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes galleryKitchSlideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.gallery-kitch-notification');
    existingNotifications.forEach(n => n.remove());
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'galleryKitchSlideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function updateCartCount() {
    // This function would update the cart count in the header
    // In a real implementation, this would make an AJAX call to get the updated cart count
    const cartButton = document.getElementById('galleryKitchCartButton');
    if (cartButton) {
        const currentCount = parseInt(cartButton.textContent.match(/\d+/)) || 0;
        cartButton.textContent = `Cart (${currentCount + 1})`;
    }
}

// Initialize product gallery zoom
document.addEventListener('DOMContentLoaded', function() {
    // Initialize image zoom if available
    if (typeof jQuery !== 'undefined' && jQuery.fn.zoom) {
        jQuery('.woocommerce-product-gallery__image a').zoom();
    }
    
    // Smooth scroll to tabs
    const tabLinks = document.querySelectorAll('.wc-tabs a');
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});

// Product quantity validation
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.querySelector('.qty');
    if (quantityInput) {
        quantityInput.addEventListener('change', function() {
            const max = this.getAttribute('max');
            const min = this.getAttribute('min');
            const value = parseInt(this.value);
            
            if (max && value > parseInt(max)) {
                this.value = max;
                galleryKitchShowNotification(`Maximum quantity is ${max}`);
            }
            
            if (min && value < parseInt(min)) {
                this.value = min;
                galleryKitchShowNotification(`Minimum quantity is ${min}`);
            }
        });
    }
});
</script>