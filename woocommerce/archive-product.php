<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * @package Gallery-Kitch
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 */
do_action( 'woocommerce_before_main_content' );
?>

<!-- Add CSS for hidden products -->
<style>
.gallery-kitch-hidden {
    display: none !important;
}

.gallery-kitch-results-count {
    grid-column: 1 / -1;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f8f8;
    border-radius: 8px;
    font-size: 16px;
}

.gallery-kitch-no-results {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
}

.gallery-kitch-no-results-icon {
    font-size: 48px;
    margin-bottom: 20px;
}

.gallery-kitch-no-results-title {
    margin-bottom: 10px;
    color: #333;
}

.gallery-kitch-no-results-text {
    color: #666;
}
</style>

<div class="gallery-kitch-container">
    <!-- Sidebar Filter -->
    <aside class="gallery-kitch-sidebar">
        <div class="gallery-kitch-filter-header">
            <h2 class="gallery-kitch-filter-title">
                <span class="gallery-kitch-filter-icon">⚙</span>
                <?php esc_html_e( 'Filters', 'gallery-kitch' ); ?>
            </h2>
            <button class="gallery-kitch-reset-btn" onclick="resetFilters()">
                <?php esc_html_e( 'Reset All', 'gallery-kitch' ); ?>
            </button>
        </div>

        <!-- Price Range Filter -->
        <div class="gallery-kitch-filter-section">
            <h3 class="gallery-kitch-filter-section-title"><?php esc_html_e( 'Price Range', 'gallery-kitch' ); ?></h3>
            <div class="gallery-kitch-price-range">
                <?php
                // Get min and max prices from all products
                global $wpdb;
                $min_price = floor( $wpdb->get_var( "SELECT MIN(meta_value + 0) FROM {$wpdb->postmeta} WHERE meta_key = '_price'" ) );
                $max_price = ceil( $wpdb->get_var( "SELECT MAX(meta_value + 0) FROM {$wpdb->postmeta} WHERE meta_key = '_price'" ) );
                
                // Set default values if no products found
                $min_price = $min_price ? $min_price : 0;
                $max_price = $max_price ? $max_price : 10000;
                ?>
                <div class="gallery-kitch-price-inputs">
                    <div class="gallery-kitch-price-input-wrapper">
                        <label class="gallery-kitch-price-label"><?php esc_html_e( 'Min', 'gallery-kitch' ); ?></label>
                        <input type="number" class="gallery-kitch-price-input" id="minPrice" value="<?php echo esc_attr( $min_price ); ?>" min="<?php echo esc_attr( $min_price ); ?>" max="<?php echo esc_attr( $max_price ); ?>">
                    </div>
                    <div class="gallery-kitch-price-input-wrapper">
                        <label class="gallery-kitch-price-label"><?php esc_html_e( 'Max', 'gallery-kitch' ); ?></label>
                        <input type="number" class="gallery-kitch-price-input" id="maxPrice" value="<?php echo esc_attr( $max_price ); ?>" min="<?php echo esc_attr( $min_price ); ?>" max="<?php echo esc_attr( $max_price ); ?>">
                    </div>
                </div>
                <div class="gallery-kitch-price-slider">
                    <input type="range" class="gallery-kitch-slider" id="priceSlider" min="<?php echo esc_attr( $min_price ); ?>" max="<?php echo esc_attr( $max_price ); ?>" value="<?php echo esc_attr( $max_price ); ?>">
                </div>
                <div class="gallery-kitch-price-display">
                    <span><?php esc_html_e( 'Range:', 'gallery-kitch' ); ?></span>
                    <span class="gallery-kitch-price-value">
                        <?php echo get_woocommerce_currency_symbol(); ?><?php echo esc_html( number_format( $min_price ) ); ?> - 
                        <?php echo get_woocommerce_currency_symbol(); ?><?php echo esc_html( number_format( $max_price ) ); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Categories Filter -->
        <div class="gallery-kitch-filter-section">
            <h3 class="gallery-kitch-filter-section-title"><?php esc_html_e( 'Categories', 'gallery-kitch' ); ?></h3>
            <div class="gallery-kitch-category-list">
                <?php
                $product_categories = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                    'parent'     => 0,
                ) );

                if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) :
                    foreach ( $product_categories as $category ) :
                        $category_count = $category->count;
                        ?>
                        <div class="gallery-kitch-category-item">
                            <label class="gallery-kitch-checkbox-wrapper">
                                <input type="checkbox" id="cat-<?php echo esc_attr( $category->slug ); ?>" class="gallery-kitch-category-checkbox" data-category="<?php echo esc_attr( $category->slug ); ?>">
                                <div class="gallery-kitch-checkbox-custom"></div>
                                <div class="gallery-kitch-category-label">
                                    <span class="gallery-kitch-category-name"><?php echo esc_html( $category->name ); ?></span>
                                    <span class="gallery-kitch-category-count"><?php echo esc_html( $category_count ); ?></span>
                                </div>
                            </label>
                        </div>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </aside>

    <!-- Product Grid -->
    <main class="gallery-kitch-product-grid">
        <?php
        // Add initial results count
        $total_products = wc_get_loop_prop( 'total' );
        echo '<div class="gallery-kitch-results-count">';
        echo sprintf( esc_html__( 'Showing %s product%s', 'gallery-kitch' ), 
            '<span class="gallery-kitch-results-number">' . esc_html( $total_products ) . '</span>',
            $total_products != 1 ? 's' : ''
        );
        echo '</div>';
        
        if ( woocommerce_product_loop() ) {
            
            // do_action( 'woocommerce_before_shop_loop' );

            // woocommerce_product_loop_start();

            if ( wc_get_loop_prop( 'total' ) ) {
                while ( have_posts() ) {
                    the_post();

                    do_action( 'woocommerce_shop_loop' );

                    // Get product object
                    global $product;
                    
                    // Get product categories
                    $terms = get_the_terms( get_the_ID(), 'product_cat' );
                    $category_slugs = array();
                    if ( $terms && ! is_wp_error( $terms ) ) {
                        foreach ( $terms as $term ) {
                            $category_slugs[] = $term->slug;
                        }
                    }
                    $category_attr = ! empty( $category_slugs ) ? implode( ' ', $category_slugs ) : '';
                    
                    // Get product price
                    $price = $product->get_price();
                    
                    // Get product gallery images
                    $attachment_ids = $product->get_gallery_image_ids();
                    ?>

                    <article class="gallery-kitch-product-card" data-category="<?php echo esc_attr( $category_attr ); ?>" data-price="<?php echo esc_attr( $price ); ?>">
                        <div class="gallery-kitch-product-image-wrapper">
                            <?php
                            // Display badges
                            if ( $product->is_on_sale() ) {
                                echo '<span class="gallery-kitch-badge">' . esc_html__( 'SALE', 'gallery-kitch' ) . '</span>';
                            } elseif ( $product->is_featured() ) {
                                echo '<span class="gallery-kitch-badge">' . esc_html__( 'FEATURED', 'gallery-kitch' ) . '</span>';
                            }
                            
                            // Product image
                            echo wp_kses_post( $product->get_image( 'woocommerce_single', array( 'class' => 'gallery-kitch-product-image' ) ) );
                            ?>
                        </div>

                        <div class="gallery-kitch-product-info">
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="gallery-kitch-product-title">
                                <?php echo esc_html( get_the_title() ); ?>
                            </a>

                            <div class="gallery-kitch-product-price-wrapper">
                                <?php if ( $product->is_on_sale() ) : ?>
                                    <span class="gallery-kitch-product-price"><?php echo wp_kses_post( wc_price( $product->get_sale_price() ) ); ?></span>
                                    <span class="gallery-kitch-product-old-price"><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></span>
                                    <?php if ( $product->get_total_sales() ) : ?>
                                        <span class="gallery-kitch-menu-sold">
                                            <?php echo esc_html( $product->get_total_sales() ); ?>+ sold
                                        </span>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="gallery-kitch-product-price"><?php echo wp_kses_post( wc_price( $product->get_price() ) ); ?></span>
                                <?php endif; ?>
                            </div>

                            <?php
                            $deliver_date = get_post_meta( $product->get_id(), '_delivery_date', true );
                            if ( $deliver_date ) {
                                echo '<div class="gallery-kitch-menu-rating-info">';
                                    echo '<div class="gallery-kitch-deliver-date">🚚 ' . esc_html( $deliver_date ) . '</div>';
                                echo '</div>';
                            }
                            ?>
                            <?php if ( $product->get_average_rating() > 0 ) : ?>
                                <div class="gallery-kitch-seller-badge">
                                <!-- <div class="gallery-kitch-menu-rating"> -->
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
                                        <span class="review-count">(<?php echo esc_html( $count ); ?>)</span>
                                    <?php else : ?>
                                        <span><?php esc_html_e( 'No reviews yet', 'gallery-kitch' ); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <button 
                                class="gallery-kitch-add-btn"
                                data-product-id="<?php the_ID(); ?>"
                                onclick="galleryKitchAddToCart(this, event)"
                                aria-label="Add Replacement Blender Blade to cart">
                                Add Cart
                            </button>
                        </div>
                    </article>

                    <?php
                }
            }

            woocommerce_product_loop_end();

            // do_action( 'woocommerce_after_shop_loop' );
        } else {
            do_action( 'woocommerce_no_products_found' );
        }
        ?>
    </main>
</div>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );