<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue styles
 */
function gallery_kitch_assets() {
    wp_enqueue_style(
        'gallery-kitch-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'gallery_kitch_assets' );
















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
        'cart_url' => wc_get_cart_url(),
        'cart_fragment_url' => admin_url( 'admin-ajax.php?action=gallery_kitch_cart_count' ),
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





// Shop page =====================


// Cart page =====================

// Define Constants
define('MODERNSHOP_VERSION', '1.0.0');
define('MODERNSHOP_DIR', get_template_directory());
define('MODERNSHOP_URI', get_template_directory_uri());

// Theme Setup
function modernshop_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('custom-logo');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    
    // Register menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'modernshop'),
        'footer'  => __('Footer Menu', 'modernshop'),
        'mobile'  => __('Mobile Menu', 'modernshop'),
    ));
    
    // Image sizes
    add_image_size('modernshop-product', 400, 400, true);
    add_image_size('modernshop-hero', 1920, 800, true);
}
add_action('after_setup_theme', 'modernshop_setup');

// Enqueue Scripts & Styles
function modernshop_scripts() {
    // Styles
    wp_enqueue_style('modernshop-style', get_stylesheet_uri(), array(), MODERNSHOP_VERSION);
    wp_enqueue_style('modernshop-main', MODERNSHOP_URI . '/assets/css/main.css', array(), MODERNSHOP_VERSION);
    
    // Google Fonts
    wp_enqueue_style('modernshop-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Inter:wght@300;400;500;600&display=swap');
    
    // Scripts
    wp_enqueue_script('modernshop-main', MODERNSHOP_URI . '/assets/js/main.js', array('jquery'), MODERNSHOP_VERSION, true);
    
    // WooCommerce scripts
    if (class_exists('WooCommerce')) {
        wp_enqueue_script('modernshop-woocommerce', MODERNSHOP_URI . '/assets/js/woocommerce.js', array('jquery'), MODERNSHOP_VERSION, true);
    }
    
    // Localize script
    wp_localize_script('modernshop-main', 'modernshop_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('modernshop_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'modernshop_scripts');

// Elementor Location Support
function modernshop_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_location('header');
    $elementor_theme_manager->register_location('footer');
}
add_action('elementor/theme/register_locations', 'modernshop_register_elementor_locations');











/**
 * Custom functions for ModernShop theme
 *
 * @package ModernShop
 */

// Helper function: Get theme option with default
function modernshop_get_option($option, $default = '') {
    $value = get_theme_mod($option, $default);
    return !empty($value) ? $value : $default;
}

// Helper function: Get post meta with default
function modernshop_get_meta($post_id, $key, $default = '') {
    $value = get_post_meta($post_id, $key, true);
    return !empty($value) ? $value : $default;
}

// Display post date
function modernshop_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
    if (get_the_time('U') !== get_the_modified_time('U')) {
        $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
    }

    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date()),
        esc_attr(get_the_modified_date(DATE_W3C)),
        esc_html(get_the_modified_date())
    );

    printf(
        '<span class="posted-on">%s <a href="%s" rel="bookmark">%s</a></span>',
        '<i class="far fa-calendar"></i>',
        esc_url(get_permalink()),
        $time_string
    );
}

// Display post author
function modernshop_posted_by() {
    printf(
        '<span class="byline">%s <span class="author vcard"><a class="url fn n" href="%s">%s</a></span></span>',
        '<i class="far fa-user"></i>',
        esc_url(get_author_posts_url(get_the_author_meta('ID'))),
        esc_html(get_the_author())
    );
}

// Display post categories
function modernshop_posted_in() {
    $categories_list = get_the_category_list(__(', ', 'modernshop'));
    if ($categories_list) {
        printf(
            '<span class="cat-links">%s %s</span>',
            '<i class="far fa-folder"></i>',
            $categories_list
        );
    }
}

// Display post tags
function modernshop_tagged_with() {
    $tags_list = get_the_tag_list('', __(', ', 'modernshop'));
    if ($tags_list) {
        printf(
            '<span class="tags-links">%s %s</span>',
            '<i class="fas fa-tags"></i>',
            $tags_list
        );
    }
}

// Display comments link
function modernshop_comments_link() {
    if (!post_password_required() && (comments_open() || get_comments_number())) {
        echo '<span class="comments-link">';
        echo '<i class="far fa-comment"></i> ';
        comments_popup_link(
            __('Leave a comment', 'modernshop'),
            __('1 Comment', 'modernshop'),
            __('% Comments', 'modernshop')
        );
        echo '</span>';
    }
}

// Display entry footer
function modernshop_entry_footer() {
    // Edit post link
    edit_post_link(
        sprintf(
            wp_kses(
                __('Edit <span class="screen-reader-text">%s</span>', 'modernshop'),
                array(
                    'span' => array(
                        'class' => array(),
                    ),
                )
            ),
            wp_kses_post(get_the_title())
        ),
        '<span class="edit-link">',
        '</span>'
    );
}

// Get social share buttons
function modernshop_social_share($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $url = urlencode(get_permalink($post_id));
    $title = urlencode(get_the_title($post_id));
    $image = urlencode(get_the_post_thumbnail_url($post_id, 'full'));
    
    $social_links = array(
        'facebook' => array(
            'url' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
            'icon' => 'fab fa-facebook-f',
            'label' => __('Share on Facebook', 'modernshop'),
        ),
        'twitter' => array(
            'url' => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
            'icon' => 'fab fa-twitter',
            'label' => __('Share on Twitter', 'modernshop'),
        ),
        'pinterest' => array(
            'url' => "https://pinterest.com/pin/create/button/?url={$url}&media={$image}&description={$title}",
            'icon' => 'fab fa-pinterest-p',
            'label' => __('Pin it', 'modernshop'),
        ),
        'linkedin' => array(
            'url' => "https://www.linkedin.com/shareArticle?mini=true&url={$url}&title={$title}",
            'icon' => 'fab fa-linkedin-in',
            'label' => __('Share on LinkedIn', 'modernshop'),
        ),
        'whatsapp' => array(
            'url' => "https://api.whatsapp.com/send?text={$title}%20{$url}",
            'icon' => 'fab fa-whatsapp',
            'label' => __('Share on WhatsApp', 'modernshop'),
        ),
    );
    
    $output = '<div class="social-share">';
    $output .= '<span class="social-share-label">' . __('Share:', 'modernshop') . '</span>';
    $output .= '<div class="social-share-buttons">';
    
    foreach ($social_links as $network => $data) {
        $output .= sprintf(
            '<a href="%s" class="social-share-button social-share-%s" target="_blank" rel="noopener noreferrer" aria-label="%s">',
            esc_url($data['url']),
            esc_attr($network),
            esc_attr($data['label'])
        );
        $output .= '<i class="' . esc_attr($data['icon']) . '"></i>';
        $output .= '</a>';
    }
    
    $output .= '</div></div>';
    
    return $output;
}

// Get breadcrumbs
function modernshop_breadcrumbs() {
    if (function_exists('yoast_breadcrumb') && !is_front_page()) {
        yoast_breadcrumb('<nav class="breadcrumbs">', '</nav>');
        return;
    }
    
    // Custom breadcrumbs fallback
    $sep = ' <span class="breadcrumb-separator">/</span> ';
    
    echo '<nav class="breadcrumbs">';
    
    if (!is_front_page()) {
        echo '<a href="' . home_url() . '">' . __('Home', 'modernshop') . '</a>' . $sep;
    }
    
    if (is_category() || is_single()) {
        $categories = get_the_category();
        if ($categories) {
            echo '<a href="' . get_category_link($categories[0]->term_id) . '">' . $categories[0]->name . '</a>' . $sep;
        }
        
        if (is_single()) {
            the_title();
        }
    } elseif (is_page()) {
        the_title();
    } elseif (is_search()) {
        printf(__('Search Results for: %s', 'modernshop'), get_search_query());
    } elseif (is_404()) {
        echo __('404 - Page Not Found', 'modernshop');
    }
    
    echo '</nav>';
}

// Get pagination
function modernshop_pagination() {
    global $wp_query;
    
    $big = 999999999; // need an unlikely integer
    
    $pages = paginate_links(array(
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => max(1, get_query_var('paged')),
        'total'     => $wp_query->max_num_pages,
        'type'      => 'array',
        'prev_text' => '<i class="fas fa-chevron-left"></i>',
        'next_text' => '<i class="fas fa-chevron-right"></i>',
    ));
    
    if (is_array($pages)) {
        echo '<nav class="pagination">';
        echo '<ul class="page-numbers">';
        
        foreach ($pages as $page) {
            echo '<li>' . $page . '</li>';
        }
        
        echo '</ul>';
        echo '</nav>';
    }
}

// Get related posts
function modernshop_related_posts($post_id = null, $limit = 3) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $categories = wp_get_post_categories($post_id);
    $tags = wp_get_post_tags($post_id);
    
    if (!$categories && !$tags) {
        return false;
    }
    
    $args = array(
        'post__not_in'   => array($post_id),
        'posts_per_page' => $limit,
        'post_type'      => 'post',
        'post_status'    => 'publish',
    );
    
    if ($categories) {
        $args['category__in'] = $categories;
    }
    
    if ($tags) {
        $args['tag__in'] = wp_list_pluck($tags, 'term_id');
    }
    
    $related_posts = new WP_Query($args);
    
    if ($related_posts->have_posts()) {
        echo '<div class="related-posts">';
        echo '<h3 class="related-posts-title">' . __('Related Posts', 'modernshop') . '</h3>';
        echo '<div class="related-posts-grid">';
        
        while ($related_posts->have_posts()) {
            $related_posts->the_post();
            ?>
            <article class="related-post">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="related-post-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="related-post-content">
                    <h4 class="related-post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h4>
                    <div class="related-post-meta">
                        <?php modernshop_posted_on(); ?>
                    </div>
                </div>
            </article>
            <?php
        }
        
        echo '</div></div>';
        wp_reset_postdata();
    }
}

// Get post reading time
function modernshop_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // 200 words per minute
    
    if ($reading_time == 0) {
        $reading_time = 1;
    }
    
    printf(
        '<span class="reading-time"><i class="far fa-clock"></i> %s %s</span>',
        $reading_time,
        _n('min read', 'min read', $reading_time, 'modernshop')
    );
}

// Get estimated delivery date
function modernshop_estimated_delivery($days = 3) {
    $delivery_date = date_i18n('l, F j', strtotime("+{$days} weekdays"));
    
    printf(
        '<span class="estimated-delivery"><i class="fas fa-shipping-fast"></i> %s: %s</span>',
        __('Estimated Delivery', 'modernshop'),
        $delivery_date
    );
}

// Get product stock status with custom messages
function modernshop_product_stock_status() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    $stock_quantity = $product->get_stock_quantity();
    $stock_status = $product->get_stock_status();
    
    if ($stock_status === 'instock') {
        if ($stock_quantity > 10) {
            echo '<span class="stock-status in-stock"><i class="fas fa-check-circle"></i> ' . __('In Stock', 'modernshop') . '</span>';
        } elseif ($stock_quantity > 0) {
            echo '<span class="stock-status low-stock"><i class="fas fa-exclamation-circle"></i> ' . sprintf(__('Only %d left in stock', 'modernshop'), $stock_quantity) . '</span>';
        } else {
            echo '<span class="stock-status in-stock"><i class="fas fa-check-circle"></i> ' . __('In Stock', 'modernshop') . '</span>';
        }
    } elseif ($stock_status === 'outofstock') {
        echo '<span class="stock-status out-of-stock"><i class="fas fa-times-circle"></i> ' . __('Out of Stock', 'modernshop') . '</span>';
    } elseif ($stock_status === 'onbackorder') {
        echo '<span class="stock-status on-backorder"><i class="fas fa-clock"></i> ' . __('Available on backorder', 'modernshop') . '</span>';
    }
}

// Get product rating with stars
function modernshop_product_rating($product_id = null) {
    if (!$product_id) {
        global $product;
        $product_id = $product->get_id();
    }
    
    $product = wc_get_product($product_id);
    $rating_count = $product->get_rating_count();
    $average_rating = $product->get_average_rating();
    
    if ($rating_count > 0) {
        echo '<div class="product-rating">';
        echo wc_get_rating_html($average_rating, $rating_count);
        echo '<span class="rating-count">(' . $rating_count . ')</span>';
        echo '</div>';
    }
}

// Get product attributes list
function modernshop_product_attributes() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    $attributes = $product->get_attributes();
    
    if ($attributes) {
        echo '<ul class="product-attributes">';
        foreach ($attributes as $attribute) {
            $name = $attribute->get_name();
            $options = $attribute->get_options();
            
            if (!empty($options)) {
                echo '<li>';
                echo '<strong>' . wc_attribute_label($name) . ':</strong> ';
                echo implode(', ', array_map('esc_html', $options));
                echo '</li>';
            }
        }
        echo '</ul>';
    }
}

// Get product specifications
function modernshop_product_specifications() {
    $specs = array(
        'weight'     => __('Weight', 'modernshop'),
        'dimensions' => __('Dimensions', 'modernshop'),
        'sku'        => __('SKU', 'modernshop'),
        'categories' => __('Categories', 'modernshop'),
        'tags'       => __('Tags', 'modernshop'),
    );
    
    global $product;
    
    if (!$product) {
        return;
    }
    
    echo '<div class="product-specifications">';
    
    foreach ($specs as $key => $label) {
        $value = '';
        
        switch ($key) {
            case 'weight':
                $weight = $product->get_weight();
                if ($weight) {
                    $value = wc_format_weight($weight);
                }
                break;
                
            case 'dimensions':
                $dimensions = $product->get_dimensions(false);
                if ($dimensions) {
                    $value = wc_format_dimensions($dimensions);
                }
                break;
                
            case 'sku':
                $value = $product->get_sku();
                break;
                
            case 'categories':
                $value = wc_get_product_category_list($product->get_id(), ', ');
                break;
                
            case 'tags':
                $value = wc_get_product_tag_list($product->get_id(), ', ');
                break;
        }
        
        if ($value) {
            echo '<div class="spec-row">';
            echo '<span class="spec-label">' . $label . ':</span>';
            echo '<span class="spec-value">' . $value . '</span>';
            echo '</div>';
        }
    }
    
    echo '</div>';
}

// Get product gallery images
function modernshop_product_gallery() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    $attachment_ids = $product->get_gallery_image_ids();
    
    if ($attachment_ids && $product->get_image_id()) {
        echo '<div class="product-gallery-thumbnails">';
        foreach ($attachment_ids as $attachment_id) {
            echo wp_get_attachment_image($attachment_id, 'thumbnail');
        }
        echo '</div>';
    }
}

// Get product upsells
function modernshop_product_upsells() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    $upsells = $product->get_upsell_ids();
    
    if ($upsells) {
        echo '<div class="product-upsells">';
        echo '<h3>' . __('You may also like', 'modernshop') . '</h3>';
        echo '<div class="upsells-grid">';
        
        foreach ($upsells as $upsell_id) {
            $upsell_product = wc_get_product($upsell_id);
            if ($upsell_product) {
                echo '<div class="upsell-product">';
                echo '<a href="' . get_permalink($upsell_id) . '">';
                echo $upsell_product->get_image();
                echo '<h4>' . $upsell_product->get_name() . '</h4>';
                echo '<span class="price">' . $upsell_product->get_price_html() . '</span>';
                echo '</a>';
                echo '</div>';
            }
        }
        
        echo '</div></div>';
    }
}

// Get product cross-sells
function modernshop_product_cross_sells() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    $cross_sells = $product->get_cross_sell_ids();
    
    if ($cross_sells) {
        echo '<div class="product-cross-sells">';
        echo '<h3>' . __('Frequently bought together', 'modernshop') . '</h3>';
        echo '<div class="cross-sells-grid">';
        
        foreach ($cross_sells as $cross_sell_id) {
            $cross_sell_product = wc_get_product($cross_sell_id);
            if ($cross_sell_product) {
                echo '<div class="cross-sell-product">';
                echo '<a href="' . get_permalink($cross_sell_id) . '">';
                echo $cross_sell_product->get_image();
                echo '<h4>' . $cross_sell_product->get_name() . '</h4>';
                echo '<span class="price">' . $cross_sell_product->get_price_html() . '</span>';
                echo '</a>';
                echo '</div>';
            }
        }
        
        echo '</div></div>';
    }
}

// Get recently viewed products
function modernshop_recently_viewed_products($limit = 4) {
    $viewed_products = !empty($_COOKIE['woocommerce_recently_viewed']) 
        ? (array) explode('|', wp_unslash($_COOKIE['woocommerce_recently_viewed'])) 
        : array();
    
    $viewed_products = array_reverse(array_filter(array_map('absint', $viewed_products)));
    
    if (empty($viewed_products)) {
        return;
    }
    
    $product_ids = array_slice($viewed_products, 0, $limit);
    
    $args = array(
        'post_type'      => 'product',
        'post__in'       => $product_ids,
        'posts_per_page' => $limit,
        'orderby'        => 'post__in',
    );
    
    $products = new WP_Query($args);
    
    if ($products->have_posts()) {
        echo '<div class="recently-viewed-products">';
        echo '<h3>' . __('Recently Viewed', 'modernshop') . '</h3>';
        echo '<div class="recently-viewed-grid">';
        
        while ($products->have_posts()) {
            $products->the_post();
            wc_get_template_part('content', 'product');
        }
        
        echo '</div></div>';
        wp_reset_postdata();
    }
}




// Product delivery date =====================
add_filter( 'woocommerce_product_data_tabs', 'gallerykitch_add_delivery_date_tab' );
function gallerykitch_add_delivery_date_tab( $tabs ) {

    $tabs['delivery_date'] = array(
        'label'    => __( 'Delivery Date', 'gallery-kitch' ),
        'target'   => 'delivery_date_product_data',
        'priority' => 50,
    );

    return $tabs;
}
add_action( 'woocommerce_product_data_panels', 'gallerykitch_delivery_date_tab_content' );
function gallerykitch_delivery_date_tab_content() {
    ?>
    <div id="delivery_date_product_data" class="panel woocommerce_options_panel">
        <div class="options_group">
            <?php
            woocommerce_wp_text_input( array(
                'id'          => '_delivery_date',
                'label'       => __( 'Delivery Date', 'gallery-kitch' ),
                'placeholder' => 'e.g. 25 December 2025',
                'default'     => 'Enter delivery date',
                'desc_tip'    => true,
                'description' => __( 'Enter delivery date for this product.', 'gallery-kitch' ),
            ) );
            ?>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_process_product_meta', 'gallerykitch_save_delivery_date' );
function gallerykitch_save_delivery_date( $post_id ) {

    if ( isset( $_POST['_delivery_date'] ) ) {
        update_post_meta(
            $post_id,
            '_delivery_date',
            sanitize_text_field( $_POST['_delivery_date'] )
        );
    }
}


// Front page product add to cart btn =====================
add_action( 'wp_ajax_gallery_kitch_add_to_cart', 'gallery_kitch_add_to_cart' );
add_action( 'wp_ajax_nopriv_gallery_kitch_add_to_cart', 'gallery_kitch_add_to_cart' );
function gallery_kitch_add_to_cart() {
    if ( ! isset( $_POST['product_id'] ) ) {
        wp_send_json_error();
    }

    $product_id = absint( $_POST['product_id'] );

    if ( WC()->cart->add_to_cart( $product_id ) ) {
        wp_send_json_success();
    } else {
        wp_send_json_error();
    }
}
// Cart Count
add_action( 'wp_ajax_gallery_kitch_cart_count', 'gallery_kitch_cart_count' );
add_action( 'wp_ajax_nopriv_gallery_kitch_cart_count', 'gallery_kitch_cart_count' );
function gallery_kitch_cart_count() {
    wp_send_json( array(
        'count' => WC()->cart->get_cart_contents_count()
    ));
}

// Header cart and search =====================
// Header cart and search =====================
