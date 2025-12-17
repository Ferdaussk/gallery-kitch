// ======================
// Global state (Menu only)
let galleryKitchCurrentFilter = 'featured';
let galleryKitchItemsVisible = 15; // Initial visible items
let galleryKitchItemsPerLoad = 5;  // Load more per click

// ======================
// Initialize
document.addEventListener('DOMContentLoaded', () => {
    galleryKitchInitializeMenu();
    galleryKitchInitializeCarousel();
});

// ======================
// Menu initialization
function galleryKitchInitializeMenu() {
    const cards = document.querySelectorAll('.gallery-kitch-menu-card');

    cards.forEach((card, index) => {
        if (index >= galleryKitchItemsVisible) {
            card.classList.add('hidden');
        }
    });
}
function galleryKitchToggleMenu() {
    const navMenu = document.getElementById('galleryKitchNavMenu');
    if (!navMenu) return;

    navMenu.classList.toggle('active');

    const btn = document.querySelector('.gallery-kitch-mobile-menu-btn');
    if (btn) {
        btn.textContent = navMenu.classList.contains('active') ? '✕' : '☰';
    }
}

// ======================
// Category Filter
function galleryKitchFilterCategory(category, event) {
    galleryKitchCurrentFilter = category;

    // Active tab
    document
        .querySelectorAll('.gallery-kitch-category-tab')
        .forEach(tab => tab.classList.remove('active'));

    if (event) {
        event.target.classList.add('active');
    }

    const cards = document.querySelectorAll('.gallery-kitch-menu-card');

    cards.forEach(card => {
        const categories = card.dataset.categories.split(',');

        if (category === 'featured' || categories.includes(category)) {
            card.style.display = 'block';
            card.style.opacity = '1';
            card.style.transform = 'scale(1)';
        } else {
            card.style.display = 'none';
        }
    });

    galleryKitchResetViewMore();
}

// ======================
// View More Reset
function galleryKitchResetViewMore() {
    galleryKitchItemsVisible = 15;
    let visibleCount = 0;

    const cards = document.querySelectorAll('.gallery-kitch-menu-card');

    cards.forEach(card => {
        if (card.style.display !== 'none') {
            if (visibleCount < galleryKitchItemsVisible) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        }
    });

    updateViewMoreButton();
}

// ======================
// Load More
function galleryKitchViewMore() {
    const cards = document.querySelectorAll(
        '.gallery-kitch-menu-card:not([style*="display: none"])'
    );

    let shown = 0;

    cards.forEach(card => {
        if (card.classList.contains('hidden') && shown < galleryKitchItemsPerLoad) {
            card.classList.remove('hidden');
            shown++;
        }
    });

    updateViewMoreButton();
}

// ======================
// View More Button
function updateViewMoreButton() {
    const btn = document.querySelector('.gallery-kitch-view-more-btn');
    if (!btn) return;

    const remaining = document.querySelectorAll(
        '.gallery-kitch-menu-card:not([style*="display: none"]).hidden'
    ).length;

    if (remaining > 0) {
        btn.style.display = 'inline-flex';
        btn.textContent = `View More Items (${remaining}) ↓`;
    } else {
        btn.style.display = 'none';
    }
}

// ======================
// Category Carousel
function galleryKitchInitializeCarousel() {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    if (!carousel) return;

    galleryKitchUpdateCarouselButtons();
    carousel.addEventListener('scroll', galleryKitchUpdateCarouselButtons);

    // Drag support
    let isDragging = false;
    let startX, scrollLeft;

    carousel.addEventListener('mousedown', e => {
        isDragging = true;
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    });

    carousel.addEventListener('mouseup', () => (isDragging = false));
    carousel.addEventListener('mouseleave', () => (isDragging = false));

    carousel.addEventListener('mousemove', e => {
        if (!isDragging) return;
        e.preventDefault();
        const x = e.pageX - carousel.offsetLeft;
        carousel.scrollLeft = scrollLeft - (x - startX) * 2;
    });
}

// ======================
// Carousel Scroll Buttons
function galleryKitchScrollCarousel(direction) {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    carousel.scrollLeft += direction * 200;
}

function galleryKitchUpdateCarouselButtons() {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    const prev = document.querySelector('.gallery-kitch-carousel-btn.prev');
    const next = document.querySelector('.gallery-kitch-carousel-btn.next');

    if (!carousel || !prev || !next) return;

    prev.style.display = carousel.scrollLeft > 10 ? 'flex' : 'none';

    const maxScroll = carousel.scrollWidth - carousel.clientWidth - 10;
    next.style.display = carousel.scrollLeft < maxScroll ? 'flex' : 'block';
}

// Single Product =====================
jQuery(document).ready(function($) {
    // Gallery thumbnail click
    $('.gallery-thumb').on('click', function() {
        $('.gallery-thumb').removeClass('active');
        $(this).addClass('active');
        
        var imageId = $(this).data('image-id');
        var newImageSrc = $(this).find('img').attr('src').replace('-150x150', '-600x600');
        
        $('.main-product-img').fadeOut(200, function() {
            $(this).attr('src', newImageSrc).fadeIn(200);
        });
    });
    
    // Zoom functionality
    $('.zoom-icon').on('click', function() {
        var imgSrc = $('.main-product-img').attr('src');
        // Add your lightbox/zoom functionality here
        alert('Zoom functionality - integrate with your preferred lightbox plugin');
    });
});


// Shop page =====================
// Price Slider Functionality
const priceSlider = document.getElementById('priceSlider');
const minPriceInput = document.getElementById('minPrice');
const maxPriceInput = document.getElementById('maxPrice');
const priceDisplay = document.querySelector('.gallery-kitch-price-value');

// Debounce function for price inputs
let priceTimeout;
function debouncedAutoFilter() {
    clearTimeout(priceTimeout);
    priceTimeout = setTimeout(() => {
        autoApplyFilters();
    }, 500); // Wait 500ms after user stops typing
}

function updatePriceDisplay() {
    const min = minPriceInput.value;
    const max = maxPriceInput.value;
    priceDisplay.textContent = `BDT ${parseInt(min).toLocaleString()} - BDT ${parseInt(max).toLocaleString()}`;
    
    // Update slider gradient
    const percentage = (max / 10000) * 100;
    priceSlider.style.background = `linear-gradient(to right, #2c5f2d 0%, #2c5f2d ${percentage}%, #e5e5e5 ${percentage}%, #e5e5e5 100%)`;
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
        filters.categories.push(input.id);
    });

    console.log('Auto-Applied Filters:', filters);
    console.log('Selected Categories:', filters.categories);
    
    // Filter products
    filterProducts(filters);
}

// Filter Products Function
function filterProducts(filters) {
    const productCards = document.querySelectorAll('.gallery-kitch-product-card');
    let visibleCount = 0;

    productCards.forEach(card => {
        const productPrice = parseInt(card.getAttribute('data-price')) || 0;
        const productCategory = card.getAttribute('data-category');

        // Check price range
        const priceMatch = productPrice >= filters.priceRange.min && productPrice <= filters.priceRange.max;

        // Check category
        const categoryMatch = filters.categories.length === 0 || filters.categories.includes(productCategory);

        // Show or hide product
        if (priceMatch && categoryMatch) {
            card.classList.remove('gallery-kitch-hidden');
            visibleCount++;
        } else {
            card.classList.add('gallery-kitch-hidden');
        }
    });

    // Update or create results count display
    updateResultsCount(visibleCount);

    console.log(`Showing ${visibleCount} products`);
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
            <h3 class="gallery-kitch-no-results-title">No Products Found</h3>
            <p class="gallery-kitch-no-results-text">Try adjusting your filters to see more results</p>
        `;
        productGrid.insertBefore(noResults, productGrid.firstChild);
    } else {
        // Show results count
        const resultsCount = document.createElement('div');
        resultsCount.className = 'gallery-kitch-results-count';
        resultsCount.innerHTML = `Showing <span class="gallery-kitch-results-number">${count}</span> product${count !== 1 ? 's' : ''}`;
        productGrid.insertBefore(resultsCount, productGrid.firstChild);
    }
}

// Reset Filters Function
function resetFilters() {
    // Reset price range
    minPriceInput.value = 0;
    maxPriceInput.value = 8500;
    priceSlider.value = 8500;
    updatePriceDisplay();

    // Uncheck all checkboxes
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = false;
    });

    console.log('Filters reset');
    autoApplyFilters();
}

// Add event listeners to all filter inputs for auto-apply
function initAutoFilters() {
    // Categories - attach event listeners
    document.querySelectorAll('.gallery-kitch-category-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Checkbox changed:', this.id, 'Checked:', this.checked);
            autoApplyFilters();
        });
    });
    
    console.log('Auto-filters initialized. Found', document.querySelectorAll('.gallery-kitch-category-checkbox').length, 'category checkboxes');
}

// Initialize
updatePriceDisplay();
initAutoFilters();



// Header search =====================
jQuery(document).ready(function($){
    $('.gallery-kitch-search-btn').on('click', function(e){
        e.preventDefault();
        let query = $('#galleryKitchSearchInput').val();

        $.post(galleryKitchSearch.ajax_url, {
            action: 'gallery_kitch_search',
            query: query
        }, function(response){
            // You can append results to a div, e.g.,
            $('.gallery-kitch-search-results').html(response);
        });
    });
});

// Front page product add to cart btn =====================
// function galleryKitchAddToCart(button, event) {
//     event.preventDefault();

//     // If already added, go to cart
//     if (button.classList.contains('added')) {
//         window.location.href = gallery_kitch_ajax.cart_url;
//         return;
//     }

//     const productId = button.getAttribute('data-product-id');

//     button.disabled = true;
//     button.innerText = 'Adding...';

//     jQuery.ajax({
//         url: gallery_kitch_ajax.ajax_url,
//         type: 'POST',
//         data: {
//             action: 'gallery_kitch_add_to_cart',
//             product_id: productId
//         },
//         success: function (response) {
//             if (response.success) {
//                 button.classList.add('added');
//                 button.innerText = 'View Cart';
//             } else {
//                 button.innerText = 'Add Cart';
//                 alert('Failed to add product');
//             }
//         },
//         error: function () {
//             button.innerText = 'Add Cart';
//             alert('Something went wrong');
//         },
//         complete: function () {
//             button.disabled = false;
//         }
//     });
// }
function galleryKitchAddToCart(button, event) {
    event.preventDefault();

    if (button.classList.contains('added')) {
        window.location.href = gallery_kitch_ajax.cart_url;
        return;
    }

    const productId = button.getAttribute('data-product-id');

    button.disabled = true;
    button.innerText = 'Adding...';

    jQuery.ajax({
        url: gallery_kitch_ajax.ajax_url,
        type: 'POST',
        data: {
            action: 'gallery_kitch_add_to_cart',
            product_id: productId
        },
        success: function (response) {
            if (response.success) {

                // 🔥 Fly animation
                galleryKitchFlyToCart(button);

                // ✅ Button update
                button.classList.add('added');
                button.innerText = 'View Cart';

                // 🔄 Update cart count
                jQuery.get(
                    gallery_kitch_ajax.cart_fragment_url,
                    function (data) {
                        jQuery('.gallery-kitch-cart-count').text(data.count);
                    }
                );

            } else {
                button.innerText = 'Add Cart';
            }
        },
        complete: function () {
            button.disabled = false;
        }
    });
}

// Fly to Cart + Count Update
function galleryKitchFlyToCart(button) {
    const cartLink = document.querySelector('.gallery-kitch-cart-link');
    if (!cartLink) return;

    const cartRect = cartLink.getBoundingClientRect();
    const btnRect  = button.getBoundingClientRect();

    const flyingItem = document.createElement('div');
    flyingItem.className = 'gallery-kitch-flying-item';
    flyingItem.innerHTML = '🛒';

    flyingItem.style.top  = btnRect.top + 'px';
    flyingItem.style.left = btnRect.left + 'px';

    document.body.appendChild(flyingItem);

    setTimeout(() => {
        flyingItem.style.top  = cartRect.top + 'px';
        flyingItem.style.left = cartRect.left + 'px';
        flyingItem.style.opacity = '0';
        flyingItem.style.transform = 'scale(0.5)';
    }, 50);

    setTimeout(() => {
        flyingItem.remove();
    }, 900);
}


// Header search =====================
// Header search =====================
// Header search =====================
// Header search =====================