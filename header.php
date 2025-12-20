<?php
/**
 * Header template for the GalleryKitch theme.
 * @package GalleryKitch
 */

// Get theme settings
$settings = get_option('gallerykitch_settings', array());
$top_bar_enable = isset($settings['top_bar_enable']) ? $settings['top_bar_enable'] : true;
$top_bar_hours = isset($settings['top_bar_hours']) ? $settings['top_bar_hours'] : 'Open Daily: 11:00 AM - 11:00 PM';
$top_bar_delivery = isset($settings['top_bar_delivery']) ? $settings['top_bar_delivery'] : 'Free Delivery on Orders Over $50';
$top_bar_phone = isset($settings['top_bar_phone_display']) ? $settings['top_bar_phone_display'] : 'Call Us: (555) 123-4567';
$logo_part1 = isset($settings['logo_text_part1']) ? $settings['logo_text_part1'] : 'Gallery';
$logo_part2 = isset($settings['logo_text_part2']) ? $settings['logo_text_part2'] : 'Kitch';
$show_search = isset($settings['show_search']) ? $settings['show_search'] : true;
$search_placeholder = isset($settings['search_placeholder']) ? $settings['search_placeholder'] : 'Search menu items...';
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

    <?php if ($top_bar_enable) : ?>
    <div class="gallery-kitch-top-bar">
        <div class="gallery-kitch-top-bar-content">
            <?php if (!empty($top_bar_hours)) : ?>
                <div class="gallery-kitch-top-bar-item"><?php echo esc_html($top_bar_hours); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($top_bar_delivery)) : ?>
                <div class="gallery-kitch-top-bar-item"><?php echo esc_html($top_bar_delivery); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($top_bar_phone)) : ?>
                <div class="gallery-kitch-top-bar-item"><?php echo esc_html($top_bar_phone); ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="gallery-kitch-header">
        <div class="gallery-kitch-header-content">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <div class="gallery-kitch-logo">
                    <?php echo esc_html($logo_part1); ?><span><?php echo esc_html($logo_part2); ?></span>
                </div>
            </a>
            
            <button class="gallery-kitch-mobile-menu-btn" onclick="galleryKitchToggleMenu()" aria-label="Toggle menu">☰</button>
            
            <div class="gallery-kitch-nav-menu" id="galleryKitchNavMenu">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'gallery-kitch-primary-menu',
                    'fallback_cb'    => '__return_false',
                    'depth'          => 2,
                ));
                ?>
            </div>
            
            <div class="gallery-kitch-header-actions">
                <div id="galleryKitchCartButton">
                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="gallery-kitch-cart-link">
                        🛒 Cart (<span class="gallery-kitch-cart-count">
                            <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
                        </span>)
                    </a>
                </div>
                
                <?php if ($show_search) : ?>
                <div class="gallery-kitch-search-container">
                    <input type="text" 
                        class="gallery-kitch-search-input" 
                        placeholder="<?php echo esc_attr($search_placeholder); ?>"
                        id="galleryKitchSearchInput">
                    <button class="gallery-kitch-search-btn">🔍</button>
                    <div class="gallery-kitch-search-results" id="galleryKitchSearchResults"></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>