<?php
/**
 * 
 * Front Page template for the GalleryKitch theme.
 * @package GalleryKitch
 * 
 */

get_header();

?>
    <div class="gallery-kitch-hero">
        <div class="gallery-kitch-hero-content">
            <h1>Welcome to GalleryKitch</h1>
            <h2>WHERE CULINARY ART<br>MEETS FINE DINING</h2>
            <p>Experience exquisite flavors crafted by master chefs in an elegant atmosphere</p>
            <button class="gallery-kitch-hero-btn" onclick="galleryKitchSmoothScroll('menu')">EXPLORE MENU →</button>
        </div>
    </div>

    <div class="gallery-kitch-features-bar">
        <div class="gallery-kitch-features-content">
            <div class="gallery-kitch-feature-item">✓ Fresh Ingredients Daily</div>
            <div class="gallery-kitch-feature-item">🔒 Safe & Hygienic Kitchen</div>
            <div class="gallery-kitch-feature-item">⚡ Fast Delivery Service</div>
            <div class="gallery-kitch-feature-item">⭐ Award-Winning Chefs</div>
        </div>
    </div>

    <div class="gallery-kitch-menu-section" id="menu">
        <div class="gallery-kitch-menu-container">
            <div class="gallery-kitch-section-header">
                <h2>Our Signature Menu</h2>
                <p>Discover our carefully curated selection of culinary masterpieces</p>
            </div>

            <!-- Category Carousel -->
            <div class="gallery-kitch-category-carousel">
                <button class="gallery-kitch-carousel-btn prev" onclick="galleryKitchScrollCarousel(-1)">‹</button>
                <div class="gallery-kitch-category-carousel-container" id="galleryKitchCategoryCarousel">
                    <?php
                    // Get WooCommerce product categories
                    $product_categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'orderby' => 'name',
                        'order'   => 'ASC',
                    ));

                    if (!empty($product_categories) && !is_wp_error($product_categories)) {
                        echo '<div class="gallery-kitch-category-tab active" onclick="galleryKitchFilterCategory(\'all\')">All</div>';
                        foreach ($product_categories as $cat) {
                            echo '<div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory(\'' . esc_attr($cat->slug) . '\')">' . esc_html($cat->name) . '</div>';
                        }
                    }
                    ?>
                </div>
                <button class="gallery-kitch-carousel-btn next" onclick="galleryKitchScrollCarousel(1)">›</button>
            </div>

            <!-- Menu Items Grid -->
            <div class="gallery-kitch-menu-grid" id="galleryKitchMenuGrid">
                <?php
                // Query WooCommerce products
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => 12, // adjust as needed
                    'orderby' => 'date',
                    'order' => 'DESC',
                );
                $loop = new WP_Query($args);

                if ($loop->have_posts()) {
                    while ($loop->have_posts()) {
                        $loop->the_post();
                        global $product;

                        // Get product categories
                        $categories = wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'slugs'));
                        $cat_data = implode(',', $categories);

                        ?>
                        <div class="gallery-kitch-menu-card" data-categories="<?php echo esc_attr($cat_data); ?>" data-id="<?php the_ID(); ?>">
                            <div class="gallery-kitch-menu-image-container">
                                <a href="<?php the_permalink(); ?>">
                                    <?php echo woocommerce_get_product_thumbnail('medium'); ?>
                                </a>
                            </div>
                            <div class="gallery-kitch-menu-content">
                                <div class="gallery-kitch-badge-container">
                                    <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">HOT SALE</span>
                                </div>
                                <div class="gallery-kitch-menu-title"><?php the_title(); ?></div>
                                <div class="gallery-kitch-menu-price">
                                    <?php if ( $product->is_on_sale() ) : ?>
                                        <?php echo wc_price( $product->get_sale_price() ); ?>
                                        <span class="gallery-kitch-menu-old-price">
                                            <?php echo wc_price( $product->get_regular_price() ); ?>
                                        </span>
                                    <?php else : ?>
                                        <?php echo wc_price( $product->get_price() ); ?>
                                    <?php endif; ?>
                                    <?php if ( $product->get_total_sales() ) : ?>
                                        <span class="gallery-kitch-menu-sold">
                                            <?php echo esc_html( $product->get_total_sales() ); ?>+ sold
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="gallery-kitch-menu-rating-info">#1 TOP RATED in Gourmet Food</div>
                                <?php if ( $product->get_average_rating() > 0 ) : ?>
                                    <div class="gallery-kitch-menu-rating">
                                        <?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
                                        <?php echo esc_html( $product->get_average_rating() ); ?>
                                        (<?php echo esc_html( $product->get_review_count() ); ?>)
                                    </div>
                                <?php endif; ?>
                                <div class="gallery-kitch-seller-badge">⭐ Star seller | 15K+ sold</div>
                                <button class="gallery-kitch-add-btn"
                                        onclick="galleryKitchAddToCart(<?php the_ID(); ?>, event)"
                                        aria-label="Add <?php the_title(); ?> to cart">
                                    🛒
                                </button>
                            </div>
                        </div>
                        <?php

                        /*
                        ?>
                        <div class="gallery-kitch-menu-card" data-categories="<?php echo esc_attr($cat_data); ?>" data-id="<?php the_ID(); ?>">
                            <div class="gallery-kitch-menu-image-container">
                                <a href="<?php the_permalink(); ?>">
                                    <?php echo woocommerce_get_product_thumbnail('medium'); ?>
                                </a>
                            </div>
                            <div class="gallery-kitch-menu-content">
                                <div class="gallery-kitch-menu-title"><?php the_title(); ?></div>
                                <div class="gallery-kitch-menu-price">
                                    <?php echo $product->get_price_html(); ?>
                                </div>
                                <?php if ($product->get_rating_count() > 0): ?>
                                    <div class="gallery-kitch-menu-rating">
                                        <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                                        (<?php echo $product->get_rating_count(); ?>)
                                    </div>
                                <?php endif; ?>
                                <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(<?php the_ID(); ?>, event)" aria-label="Add <?php the_title(); ?> to cart">🛒</button>
                            </div>
                        </div>
                        <?php
                        */
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p>No products found</p>';
                }
                ?>
            </div>

            <!-- View More Button -->
            <div class="gallery-kitch-view-more-container">
                <button class="gallery-kitch-view-more-btn" onclick="galleryKitchViewMore()">
                    View More Items ↓
                </button>
            </div>
        </div>
    </div>


    <!-- Cart Sidebar -->
    <div class="gallery-kitch-cart-overlay" onclick="galleryKitchCloseCart()"></div>
    <div class="gallery-kitch-cart-sidebar" id="galleryKitchCartSidebar">
        <div class="gallery-kitch-cart-header">
            <h3>Your Cart (<span id="galleryKitchCartCount">0</span>)</h3>
            <button class="gallery-kitch-close-cart" onclick="galleryKitchCloseCart()">×</button>
        </div>
        <div class="gallery-kitch-cart-items" id="galleryKitchCartItems">
            <!-- Cart items will be added here -->
            <div class="gallery-kitch-empty-cart" id="galleryKitchEmptyCart">
                <p style="text-align: center; color: #666; padding: 40px 20px;">
                    Your cart is empty. Add some delicious items from our menu!
                </p>
            </div>
        </div>
        <div class="gallery-kitch-cart-total">
            <div class="gallery-kitch-total-row">
                <span>Subtotal</span>
                <span id="galleryKitchSubtotal">CA$0.00</span>
            </div>
            <div class="gallery-kitch-total-row">
                <span>Delivery</span>
                <span id="galleryKitchDelivery">CA$0.00</span>
            </div>
            <div class="gallery-kitch-total-row total">
                <span>Total</span>
                <span id="galleryKitchTotal">CA$0.00</span>
            </div>
            <button class="gallery-kitch-checkout-btn" onclick="galleryKitchCheckout()">Proceed to Checkout</button>
        </div>
    </div>

    <!-- Reservation Modal -->
    <div class="gallery-kitch-reservation-modal" id="galleryKitchReservationModal">
        <div class="gallery-kitch-modal-content">
            <div class="gallery-kitch-modal-header">
                <h3>Reserve Your Table</h3>
                <p>Book an unforgettable dining experience</p>
            </div>
            <div class="gallery-kitch-modal-body">
                <form id="galleryKitchReservationForm">
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchName">Full Name</label>
                        <input type="text" id="galleryKitchName" class="gallery-kitch-form-control" required>
                        <div class="gallery-kitch-error-message" id="galleryKitchNameError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchEmail">Email Address</label>
                        <input type="email" id="galleryKitchEmail" class="gallery-kitch-form-control" required>
                        <div class="gallery-kitch-error-message" id="galleryKitchEmailError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchPhone">Phone Number</label>
                        <input type="tel" id="galleryKitchPhone" class="gallery-kitch-form-control" required>
                        <div class="gallery-kitch-error-message" id="galleryKitchPhoneError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchDate">Date</label>
                        <input type="date" id="galleryKitchDate" class="gallery-kitch-form-control" required>
                        <div class="gallery-kitch-error-message" id="galleryKitchDateError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchTime">Time</label>
                        <select id="galleryKitchTime" class="gallery-kitch-form-control" required>
                            <option value="">Select Time</option>
                            <option value="17:00">5:00 PM</option>
                            <option value="17:30">5:30 PM</option>
                            <option value="18:00">6:00 PM</option>
                            <option value="18:30">6:30 PM</option>
                            <option value="19:00">7:00 PM</option>
                            <option value="19:30">7:30 PM</option>
                            <option value="20:00">8:00 PM</option>
                            <option value="20:30">8:30 PM</option>
                            <option value="21:00">9:00 PM</option>
                        </select>
                        <div class="gallery-kitch-error-message" id="galleryKitchTimeError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchGuests">Number of Guests</label>
                        <select id="galleryKitchGuests" class="gallery-kitch-form-control" required>
                            <option value="">Select Number</option>
                            <option value="1">1 Person</option>
                            <option value="2">2 People</option>
                            <option value="3">3 People</option>
                            <option value="4">4 People</option>
                            <option value="5">5 People</option>
                            <option value="6">6 People</option>
                            <option value="7">7 People</option>
                            <option value="8">8+ People</option>
                        </select>
                        <div class="gallery-kitch-error-message" id="galleryKitchGuestsError"></div>
                    </div>
                    <div class="gallery-kitch-form-group">
                        <label for="galleryKitchSpecialRequests">Special Requests (Optional)</label>
                        <textarea id="galleryKitchSpecialRequests" class="gallery-kitch-form-control" rows="3"></textarea>
                    </div>
                    <div class="gallery-kitch-modal-actions">
                        <button type="button" class="gallery-kitch-btn-cancel" onclick="galleryKitchCloseReservationModal()">Cancel</button>
                        <button type="submit" class="gallery-kitch-btn-submit">Book Reservation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php

get_footer();
