<?php
/**
 * Gallery Kitch Ecommerce Theme Functions
 */
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}




// Theme setup and basic functionality
function gallery_kitch_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'gallery-kitch'),
        'footer' => __('Footer Menu', 'gallery-kitch'),
        'mobile' => __('Mobile Menu', 'gallery-kitch'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'gallery_kitch_setup');

// Enqueue scripts and styles
function gallery_kitch_scripts() {
    // Styles
    wp_enqueue_style('gallery-kitch-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_style('gallery-kitch-base', get_template_directory_uri() . '/assets/css/base.css', array(), filemtime(get_template_directory() . '/assets/css/base.css'));
    wp_enqueue_style('gallery-kitch-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array(), filemtime(get_template_directory() . '/assets/css/woocommerce.css'));
    
    // Google Fonts
    wp_enqueue_style('gallery-kitch-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap', array(), null);
    
    // Scripts
    wp_enqueue_script('gallery-kitch-theme', get_template_directory_uri() . '/assets/js/theme.js', array('jquery'), filemtime(get_template_directory() . '/assets/js/theme.js'), true);
    
    // Localize for AJAX
    wp_localize_script('gallery-kitch-theme', 'gallery_kitch_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('gallery_kitch_nonce')
    ));
    
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'gallery_kitch_scripts');

// Register widget areas
function gallery_kitch_widgets_init() {
    // Sidebar
    register_sidebar(array(
        'name' => __('Sidebar', 'gallery-kitch'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'gallery-kitch'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    // Footer widgets
    register_sidebar(array(
        'name' => __('Footer Widgets', 'gallery-kitch'),
        'id' => 'footer-widgets',
        'description' => __('Add widgets here to appear in your footer.', 'gallery-kitch'),
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="footer-widget-title">',
        'after_title' => '</h4>',
    ));
    
    // Shop sidebar
    register_sidebar(array(
        'name' => __('Shop Sidebar', 'gallery-kitch'),
        'id' => 'shop-sidebar',
        'description' => __('Add widgets here to appear in your shop sidebar.', 'gallery-kitch'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'gallery_kitch_widgets_init');

// WooCommerce specific functions
function gallery_kitch_woocommerce_setup() {
    // Remove WooCommerce default styles
    add_filter('woocommerce_enqueue_styles', '__return_empty_array');
    
    // Add custom WooCommerce support
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width' => 600,
        'product_grid' => array(
            'default_rows' => 3,
            'min_rows' => 2,
            'max_rows' => 8,
            'default_columns' => 4,
            'min_columns' => 2,
            'max_columns' => 6,
        ),
    ));
    
    // Remove breadcrumb from default position
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
    
    // Remove default WooCommerce sidebar
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
}
add_action('after_setup_theme', 'gallery_kitch_woocommerce_setup');

// Add custom image sizes
function gallery_kitch_image_sizes() {
    add_image_size('gallery_kitch_product_single', 600, 600, true);
    add_image_size('gallery_kitch_product_thumbnail', 300, 300, true);
    add_image_size('gallery_kitch_product_grid', 400, 400, true);
    add_image_size('gallery_kitch_blog_large', 800, 500, true);
    add_image_size('gallery_kitch_blog_medium', 400, 300, true);
}
add_action('after_setup_theme', 'gallery_kitch_image_sizes');

// Customize WooCommerce breadcrumb
function gallery_kitch_woocommerce_breadcrumb($defaults) {
    $defaults['delimiter'] = ' <span class="breadcrumb-separator">›</span> ';
    $defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" itemprop="breadcrumb">';
    $defaults['wrap_after'] = '</nav>';
    $defaults['home'] = __('Home', 'gallery-kitch');
    return $defaults;
}
add_filter('woocommerce_breadcrumb_defaults', 'gallery_kitch_woocommerce_breadcrumb');

// Change number of products per row
function gallery_kitch_loop_columns() {
    return 3; // 3 products per row
}
add_filter('loop_shop_columns', 'gallery_kitch_loop_columns', 20);

// Change number of related products
function gallery_kitch_related_products_args($args) {
    $args['posts_per_page'] = 3;
    $args['columns'] = 3;
    return $args;
}
add_filter('woocommerce_output_related_products_args', 'gallery_kitch_related_products_args');

// Add to cart AJAX function
function gallery_kitch_ajax_add_to_cart() {
    check_ajax_referer('gallery_kitch_nonce', 'security');
    
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($product_id > 0) {
        WC()->cart->add_to_cart($product_id, $quantity);
        echo wp_json_encode(array(
            'success' => true,
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
        ));
    } else {
        echo wp_json_encode(array('success' => false));
    }
    wp_die();
}
add_action('wp_ajax_gallery_kitch_ajax_add_to_cart', 'gallery_kitch_ajax_add_to_cart');
add_action('wp_ajax_nopriv_gallery_kitch_ajax_add_to_cart', 'gallery_kitch_ajax_add_to_cart');

// Custom login page styling
function gallery_kitch_login_styles() {
    wp_enqueue_style('gallery-kitch-login', get_template_directory_uri() . '/assets/css/login.css', array(), '1.0.0');
}
add_action('login_enqueue_scripts', 'gallery_kitch_login_styles');

// Customize admin dashboard
function gallery_kitch_admin_styles() {
    wp_enqueue_style('gallery-kitch-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0.0');
}
add_action('admin_enqueue_scripts', 'gallery_kitch_admin_styles');

// Add theme options page
function gallery_kitch_theme_options() {
    add_theme_page(
        __('Gallery Kitch Options', 'gallery-kitch'),
        __('Theme Options', 'gallery-kitch'),
        'manage_options',
        'gallery-kitch-options',
        'gallery_kitch_options_page'
    );
}
add_action('admin_menu', 'gallery_kitch_theme_options');

function gallery_kitch_options_page() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html__('Gallery Kitch Theme Options', 'gallery-kitch'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('gallery_kitch_options');
            do_settings_sections('gallery_kitch_options');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

// Security enhancements
// function gallery_kitch_security_headers() {
//     header('X-Frame-Options: SAMEORIGIN');
//     header('X-Content-Type-Options: nosniff');
//     header('X-XSS-Protection: 1; mode=block');
// }
// add_action('send_headers', 'gallery_kitch_security_headers');

// Disable XML-RPC for security
function gallery_kitch_disable_xmlrpc() {
    add_filter('xmlrpc_enabled', '__return_false');
}
add_action('init', 'gallery_kitch_disable_xmlrpc');

// Remove WordPress version number for security
function gallery_kitch_remove_version() {
    return '';
}
add_filter('the_generator', 'gallery_kitch_remove_version');

// Clean up wp_head
function gallery_kitch_cleanup_head() {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'index_rel_link');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
    remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
}
add_action('init', 'gallery_kitch_cleanup_head');

// Custom excerpt length
function gallery_kitch_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'gallery_kitch_excerpt_length');

// Custom excerpt more
function gallery_kitch_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'gallery_kitch_excerpt_more');

// Add body classes
function gallery_kitch_body_classes($classes) {
    if (is_singular()) {
        $classes[] = 'singular';
    }
    
    if (class_exists('WooCommerce') && is_woocommerce()) {
        $classes[] = 'woocommerce-page';
    }
    
    return $classes;
}
add_filter('body_class', 'gallery_kitch_body_classes');

// Utility function: Get theme option
function gallery_kitch_get_option($option, $default = '') {
    return get_theme_mod($option, $default);
}

// Utility function: Check if WooCommerce is active
function gallery_kitch_is_woocommerce_active() {
    return class_exists('WooCommerce');
}

// Utility function: Get cart count
function gallery_kitch_get_cart_count() {
    if (class_exists('WooCommerce')) {
        return WC()->cart->get_cart_contents_count();
    }
    return 0;
}

// Load text domain for translations
function gallery_kitch_load_textdomain() {
    load_theme_textdomain('gallery-kitch', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'gallery_kitch_load_textdomain');

