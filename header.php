<?php
/**
 * Header template for the GalleryKitch theme.
 * @package GalleryKitch
 * 
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <div class="gallery-kitch-top-bar">
        <div class="gallery-kitch-top-bar-content">
            <div class="gallery-kitch-top-bar-item">Open Daily: 11:00 AM - 11:00 PM</div>
            <div class="gallery-kitch-top-bar-item">Free Delivery on Orders Over $50</div>
            <div class="gallery-kitch-top-bar-item">Call Us: (555) 123-4567</div>
        </div>
    </div>

    <div class="gallery-kitch-header">
        <div class="gallery-kitch-header-content">
            <div class="gallery-kitch-logo">Gallery<span>Kitch</span></div>
            <button class="gallery-kitch-mobile-menu-btn" onclick="galleryKitchToggleMenu()" aria-label="Toggle menu">☰</button>
            <div class="gallery-kitch-nav-menu" id="galleryKitchNavMenu">
                <a href="#menu" onclick="galleryKitchSmoothScroll('menu')">Menu</a>
                <a href="#about" onclick="galleryKitchSmoothScroll('about')">About Us</a>
                <a href="#reservations" onclick="galleryKitchOpenReservationModal()">Reservations</a>
                <a href="#events" onclick="galleryKitchSmoothScroll('events')">Events</a>
                <a href="#contact" onclick="galleryKitchSmoothScroll('contact')">Contact</a>
            </div>
            <div class="gallery-kitch-header-actions">
                <div onclick="galleryKitchOpenCart()" id="galleryKitchCartButton">Cart (0)</div>
                <div class="gallery-kitch-search-container">
                    <input type="text" 
                        class="gallery-kitch-search-input" 
                        placeholder="Search menu items..."
                        id="galleryKitchSearchInput"
                        onkeyup="galleryKitchSearchItems()">
                    <button class="gallery-kitch-search-btn" onclick="galleryKitchPerformSearch()">🔍</button>
                </div>
            </div>
        </div>
    </div>