
// Global state
let galleryKitchCart = JSON.parse(localStorage.getItem('galleryKitchCart')) || [];
let galleryKitchCurrentFilter = 'featured';
let galleryKitchItemsVisible = 15; // Show first 15 items (3 rows of 5)
let galleryKitchItemsPerLoad = 5; // Load 5 more items each time

// Initialize the page
document.addEventListener('DOMContentLoaded', () => {
    galleryKitchInitializeMenu();
    galleryKitchUpdateCartCount();
    galleryKitchUpdateCartDisplay();
    galleryKitchSetupEventListeners();
    galleryKitchSetupFormValidation();
    galleryKitchInitializeCarousel();
    
    // Set minimum date to today for reservation form
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('galleryKitchDate').min = today;
});

function galleryKitchInitializeMenu() {
    // Hide items beyond the initial visible count
    const cards = document.querySelectorAll('.gallery-kitch-menu-card');
    cards.forEach((card, index) => {
        if (index >= galleryKitchItemsVisible) {
            card.classList.add('hidden');
        }
    });
    
    // Add click events to all menu cards
    cards.forEach(card => {
        card.addEventListener('click', (e) => {
            if (!e.target.closest('.gallery-kitch-add-btn')) {
                const itemId = parseInt(card.dataset.id);
                galleryKitchShowItemDetails(itemId);
            }
        });
    });
}

function galleryKitchToggleMenu() {
    const navMenu = document.getElementById('galleryKitchNavMenu');
    navMenu.classList.toggle('active');
    
    // Toggle hamburger icon
    const btn = document.querySelector('.gallery-kitch-mobile-menu-btn');
    btn.textContent = navMenu.classList.contains('active') ? '✕' : '☰';
    btn.setAttribute('aria-label', navMenu.classList.contains('active') ? 'Close menu' : 'Open menu');
}

function galleryKitchSmoothScroll(targetId) {
    const target = document.getElementById(targetId);
    if (target) {
        target.scrollIntoView({ behavior: 'smooth' });
        // Close mobile menu if open
        const navMenu = document.getElementById('galleryKitchNavMenu');
        if (navMenu.classList.contains('active')) {
            galleryKitchToggleMenu();
        }
    }
}

function galleryKitchInitializeCarousel() {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    
    // Update button visibility
    galleryKitchUpdateCarouselButtons();
    
    // Add scroll event listener
    carousel.addEventListener('scroll', galleryKitchUpdateCarouselButtons);
    
    // Touch support for mobile
    let isDragging = false;
    let startX;
    let scrollLeft;
    
    carousel.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    });
    
    carousel.addEventListener('mouseleave', () => {
        isDragging = false;
    });
    
    carousel.addEventListener('mouseup', () => {
        isDragging = false;
    });
    
    carousel.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        e.preventDefault();
        const x = e.pageX - carousel.offsetLeft;
        const walk = (x - startX) * 2;
        carousel.scrollLeft = scrollLeft - walk;
    });
}

function galleryKitchScrollCarousel(direction) {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    const scrollAmount = 200;
    carousel.scrollLeft += direction * scrollAmount;
}

function galleryKitchUpdateCarouselButtons() {
    const carousel = document.getElementById('galleryKitchCategoryCarousel');
    const prevBtn = document.querySelector('.gallery-kitch-carousel-btn.prev');
    const nextBtn = document.querySelector('.gallery-kitch-carousel-btn.next');
    
    if (!prevBtn || !nextBtn) return;
    
    // Show/hide prev button
    prevBtn.style.display = carousel.scrollLeft > 10 ? 'flex' : 'none';
    
    // Show/hide next button
    const maxScroll = carousel.scrollWidth - carousel.clientWidth - 10;
    nextBtn.style.display = carousel.scrollLeft < maxScroll ? 'flex' : 'none';
}

function galleryKitchFilterCategory(category) {
    galleryKitchCurrentFilter = category;
    
    // Update active tab
    const tabs = document.querySelectorAll('.gallery-kitch-category-tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    // Show all cards first, then filter
    const cards = document.querySelectorAll('.gallery-kitch-menu-card');
    cards.forEach(card => {
        const categories = card.dataset.categories.split(',');
        
        if (category === 'featured' || categories.includes(category)) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            }, 10);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
    
    // Reset view more functionality when filtering
    galleryKitchResetViewMore();
}

function galleryKitchResetViewMore() {
    galleryKitchItemsVisible = 15;
    const cards = document.querySelectorAll('.gallery-kitch-menu-card');
    let visibleCount = 0;
    
    cards.forEach((card, index) => {
        if (card.style.display !== 'none') {
            if (visibleCount < galleryKitchItemsVisible) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        }
    });
    
    // Update view more button text
    const viewMoreBtn = document.querySelector('.gallery-kitch-view-more-btn');
    const remainingCards = Array.from(cards).filter(card => 
        card.style.display !== 'none' && card.classList.contains('hidden')
    ).length;
    
    if (remainingCards > 0) {
        viewMoreBtn.textContent = `View More Items (${remainingCards}) ↓`;
        viewMoreBtn.style.display = 'inline-flex';
    } else {
        viewMoreBtn.style.display = 'none';
    }
}

function galleryKitchViewMore() {
    const cards = document.querySelectorAll('.gallery-kitch-menu-card:not([style*="display: none"])');
    let shownCount = 0;
    
    // Show next batch of items
    cards.forEach((card, index) => {
        if (card.classList.contains('hidden') && shownCount < galleryKitchItemsPerLoad) {
            card.classList.remove('hidden');
            shownCount++;
        }
    });
    
    // Update remaining count
    const remainingCards = Array.from(cards).filter(card => card.classList.contains('hidden')).length;
    const viewMoreBtn = document.querySelector('.gallery-kitch-view-more-btn');
    
    if (remainingCards > 0) {
        viewMoreBtn.textContent = `View More Items (${remainingCards}) ↓`;
    } else {
        viewMoreBtn.textContent = 'All Items Loaded';
        viewMoreBtn.disabled = true;
        viewMoreBtn.style.opacity = '0.7';
        viewMoreBtn.style.cursor = 'default';
        
        setTimeout(() => {
            viewMoreBtn.style.display = 'none';
        }, 2000);
    }
}

// Menu item data for details modal
const galleryKitchMenuItems = {
    1: {
        title: "Premium Truffle Mushroom Risotto Kit",
        price: 28.50,
        oldPrice: 45.00,
        sold: "3.2K+ sold",
        rating: 4.8,
        reviews: 412,
        seller: "Star seller | 15K+ sold",
        badges: ["HOT SALE"],
        image: "https://images.unsplash.com/photo-1476124369491-e7addf5db371?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        description: "Experience the luxurious taste of truffle-infused risotto with fresh mushrooms. Perfect for a gourmet dinner at home."
    },
    2: {
        title: "Atlantic Salmon Fillet - Wild Caught",
        price: 36.00,
        oldPrice: 52.00,
        sold: "8.5K+ sold",
        rating: 4.7,
        reviews: 356,
        seller: "Star seller | 28K+ sold",
        badges: ["Fresh Daily"],
        image: "https://images.unsplash.com/photo-1467003909585-2f8a72700288?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        description: "Wild-caught Atlantic salmon fillet, perfectly portioned and ready to grill. Rich in Omega-3 and flavor."
    }
    // Add more items as needed...
};

function galleryKitchAddToCart(itemId, event) {
    event.preventDefault();
    event.stopPropagation();

    const button = event.currentTarget;
    const card = button.closest('.gallery-kitch-menu-card');
    if (!card) return;

    // Title
    const titleEl = card.querySelector('.gallery-kitch-menu-title');
    const title = titleEl ? titleEl.textContent.trim() : 'Product';

    // Price (robust extraction)
    let price = 0;
    const priceEl = card.querySelector('.gallery-kitch-menu-price');
    if (priceEl) {
        const numberMatch = priceEl.textContent.replace(/,/g, '').match(/([\d.]+)/);
        if (numberMatch) {
            price = parseFloat(numberMatch[1]);
        }
    }

    // Image
    let image = '';
    const imgEl = card.querySelector('.gallery-kitch-menu-image-container img');
    if (imgEl) {
        image = imgEl.src;
    }

    // Cart logic
    const existingItem = galleryKitchCart.find(i => i.id === itemId);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        galleryKitchCart.push({
            id: itemId,
            title,
            price,
            image,
            quantity: 1
        });
    }

    localStorage.setItem('galleryKitchCart', JSON.stringify(galleryKitchCart));

    // Visual feedback
    button.textContent = '✓';
    button.style.background = '#2c5f2d';
    button.style.color = '#fff';
    button.style.borderColor = '#2c5f2d';

    setTimeout(() => {
        button.textContent = '🛒';
        button.style.background = '';
        button.style.color = '';
        button.style.borderColor = '';
    }, 1000);

    galleryKitchUpdateCartCount();
    galleryKitchUpdateCartDisplay();
    galleryKitchShowNotification(`${title} added to cart!`);
    galleryKitchOpenCart();
}

function galleryKitchRemoveFromCart(itemId) {
    galleryKitchCart = galleryKitchCart.filter(item => item.id !== itemId);
    localStorage.setItem('galleryKitchCart', JSON.stringify(galleryKitchCart));
    galleryKitchUpdateCartCount();
    galleryKitchUpdateCartDisplay();
    galleryKitchShowNotification('Item removed from cart');
}

function galleryKitchUpdateQuantity(itemId, change) {
    const item = galleryKitchCart.find(i => i.id === itemId);
    if (item) {
        item.quantity += change;
        if (item.quantity < 1) {
            galleryKitchRemoveFromCart(itemId);
        } else {
            localStorage.setItem('galleryKitchCart', JSON.stringify(galleryKitchCart));
            galleryKitchUpdateCartCount();
            galleryKitchUpdateCartDisplay();
        }
    }
}

function galleryKitchUpdateCartCount() {
    const cartCount = galleryKitchCart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById('galleryKitchCartCount').textContent = cartCount;
    document.getElementById('galleryKitchCartButton').textContent = `Cart (${cartCount})`;
}

function galleryKitchUpdateCartDisplay() {
    const cartItems = document.getElementById('galleryKitchCartItems');
    const emptyCart = document.getElementById('galleryKitchEmptyCart');
    const subtotalEl = document.getElementById('galleryKitchSubtotal');
    const deliveryEl = document.getElementById('galleryKitchDelivery');
    const totalEl = document.getElementById('galleryKitchTotal');
    
    if (galleryKitchCart.length === 0) {
        emptyCart.style.display = 'block';
        cartItems.innerHTML = '<div id="galleryKitchEmptyCart"><p style="text-align: center; color: #666; padding: 40px 20px;">Your cart is empty. Add some delicious items from our menu!</p></div>';
        subtotalEl.textContent = 'CA$0.00';
        deliveryEl.textContent = 'CA$0.00';
        totalEl.textContent = 'CA$0.00';
        return;
    }
    
    emptyCart.style.display = 'none';
    
    let subtotal = 0;
    let html = '';
    
    galleryKitchCart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
            <div class="gallery-kitch-cart-item" data-id="${item.id}">
                <img src="${item.image}" alt="${item.title}" class="gallery-kitch-cart-item-img">
                <div class="gallery-kitch-cart-item-details">
                    <div class="gallery-kitch-cart-item-title">${item.title}</div>
                    <div class="gallery-kitch-cart-item-price">CA$${item.price.toFixed(2)} × ${item.quantity}</div>
                </div>
                <div class="gallery-kitch-cart-item-actions">
                    <button class="gallery-kitch-quantity-btn" onclick="galleryKitchUpdateQuantity(${item.id}, -1)" aria-label="Decrease quantity">-</button>
                    <span>${item.quantity}</span>
                    <button class="gallery-kitch-quantity-btn" onclick="galleryKitchUpdateQuantity(${item.id}, 1)" aria-label="Increase quantity">+</button>
                    <button class="gallery-kitch-quantity-btn" onclick="galleryKitchRemoveFromCart(${item.id})" style="margin-left: 10px; color: #dc2626;" aria-label="Remove item">🗑️</button>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    
    const delivery = subtotal >= 50 ? 0 : 5.99;
    const total = subtotal + delivery;
    
    subtotalEl.textContent = `CA$${subtotal.toFixed(2)}`;
    deliveryEl.textContent = delivery === 0 ? 'FREE' : `CA$${delivery.toFixed(2)}`;
    totalEl.textContent = `CA$${total.toFixed(2)}`;
}

function galleryKitchOpenCart() {
    document.getElementById('galleryKitchCartSidebar').style.right = '0';
    document.querySelector('.gallery-kitch-cart-overlay').style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    // Close mobile menu if open
    const navMenu = document.getElementById('galleryKitchNavMenu');
    if (navMenu.classList.contains('active')) {
        galleryKitchToggleMenu();
    }
}

function galleryKitchCloseCart() {
    document.getElementById('galleryKitchCartSidebar').style.right = '-400px';
    document.querySelector('.gallery-kitch-cart-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

function galleryKitchOpenReservationModal() {
    document.getElementById('galleryKitchReservationModal').classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Close mobile menu if open
    const navMenu = document.getElementById('galleryKitchNavMenu');
    if (navMenu.classList.contains('active')) {
        galleryKitchToggleMenu();
    }
}

function galleryKitchCloseReservationModal() {
    document.getElementById('galleryKitchReservationModal').classList.remove('active');
    document.body.style.overflow = '';
}

function galleryKitchCheckout() {
    if (galleryKitchCart.length === 0) {
        galleryKitchShowNotification('Your cart is empty!', 'error');
        return;
    }
    
    galleryKitchShowNotification('Proceeding to checkout...', 'success');
    galleryKitchCloseCart();
    
    // In a real app, this would redirect to checkout page
    setTimeout(() => {
        alert('Checkout functionality would be implemented here with payment gateway integration.');
    }, 500);
}

function galleryKitchShowItemDetails(itemId) {
    // Find the card element
    const card = document.querySelector(`.gallery-kitch-menu-card[data-id="${itemId}"]`);
    if (!card) return;
    
    // Extract data from the card
    const title = card.querySelector('.gallery-kitch-menu-title').textContent;
    const priceText = card.querySelector('.gallery-kitch-menu-price').textContent;
    const price = priceText.match(/CA\$([\d.]+)/)[1];
    const oldPrice = card.querySelector('.gallery-kitch-menu-old-price').textContent;
    const sold = card.querySelector('.gallery-kitch-menu-sold').textContent;
    const ratingElement = card.querySelector('.gallery-kitch-menu-rating');
    const ratingText = ratingElement.textContent;
    const seller = card.querySelector('.gallery-kitch-seller-badge').textContent;
    const badges = Array.from(card.querySelectorAll('.gallery-kitch-menu-badge')).map(badge => badge.textContent);
    const image = card.querySelector('.gallery-kitch-menu-image').src;
    
    // Parse rating
    const ratingMatch = ratingText.match(/([\d.]+)/);
    const rating = ratingMatch ? ratingMatch[1] : '4.5';
    const reviewsMatch = ratingText.match(/\((\d+)\)/);
    const reviews = reviewsMatch ? reviewsMatch[1] : '100';
    
    const modal = document.createElement('div');
    modal.className = 'gallery-kitch-reservation-modal active';
    modal.innerHTML = `
        <div class="gallery-kitch-modal-content" style="max-width: 600px;">
            <div class="gallery-kitch-modal-header">
                <h3>${title}</h3>
                <p>Item Details</p>
            </div>
            <div class="gallery-kitch-modal-body">
                <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-direction: column;">
                    <div style="width: 100%; height: 200px; border-radius: 8px; overflow: hidden;">
                        <img src="${image}" alt="${title}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1;">
                        <h4 style="margin-bottom: 10px; color: #2c5f2d;">CA$${price}</h4>
                        <p style="color: #666; margin-bottom: 10px;">${sold}</p>
                        <div class="gallery-kitch-menu-rating">
                            <span class="gallery-kitch-star">★★★★☆</span> 
                            ${rating} (${reviews} reviews)
                        </div>
                        <div class="gallery-kitch-seller-badge" style="margin-top: 10px;">⭐ ${seller}</div>
                    </div>
                </div>
                <div class="gallery-kitch-badge-container" style="margin-bottom: 20px;">
                    ${badges.map(badge => 
                        `<span class="gallery-kitch-menu-badge ${badge.includes('DEAL') || badge.includes('SALE') || badge.includes('PREMIUM') || badge.includes('SPECIAL') || badge.includes('CHEF') || badge.includes('SIGNATURE') || badge.includes('BEST') || badge.includes('POPULAR') || badge.includes('CRISPY') || badge.includes('JUICY') || badge.includes('GOURMET') ? 'gallery-kitch-badge-deal' : 'gallery-kitch-badge-local'}">${badge}</span>`
                    ).join('')}
                </div>
                <p style="line-height: 1.6; color: #333; margin-bottom: 20px;">
                    Experience this exquisite dish crafted with the finest ingredients. Perfect for special occasions or treating yourself to a gourmet experience.
                </p>
                <div class="gallery-kitch-modal-actions">
                    <button class="gallery-kitch-btn-cancel" onclick="this.closest('.gallery-kitch-reservation-modal').remove(); document.body.style.overflow=''">Close</button>
                    <button class="gallery-kitch-btn-submit" onclick="galleryKitchAddToCart(${itemId}, event); this.closest('.gallery-kitch-reservation-modal').remove(); document.body.style.overflow=''">Add to Cart</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
}

function galleryKitchShowNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = 'gallery-kitch-notification';
    notification.textContent = message;
    notification.style.background = type === 'error' ? '#dc2626' : '#2c5f2d';
    
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.gallery-kitch-notification');
    existingNotifications.forEach(n => n.remove());
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'galleryKitchSlideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function galleryKitchSetupEventListeners() {
    // Close cart when clicking outside
    document.querySelector('.gallery-kitch-cart-overlay').addEventListener('click', galleryKitchCloseCart);
    
    // Close cart with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            galleryKitchCloseCart();
            galleryKitchCloseReservationModal();
            
            // Close item detail modals
            const modals = document.querySelectorAll('.gallery-kitch-reservation-modal');
            modals.forEach(modal => {
                if (modal.id !== 'galleryKitchReservationModal') {
                    modal.remove();
                    document.body.style.overflow = '';
                }
            });
        }
    });
    
    // Prevent body scroll when modal is open
    const observer = new MutationObserver(() => {
        const hasModal = document.querySelector('.gallery-kitch-reservation-modal.active') || 
                        document.getElementById('galleryKitchCartSidebar').style.right === '0px';
        document.body.style.overflow = hasModal ? 'hidden' : '';
    });
    
    observer.observe(document.body, { attributes: true, childList: true, subtree: true });
}

function galleryKitchSetupFormValidation() {
    const form = document.getElementById('galleryKitchReservationForm');
    
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        if (galleryKitchValidateForm()) {
            galleryKitchSubmitReservation();
        }
    });
    
    // Real-time validation
    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => galleryKitchValidateField(input));
        input.addEventListener('input', () => galleryKitchClearError(input));
    });
}

function galleryKitchValidateForm() {
    let isValid = true;
    const form = document.getElementById('galleryKitchReservationForm');
    
    form.querySelectorAll('input[required], select[required]').forEach(input => {
        if (!galleryKitchValidateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function galleryKitchValidateField(field) {
    const errorId = `${field.id}Error`;
    const errorEl = document.getElementById(errorId);
    
    let isValid = true;
    let errorMessage = '';
    
    if (!field.value.trim()) {
        errorMessage = 'This field is required';
        isValid = false;
    } else if (field.id === 'galleryKitchEmail') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(field.value)) {
            errorMessage = 'Please enter a valid email address';
            isValid = false;
        }
    } else if (field.id === 'galleryKitchPhone') {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        if (!phoneRegex.test(field.value.replace(/[^\d\+]/g, ''))) {
            errorMessage = 'Please enter a valid phone number';
            isValid = false;
        }
    } else if (field.id === 'galleryKitchDate') {
        const selectedDate = new Date(field.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            errorMessage = 'Please select a future date';
            isValid = false;
        }
    }
    
    if (!isValid) {
        field.classList.add('error');
        errorEl.textContent = errorMessage;
        errorEl.classList.add('show');
    } else {
        field.classList.remove('error');
        errorEl.classList.remove('show');
    }
    
    return isValid;
}

function galleryKitchClearError(field) {
    const errorId = `${field.id}Error`;
    const errorEl = document.getElementById(errorId);
    
    field.classList.remove('error');
    errorEl.classList.remove('show');
}

function galleryKitchSubmitReservation() {
    const form = document.getElementById('galleryKitchReservationForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    // Show loading state
    const submitBtn = form.querySelector('.gallery-kitch-btn-submit');
    const originalText = submitBtn.textContent;
    submitBtn.innerHTML = '<div class="gallery-kitch-spinner"></div>';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        galleryKitchShowNotification('Reservation confirmed! We\'ll send you a confirmation email shortly.', 'success');
        galleryKitchCloseReservationModal();
        form.reset();
        
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        
        // Log reservation data (in real app, send to server)
        console.log('Reservation data:', data);
    }, 1500);
}

// Accessibility improvements
function galleryKitchHandleAccessibility() {
    // Add keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Tab') {
            document.body.classList.add('keyboard-navigation');
        }
    });
    
    document.addEventListener('mousedown', () => {
        document.body.classList.remove('keyboard-navigation');
    });
    
    // Add focus styles for keyboard navigation
    const style = document.createElement('style');
    style.textContent = `
        .keyboard-navigation *:focus {
            outline: 2px solid #2c5f2d !important;
            outline-offset: 2px !important;
        }
    `;
    document.head.appendChild(style);
}

// Initialize accessibility features
galleryKitchHandleAccessibility();

// Handle window resize
let galleryKitchResizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(galleryKitchResizeTimer);
    galleryKitchResizeTimer = setTimeout(() => {
        // Adjust layout on resize
        if (window.innerWidth > 768) {
            const navMenu = document.getElementById('galleryKitchNavMenu');
            navMenu.classList.remove('active');
            const btn = document.querySelector('.gallery-kitch-mobile-menu-btn');
            btn.textContent = '☰';
            btn.setAttribute('aria-label', 'Open menu');
        }
        
        // Update carousel buttons
        galleryKitchUpdateCarouselButtons();
    }, 250);
});

// Close mobile menu when clicking outside
document.addEventListener('click', (e) => {
    const navMenu = document.getElementById('galleryKitchNavMenu');
    const menuBtn = document.querySelector('.gallery-kitch-mobile-menu-btn');
    
    if (navMenu.classList.contains('active') && 
        !navMenu.contains(e.target) && 
        !menuBtn.contains(e.target)) {
        galleryKitchToggleMenu();
    }
});


// ======================
// Search functionality
let galleryKitchSearchTimeout;
let galleryKitchSearchResults = [];

function galleryKitchSearchItems() {
    clearTimeout(galleryKitchSearchTimeout);
    
    const searchInput = document.getElementById('galleryKitchSearchInput');
    const searchTerm = searchInput.value.trim().toLowerCase();
    
    if (searchTerm.length === 0) {
        galleryKitchHideSearchResults();
        return;
    }
    
    galleryKitchSearchTimeout = setTimeout(() => {
        galleryKitchPerformSearch(searchTerm);
    }, 300);
}

function galleryKitchPerformSearch(searchTerm = '') {
    if (!searchTerm) {
        const searchInput = document.getElementById('galleryKitchSearchInput');
        searchTerm = searchInput.value.trim().toLowerCase();
    }
    
    if (searchTerm.length === 0) {
        galleryKitchHideSearchResults();
        return;
    }
    
    const allCards = document.querySelectorAll('.gallery-kitch-menu-card');
    galleryKitchSearchResults = [];
    
    allCards.forEach(card => {
        const title = card.querySelector('.gallery-kitch-menu-title').textContent.toLowerCase();
        const categories = card.dataset.categories.toLowerCase();
        const price = card.querySelector('.gallery-kitch-menu-price').textContent.toLowerCase();
        const badges = Array.from(card.querySelectorAll('.gallery-kitch-menu-badge')).map(b => b.textContent.toLowerCase());
        const seller = card.querySelector('.gallery-kitch-seller-badge').textContent.toLowerCase();
        
        // Check if search term matches any field
        if (title.includes(searchTerm) || 
            categories.includes(searchTerm) || 
            badges.some(badge => badge.includes(searchTerm)) ||
            seller.includes(searchTerm)) {
            
            const itemData = {
                id: card.dataset.id,
                title: card.querySelector('.gallery-kitch-menu-title').textContent,
                price: card.querySelector('.gallery-kitch-menu-price').textContent,
                image: card.querySelector('.gallery-kitch-menu-image').src,
                categories: card.dataset.categories.split(',')
            };
            
            galleryKitchSearchResults.push(itemData);
        }
    });
    
    galleryKitchDisplaySearchResults();
}

function galleryKitchDisplaySearchResults() {
    const searchInput = document.getElementById('galleryKitchSearchInput');
    const searchContainer = searchInput.closest('.gallery-kitch-search-container');
    
    // Remove existing results if any
    let resultsContainer = searchContainer.querySelector('.gallery-kitch-search-results');
    if (!resultsContainer) {
        resultsContainer = document.createElement('div');
        resultsContainer.className = 'gallery-kitch-search-results';
        searchContainer.appendChild(resultsContainer);
    }
    
    if (galleryKitchSearchResults.length === 0) {
        resultsContainer.innerHTML = `
            <div class="gallery-kitch-no-results">
                No items found matching your search.
            </div>
        `;
    } else {
        let html = '';
        galleryKitchSearchResults.slice(0, 10).forEach(item => {
            const mainCategory = item.categories[0];
            html += `
                <div class="gallery-kitch-search-result-item" onclick="galleryKitchGoToItem(${item.id})">
                    <img src="${item.image}" alt="${item.title}" class="gallery-kitch-search-result-img">
                    <div class="gallery-kitch-search-result-details">
                        <div class="gallery-kitch-search-result-title">${item.title}</div>
                        <div class="gallery-kitch-search-result-price">${item.price}</div>
                        <div class="gallery-kitch-search-result-category">${mainCategory}</div>
                    </div>
                </div>
            `;
        });
        
        resultsContainer.innerHTML = html;
    }
    
    resultsContainer.classList.add('active');
}

function galleryKitchHideSearchResults() {
    const searchInput = document.getElementById('galleryKitchSearchInput');
    const searchContainer = searchInput.closest('.gallery-kitch-search-container');
    const resultsContainer = searchContainer.querySelector('.gallery-kitch-search-results');
    
    if (resultsContainer) {
        resultsContainer.classList.remove('active');
        setTimeout(() => {
            if (resultsContainer && !resultsContainer.classList.contains('active')) {
                resultsContainer.remove();
            }
        }, 300);
    }
}

function galleryKitchGoToItem(itemId) {
    const card = document.querySelector(`.gallery-kitch-menu-card[data-id="${itemId}"]`);
    if (card) {
        // Hide search results
        galleryKitchHideSearchResults();
        
        // Clear search input
        document.getElementById('galleryKitchSearchInput').value = '';
        
        // Scroll to the item
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Highlight the item temporarily
        card.style.boxShadow = '0 0 0 3px rgba(44, 95, 45, 0.3)';
        card.style.transition = 'box-shadow 0.3s';
        
        setTimeout(() => {
            card.style.boxShadow = '';
        }, 2000);
        
        // Show item details
        setTimeout(() => {
            galleryKitchShowItemDetails(parseInt(itemId));
        }, 500);
    }
}

// Close search results when clicking outside
document.addEventListener('click', (e) => {
    const searchContainer = document.querySelector('.gallery-kitch-search-container');
    const searchResults = document.querySelector('.gallery-kitch-search-results');
    
    if (searchResults && searchResults.classList.contains('active') && 
        !searchContainer.contains(e.target)) {
        galleryKitchHideSearchResults();
    }
});

// Close search results with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        galleryKitchHideSearchResults();
    }
});

// Add focus event to show results when focusing on input
document.getElementById('galleryKitchSearchInput').addEventListener('focus', function() {
    if (this.value.trim().length > 0) {
        galleryKitchPerformSearch(this.value.trim());
    }
});

// Update event listeners to include search
function galleryKitchSetupEventListeners() {
    // Close cart when clicking outside
    document.querySelector('.gallery-kitch-cart-overlay').addEventListener('click', galleryKitchCloseCart);
    
    // Close cart with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            galleryKitchCloseCart();
            galleryKitchCloseReservationModal();
            galleryKitchHideSearchResults();
            
            // Close item detail modals
            const modals = document.querySelectorAll('.gallery-kitch-reservation-modal');
            modals.forEach(modal => {
                if (modal.id !== 'galleryKitchReservationModal') {
                    modal.remove();
                    document.body.style.overflow = '';
                }
            });
        }
    });
    
    // Prevent body scroll when modal is open
    const observer = new MutationObserver(() => {
        const hasModal = document.querySelector('.gallery-kitch-reservation-modal.active') || 
                    document.getElementById('galleryKitchCartSidebar').style.right === '0px';
        document.body.style.overflow = hasModal ? 'hidden' : '';
    });
    
    observer.observe(document.body, { attributes: true, childList: true, subtree: true });
}