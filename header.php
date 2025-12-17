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
            <a href="/"><div class="gallery-kitch-logo">Gallery<span>Kitch</span></div></a>
            <button class="gallery-kitch-mobile-menu-btn" onclick="galleryKitchToggleMenu()" aria-label="Toggle menu">☰</button>
            <div class="gallery-kitch-nav-menu" id="galleryKitchNavMenu">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'gallery-kitch-primary-menu',
                    'fallback_cb'    => '__return_false',
                    'depth'          => 2,
                ) );
                ?>
                <!-- <a href="#menu">Menu</a>
                <a href="#about">About Us</a>
                <a href="#reservations">Reservations</a>
                <a href="#events">Events</a>
                <a href="#contact">Contact</a> -->
            </div>
            <div class="gallery-kitch-header-actions">
                <div id="galleryKitchCartButton">
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="gallery-kitch-cart-link">
    🛒 Cart (<span class="gallery-kitch-cart-count">
        <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
    </span>)
</a>

                </div>
                <div class="gallery-kitch-search-container">
                    <input type="text" 
                        class="gallery-kitch-search-input" 
                        placeholder="Search menu items..."
                        id="galleryKitchSearchInput">
                    <button class="gallery-kitch-search-btn">🔍</button>
                </div>
            </div>

        </div>
    </div>