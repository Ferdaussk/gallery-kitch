<?php
/**
 * 
 * Front Page template for the GalleryKitch theme.
 * @package GalleryKitch
 * 
 */

get_header();

echo 'I am front page template';
echo gallery_kitch_get_theme_version();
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
                    <div class="gallery-kitch-category-tab active" onclick="galleryKitchFilterCategory('featured')">Featured</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('appetizers')">Appetizers</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('main')">Main Course</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('seafood')">Seafood</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('steaks')">Steaks</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('pasta')">Pasta</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('salads')">Salads</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('desserts')">Desserts</div>
                    <div class="gallery-kitch-category-tab" onclick="galleryKitchFilterCategory('beverages')">Beverages</div>
                </div>
                <button class="gallery-kitch-carousel-btn next" onclick="galleryKitchScrollCarousel(1)">›</button>
            </div>

            <!-- Menu Items - All HTML in body -->
            <div class="gallery-kitch-menu-grid" id="galleryKitchMenuGrid">
                <!-- Featured Items (Visible by default) -->
                <div class="gallery-kitch-menu-card" data-categories="featured,main" data-id="1">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1476124369491-e7addf5db371?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Premium Truffle Mushroom Risotto Kit" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">HOT SALE</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Premium Truffle Mushroom Risotto Kit</div>
                        <div class="gallery-kitch-menu-price">CA$28.50 <span class="gallery-kitch-menu-old-price">$45.00</span> <span class="gallery-kitch-menu-sold">3.2K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#1 TOP RATED in Gourmet Food</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.8 (412)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 15K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(1, event)" aria-label="Add Premium Truffle Mushroom Risotto Kit to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,seafood" data-id="2">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1467003909585-2f8a72700288?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Atlantic Salmon Fillet - Wild Caught" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">Fresh Daily</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Atlantic Salmon Fillet - Wild Caught</div>
                        <div class="gallery-kitch-menu-price">CA$36.00 <span class="gallery-kitch-menu-old-price">$52.00</span> <span class="gallery-kitch-menu-sold">8.5K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#2 TOP RATED in Seafood & Fish</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.7 (356)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 28K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(2, event)" aria-label="Add Atlantic Salmon Fillet to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,salads" data-id="3">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Mediterranean Quinoa Bowl Mix" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">SPECIAL</span>
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">Organic</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Mediterranean Quinoa Bowl Mix</div>
                        <div class="gallery-kitch-menu-price">CA$22.00 <span class="gallery-kitch-menu-old-price">$35.00</span> <span class="gallery-kitch-menu-sold">12K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#3 TOP RATED in Healthy Foods</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (523)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 45K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(3, event)" aria-label="Add Mediterranean Quinoa Bowl Mix to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,seafood" data-id="4">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Live Maine Lobster - Thermidor Ready" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">PREMIUM</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Live Maine Lobster - Thermidor Ready</div>
                        <div class="gallery-kitch-menu-price">CA$58.00 <span class="gallery-kitch-menu-old-price">$85.00</span> <span class="gallery-kitch-menu-sold">1.2K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#4 TOP RATED in Premium Seafood</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 5.0 (198)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 5K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(4, event)" aria-label="Add Live Maine Lobster to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,main" data-id="5">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Honey Glazed Duck Breast Premium Cut" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">Farm Fresh</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Honey Glazed Duck Breast Premium Cut</div>
                        <div class="gallery-kitch-menu-price">CA$44.50 <span class="gallery-kitch-menu-old-price">$65.00</span> <span class="gallery-kitch-menu-sold">2.8K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#5 TOP RATED in Poultry & Game</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.6 (267)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 9K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(5, event)" aria-label="Add Honey Glazed Duck Breast to cart">🛒</button>
                    </div>
                </div>

                <!-- Second Row (Visible by default) -->
                <div class="gallery-kitch-menu-card" data-categories="featured,steaks" data-id="6">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="New Zealand Lamb Rack - French Cut" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">CHEF'S CHOICE</span>
                        </div>
                        <div class="gallery-kitch-menu-title">New Zealand Lamb Rack - French Cut</div>
                        <div class="gallery-kitch-menu-price">CA$52.00 <span class="gallery-kitch-menu-old-price">$75.00</span> <span class="gallery-kitch-menu-sold">4.1K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#1 TOP RATED in Premium Meats</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.8 (342)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 12K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(6, event)" aria-label="Add New Zealand Lamb Rack to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,main" data-id="7">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Spanish Seafood Paella Complete Kit" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">Authentic</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Spanish Seafood Paella Complete Kit</div>
                        <div class="gallery-kitch-menu-price">CA$38.00 <span class="gallery-kitch-menu-old-price">$55.00</span> <span class="gallery-kitch-menu-sold">6.3K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#2 TOP RATED in International</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.7 (445)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 18K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(7, event)" aria-label="Add Spanish Seafood Paella to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,main" data-id="8">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Beef Wellington Kit - Filet Mignon" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">SIGNATURE</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Beef Wellington Kit - Filet Mignon</div>
                        <div class="gallery-kitch-menu-price">CA$62.00 <span class="gallery-kitch-menu-old-price">$95.00</span> <span class="gallery-kitch-menu-sold">1.8K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#3 TOP RATED in Gourmet Entrees</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (312)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 7K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(8, event)" aria-label="Add Beef Wellington Kit to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="featured,desserts" data-id="9">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Authentic Italian Tiramisu - Family Size" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">Homemade</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Authentic Italian Tiramisu - Family Size</div>
                        <div class="gallery-kitch-menu-price">CA$12.00 <span class="gallery-kitch-menu-old-price">$18.00</span> <span class="gallery-kitch-menu-sold">25K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#4 TOP RATED in Desserts</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (678)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 85K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(9, event)" aria-label="Add Authentic Italian Tiramisu to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="appetizers,featured" data-id="10">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Artisan Cheese Platter - Premium Selection" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">LOCAL</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Artisan Cheese Platter - Premium Selection</div>
                        <div class="gallery-kitch-menu-price">CA$24.99 <span class="gallery-kitch-menu-old-price">$38.00</span> <span class="gallery-kitch-menu-sold">5.7K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#5 TOP RATED in Appetizers</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.8 (234)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 12K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(10, event)" aria-label="Add Artisan Cheese Platter to cart">🛒</button>
                    </div>
                </div>

                <!-- Third Row (Visible by default) -->
                <div class="gallery-kitch-menu-card" data-categories="main,featured" data-id="11">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Grilled Octopus with Lemon Herb Sauce" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">CHEF SPECIAL</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Grilled Octopus with Lemon Herb Sauce</div>
                        <div class="gallery-kitch-menu-price">CA$32.50 <span class="gallery-kitch-menu-old-price">$48.00</span> <span class="gallery-kitch-menu-sold">3.9K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#6 TOP RATED in Seafood</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (289)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 14K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(11, event)" aria-label="Add Grilled Octopus to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="steaks,featured" data-id="12">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Wagyu Beef Steak - A5 Grade" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">PREMIUM</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Wagyu Beef Steak - A5 Grade</div>
                        <div class="gallery-kitch-menu-price">CA$89.99 <span class="gallery-kitch-menu-old-price">$125.00</span> <span class="gallery-kitch-menu-sold">850+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#7 TOP RATED in Premium Meats</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 5.0 (156)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 3K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(12, event)" aria-label="Add Wagyu Beef Steak to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="pasta,featured" data-id="13">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1598866594230-a7c12756260f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Black Truffle Pasta with Parmesan" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">GOURMET</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Black Truffle Pasta with Parmesan</div>
                        <div class="gallery-kitch-menu-price">CA$26.75 <span class="gallery-kitch-menu-old-price">$39.00</span> <span class="gallery-kitch-menu-sold">4.5K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#8 TOP RATED in Pasta Dishes</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.7 (321)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 16K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(13, event)" aria-label="Add Black Truffle Pasta to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="salads,featured" data-id="14">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Caesar Salad with Grilled Chicken" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">POPULAR</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Caesar Salad with Grilled Chicken</div>
                        <div class="gallery-kitch-menu-price">CA$18.50 <span class="gallery-kitch-menu-old-price">$28.00</span> <span class="gallery-kitch-menu-sold">15K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#9 TOP RATED in Salads</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.6 (567)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 42K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(14, event)" aria-label="Add Caesar Salad to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card" data-categories="desserts,featured" data-id="15">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Chocolate Lava Cake with Vanilla Ice Cream" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">BEST SELLER</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Chocolate Lava Cake with Vanilla Ice Cream</div>
                        <div class="gallery-kitch-menu-price">CA$14.99 <span class="gallery-kitch-menu-old-price">$22.00</span> <span class="gallery-kitch-menu-sold">18K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#10 TOP RATED in Desserts</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (432)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 58K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(15, event)" aria-label="Add Chocolate Lava Cake to cart">🛒</button>
                    </div>
                </div>

                <!-- Fourth Row (Hidden by default) -->
                <div class="gallery-kitch-menu-card hidden" data-categories="beverages,featured" data-id="16">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Premium Craft Cocktail Mix Set" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">CRAFT</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Premium Craft Cocktail Mix Set</div>
                        <div class="gallery-kitch-menu-price">CA$34.99 <span class="gallery-kitch-menu-old-price">$49.00</span> <span class="gallery-kitch-menu-sold">2.3K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#11 TOP RATED in Beverages</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.8 (189)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 8K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(16, event)" aria-label="Add Premium Craft Cocktail Mix to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card hidden" data-categories="appetizers" data-id="17">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1580476262798-bddd9f4b7369?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Crispy Calamari with Garlic Aioli" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">CRISPY</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Crispy Calamari with Garlic Aioli</div>
                        <div class="gallery-kitch-menu-price">CA$16.75 <span class="gallery-kitch-menu-old-price">$24.00</span> <span class="gallery-kitch-menu-sold">6.8K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#12 TOP RATED in Appetizers</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.5 (278)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 22K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(17, event)" aria-label="Add Crispy Calamari to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card hidden" data-categories="seafood" data-id="18">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1467003909585-2f8a72700288?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Garlic Butter Shrimp Scampi" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">GARLIC BUTTER</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Garlic Butter Shrimp Scampi</div>
                        <div class="gallery-kitch-menu-price">CA$28.50 <span class="gallery-kitch-menu-old-price">$42.00</span> <span class="gallery-kitch-menu-sold">5.2K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#13 TOP RATED in Seafood</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (345)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 19K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(18, event)" aria-label="Add Garlic Butter Shrimp Scampi to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card hidden" data-categories="steaks" data-id="19">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Ribeye Steak with Red Wine Sauce" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-deal">JUICY</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Ribeye Steak with Red Wine Sauce</div>
                        <div class="gallery-kitch-menu-price">CA$45.99 <span class="gallery-kitch-menu-old-price">$68.00</span> <span class="gallery-kitch-menu-sold">3.7K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#14 TOP RATED in Steaks</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 4.7 (267)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 13K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(19, event)" aria-label="Add Ribeye Steak to cart">🛒</button>
                    </div>
                </div>

                <div class="gallery-kitch-menu-card hidden" data-categories="pasta" data-id="20">
                    <div class="gallery-kitch-menu-image-container">
                        <img src="https://images.unsplash.com/photo-1598866594230-a7c12756260f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Creamy Carbonara Pasta with Pancetta" class="gallery-kitch-menu-image">
                    </div>
                    <div class="gallery-kitch-menu-content">
                        <div class="gallery-kitch-badge-container">
                            <span class="gallery-kitch-menu-badge gallery-kitch-badge-local">CREAMY</span>
                        </div>
                        <div class="gallery-kitch-menu-title">Creamy Carbonara Pasta with Pancetta</div>
                        <div class="gallery-kitch-menu-price">CA$21.50 <span class="gallery-kitch-menu-old-price">$32.00</span> <span class="gallery-kitch-menu-sold">7.9K+ sold</span></div>
                        <div class="gallery-kitch-menu-rating-info">#15 TOP RATED in Pasta</div>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★★</span> 4.9 (412)
                        </div>
                        <div class="gallery-kitch-seller-badge">⭐ Star seller | 27K+ sold</div>
                        <button class="gallery-kitch-add-btn" onclick="galleryKitchAddToCart(20, event)" aria-label="Add Creamy Carbonara Pasta to cart">🛒</button>
                    </div>
                </div>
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
