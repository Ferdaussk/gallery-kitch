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

                        <?php if ( ! empty( $attachment_ids ) ) : ?>
                        <div class="gallery-kitch-product-thumbnails">
                            <?php
                            $thumbnail_count = 0;
                            foreach ( $attachment_ids as $attachment_id ) {
                                if ( $thumbnail_count >= 3 ) break;
                                echo wp_get_attachment_image( $attachment_id, 'thumbnail', false, array( 'class' => 'gallery-kitch-product-thumbnail-img' ) );
                                $thumbnail_count++;
                            }
                            ?>
                        </div>
                        <?php endif; ?>

                        <div class="gallery-kitch-product-info">
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="gallery-kitch-product-title">
                                <?php echo esc_html( get_the_title() ); ?>
                            </a>

                            <div class="gallery-kitch-product-price-wrapper">
                                <?php if ( $product->is_on_sale() ) : ?>
                                    <span class="gallery-kitch-product-price"><?php echo wp_kses_post( wc_price( $product->get_sale_price() ) ); ?></span>
                                    <span class="gallery-kitch-product-old-price"><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></span>
                                <?php else : ?>
                                    <span class="gallery-kitch-product-price"><?php echo wp_kses_post( wc_price( $product->get_price() ) ); ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if ( $product->get_average_rating() > 0 ) : ?>
                            <div class="gallery-kitch-product-rating-wrapper">
                                <span class="gallery-kitch-product-rating-text">
                                    <?php echo esc_html( sprintf( __( '★ %s Rating', 'gallery-kitch' ), $product->get_average_rating() ) ); ?>
                                </span>
                            </div>
                            <?php endif; ?>

                            <?php
                            // Get total sales
                            $total_sales = $product->get_total_sales();
                            if ( $total_sales > 0 ) :
                            ?>
                            <div class="gallery-kitch-product-seller-badge">
                                <span class="gallery-kitch-product-seller-icon">⭐</span>
                                <span><?php echo esc_html( sprintf( __( '%s+ sold', 'gallery-kitch' ), number_format( $total_sales ) ) ); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </article>

                    <?php
                }
            }

            woocommerce_product_loop_end();

            do_action( 'woocommerce_after_shop_loop' );
        } else {
            do_action( 'woocommerce_no_products_found' );
        }
        ?>
    </main>
</div>

<script>
    // Price Slider Functionality
    const priceSlider = document.getElementById('priceSlider');
    const minPriceInput = document.getElementById('minPrice');
    const maxPriceInput = document.getElementById('maxPrice');
    const priceDisplay = document.querySelector('.gallery-kitch-price-value');
    const currencySymbol = '<?php echo esc_js( get_woocommerce_currency_symbol() ); ?>';

    // Debounce function for price inputs
    let priceTimeout;
    function debouncedAutoFilter() {
        clearTimeout(priceTimeout);
        priceTimeout = setTimeout(() => {
            autoApplyFilters();
        }, 500);
    }

    function updatePriceDisplay() {
        const min = minPriceInput.value;
        const max = maxPriceInput.value;
        priceDisplay.textContent = `${currencySymbol}${parseInt(min).toLocaleString()} - ${currencySymbol}${parseInt(max).toLocaleString()}`;
        
        // Update slider gradient
        const maxVal = parseInt(priceSlider.max);
        const percentage = (max / maxVal) * 100;
        priceSlider.style.background = `linear-gradient(to right, #2c5f2d 0%, #2c5f2d ${percentage}%, #e5e5e5 ${percentage}%, #e5e5e5 100%)`;
    }

    // Initialize with all products visible
    function initializeProducts() {
        const productCards = document.querySelectorAll('.gallery-kitch-product-card');
        const totalProducts = productCards.length;
        
        // Ensure all products are visible initially
        productCards.forEach(card => {
            card.classList.remove('gallery-kitch-hidden');
        });
        
        // Initialize results count
        updateResultsCount(totalProducts);
    }

    priceSlider.addEventListener('input', function() {
        maxPriceInput.value = this.value;
        updatePriceDisplay();
        debouncedAutoFilter();
    });

    minPriceInput.addEventListener('input', function() {
        updatePriceDisplay();
        debouncedAutoFilter();
    });

    maxPriceInput.addEventListener('input', function() {
        priceSlider.value = this.value;
        updatePriceDisplay();
        debouncedAutoFilter();
    });

    // Auto Apply Filters Function
    function autoApplyFilters() {
        const filters = {
            priceRange: {
                min: parseInt(minPriceInput.value) || 0,
                max: parseInt(maxPriceInput.value) || 10000
            },
            categories: []
        };

        // Collect selected categories
        document.querySelectorAll('.gallery-kitch-category-checkbox:checked').forEach(input => {
            filters.categories.push(input.getAttribute('data-category'));
        });

        // Filter products
        filterProducts(filters);
    }

    // Filter Products Function
    function filterProducts(filters) {
        const productCards = document.querySelectorAll('.gallery-kitch-product-card');
        let visibleCount = 0;

        productCards.forEach(card => {
            const productPrice = parseFloat(card.getAttribute('data-price')) || 0;
            const productCategories = card.getAttribute('data-category').split(' ').filter(cat => cat !== '');

            // Check price range
            const priceMatch = productPrice >= filters.priceRange.min && productPrice <= filters.priceRange.max;

            // Check category
            let categoryMatch = filters.categories.length === 0;
            if (!categoryMatch) {
                categoryMatch = filters.categories.some(cat => productCategories.includes(cat));
            }

            // Show or hide product
            if (priceMatch && categoryMatch) {
                card.classList.remove('gallery-kitch-hidden');
                visibleCount++;
            } else {
                card.classList.add('gallery-kitch-hidden');
            }
        });

        // Update results count
        updateResultsCount(visibleCount);
    }

    // Update Results Count
    function updateResultsCount(count) {
        // Remove existing count/no results
        const existingCount = document.querySelector('.gallery-kitch-results-count');
        const existingNoResults = document.querySelector('.gallery-kitch-no-results');
        if (existingCount) existingCount.remove();
        if (existingNoResults) existingNoResults.remove();

        const productGrid = document.querySelector('.gallery-kitch-product-grid');

        if (count === 0) {
            // Show no results message
            const noResults = document.createElement('div');
            noResults.className = 'gallery-kitch-no-results';
            noResults.innerHTML = `
                <div class="gallery-kitch-no-results-icon">🔍</div>
                <h3 class="gallery-kitch-no-results-title"><?php esc_html_e( 'No Products Found', 'gallery-kitch' ); ?></h3>
                <p class="gallery-kitch-no-results-text"><?php esc_html_e( 'Try adjusting your filters to see more results', 'gallery-kitch' ); ?></p>
            `;
            productGrid.insertBefore(noResults, productGrid.firstChild);
        } else {
            // Show results count
            const resultsCount = document.createElement('div');
            resultsCount.className = 'gallery-kitch-results-count';
            resultsCount.innerHTML = `<?php esc_html_e( 'Showing', 'gallery-kitch' ); ?> <span class="gallery-kitch-results-number">${count}</span> <?php esc_html_e( 'product', 'gallery-kitch' ); ?>${count !== 1 ? 's' : ''}`;
            productGrid.insertBefore(resultsCount, productGrid.firstChild);
        }
    }

    // Reset Filters Function
    function resetFilters() {
        const minVal = parseInt(priceSlider.min);
        const maxVal = parseInt(priceSlider.max);
        
        minPriceInput.value = minVal;
        maxPriceInput.value = maxVal;
        priceSlider.value = maxVal;
        updatePriceDisplay();

        // Uncheck all checkboxes
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.checked = false;
        });

        // Show all products again
        initializeProducts();
    }

    // Initialize auto-filters
    function initAutoFilters() {
        document.querySelectorAll('.gallery-kitch-category-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', autoApplyFilters);
        });
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updatePriceDisplay();
        initAutoFilters();
        initializeProducts(); // This ensures all products show on load
    });
</script>

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );