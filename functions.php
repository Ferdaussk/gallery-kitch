<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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
    wp_enqueue_style('gallery-kitch-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_style('gallery-kitch-base', get_template_directory_uri() . '/assets/css/base.css', array(), filemtime(get_template_directory() . '/assets/css/base.css'));
    wp_enqueue_style('gallery-kitch-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap', array(), null);
    wp_enqueue_script('gallery-kitch-theme', get_template_directory_uri() . '/assets/js/theme.js', array('jquery'), filemtime(get_template_directory() . '/assets/js/theme.js'), true);
    
    // Localize for AJAX
    wp_localize_script('gallery-kitch-theme', 'gallery_kitch_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'cart_url' => wc_get_cart_url(),
        'cart_fragment_url' => admin_url( 'admin-ajax.php?action=gallery_kitch_cart_count' ),
        'currency_symbol' => get_woocommerce_currency_symbol(),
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

/*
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
    */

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
add_action('wp_ajax_gallery_kitch_live_search', 'gallery_kitch_live_search');
add_action('wp_ajax_nopriv_gallery_kitch_live_search', 'gallery_kitch_live_search');

function gallery_kitch_live_search() {

    $keyword = sanitize_text_field($_POST['keyword']);

    $args = array(
        'post_type'      => 'any',
        'posts_per_page' => 8,
        's'              => $keyword
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        echo '<ul class="gallery-kitch-search-list">';

        while ($query->have_posts()) {
            $query->the_post();

            echo '<li>';
            echo '<a href="' . get_permalink() . '">';
            echo get_the_title();
            echo '</a>';
            echo '</li>';
        }

        echo '</ul>';
    } else {
        echo '<div class="no-result">No results found</div>';
    }

    wp_reset_postdata();
    wp_die();
}

// Dynamic header footer =====================
function gallerykitch_register_admin_menu() {
    add_theme_page(
        'GalleryKitch Settings',
        'Theme Settings',
        'manage_options',
        'gallerykitch-settings',
        'gallerykitch_settings_page'
    );
}
add_action('admin_menu', 'gallerykitch_register_admin_menu');

// Enqueue admin styles
add_action('admin_enqueue_scripts', 'gallery_kitch_header_cart_search_scripts');
function gallery_kitch_header_cart_search_scripts($hook) {
    if ( $hook !== 'appearance_page_gallerykitch-settings' ) {
        return;
    }
    wp_enqueue_style('gallery-kitch-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0.0');
    wp_enqueue_script('gallery-kitch-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), '1.0.0', true);
}

// Register all settings
function gallerykitch_register_settings() {
    register_setting(
        'gallerykitch_settings_group',
        'gallerykitch_settings',
        array(
            'type' => 'array',
            'sanitize_callback' => 'gallerykitch_sanitize_settings',
            'default' => gallerykitch_get_default_settings()
        )
    );

    // Top Bar Section
    add_settings_section(
        'gallerykitch_top_bar_section',
        'Top Bar Settings',
        'gallerykitch_top_bar_section_callback',
        'gallerykitch-settings'
    );

    // Header Section
    add_settings_section(
        'gallerykitch_header_section',
        'Header Settings',
        'gallerykitch_header_section_callback',
        'gallerykitch-settings'
    );

    // Contact Section
    add_settings_section(
        'gallerykitch_contact_section',
        'Contact Information',
        'gallerykitch_contact_section_callback',
        'gallerykitch-settings'
    );

    // Footer Section
    add_settings_section(
        'gallerykitch_footer_section',
        'Footer Settings',
        'gallerykitch_footer_section_callback',
        'gallerykitch-settings'
    );

    // Social Media Section
    add_settings_section(
        'gallerykitch_social_section',
        'Social Media Links',
        'gallerykitch_social_section_callback',
        'gallerykitch-settings'
    );

    // Business Hours Section
    add_settings_section(
        'gallerykitch_hours_section',
        'Business Hours',
        'gallerykitch_hours_section_callback',
        'gallerykitch-settings'
    );

    // Hero Section
    add_settings_section(
        'gallerykitch_hero_section',
        'Hero Section',
        'gallerykitch_hero_section_callback',
        'gallerykitch-settings'
    );

    // Features Bar Section
    add_settings_section(
        'gallerykitch_features_section',
        'Features Bar',
        'gallerykitch_features_section_callback',
        'gallerykitch-settings'
    );

    // Menu Section
    add_settings_section(
        'gallerykitch_menu_section',
        'Menu Section',
        'gallerykitch_menu_section_callback',
        'gallerykitch-settings'
    );

    // Define all fields
    $fields = gallerykitch_get_settings_fields();

    foreach ($fields as $field_id => $field) {
        add_settings_field(
            $field_id,
            $field['label'],
            'gallerykitch_render_field',
            'gallerykitch-settings',
            $field['section'],
            array(
                'field_id' => $field_id,
                'field_type' => $field['type'],
                'placeholder' => $field['placeholder'] ?? '',
                'description' => $field['description'] ?? ''
            )
        );
    }
}
add_action('admin_init', 'gallerykitch_register_settings');

// Get default settings
function gallerykitch_get_default_settings() {
    return array(
        // Top Bar
        'top_bar_enable' => true,
        'top_bar_hours' => 'Open Daily: 11:00 AM - 11:00 PM',
        'top_bar_delivery' => 'Free Delivery on Orders Over $50',
        'top_bar_phone_display' => 'Call Us: (555) 123-4567',
        
        // Header
        'logo_text_part1' => 'Gallery',
        'logo_text_part2' => 'Kitch',
        'show_search' => true,
        'search_placeholder' => 'Search menu items...',
        
        // Contact
        'phone_number' => '(555) 123-4567',
        'email' => 'info@gallerykitch.com',
        'address' => '123 Main Street, City, State 12345',
        
        // Cart
        'min_order_free_delivery' => 50,
        
        // Footer
        'footer_title' => 'GalleryKitch',
        'footer_description' => 'Experience fine dining redefined. Where every meal is a masterpiece.',
        'footer_show_social' => true,
        'footer_show_quick_links' => true,
        'footer_show_contact' => true,
        'footer_show_hours' => true,
        
        // Social Media
        'social_facebook' => '#',
        'social_instagram' => '#',
        'social_twitter' => '#',
        'social_youtube' => '#',
        
        // Contact Info (Footer)
        'contact_street' => '123 Culinary Street',
        'contact_city_state' => 'New York, NY 10001',
        
        // Business Hours
        'hours_monday_thursday' => 'Monday - Thursday: 11AM - 10PM',
        'hours_friday_saturday' => 'Friday - Saturday: 11AM - 11PM',
        'hours_sunday' => 'Sunday: 11AM - 9PM',
        'hours_holidays' => 'Holidays: 12PM - 8PM',
        
        // Hero Section
        'hero_enable' => true,
        'hero_title' => 'Welcome to GalleryKitch',
        'hero_subtitle' => 'WHERE CULINARY ART<br>MEETS FINE DINING',
        'hero_description' => 'Experience exquisite flavors crafted by master chefs in an elegant atmosphere',
        'hero_button_text' => 'EXPLORE MENU →',
        'hero_button_link' => '#menu',
        
        // Features Bar
        'features_enable' => true,
        'feature_1_text' => '✓ Fresh Ingredients Daily',
        'feature_2_text' => '🔒 Safe & Hygienic Kitchen',
        'feature_3_text' => '⚡ Fast Delivery Service',
        'feature_4_text' => '⭐ Award-Winning Chefs',
        
        // Menu Section
        'menu_section_enable' => true,
        'menu_section_title' => 'Our Signature Menu',
        'menu_section_subtitle' => 'Discover our carefully curated selection of culinary masterpieces',
    );
}

// Define all settings fields
function gallerykitch_get_settings_fields() {
    return array(
        // Top Bar Fields
        'top_bar_enable' => array(
            'label' => 'Enable Top Bar',
            'type' => 'checkbox',
            'section' => 'gallerykitch_top_bar_section',
            'description' => 'Show or hide the top information bar'
        ),
        'top_bar_hours' => array(
            'label' => 'Opening Hours',
            'type' => 'text',
            'section' => 'gallerykitch_top_bar_section',
            'placeholder' => 'Open Daily: 11:00 AM - 11:00 PM'
        ),
        'top_bar_delivery' => array(
            'label' => 'Delivery Message',
            'type' => 'text',
            'section' => 'gallerykitch_top_bar_section',
            'placeholder' => 'Free Delivery on Orders Over $50'
        ),
        'top_bar_phone_display' => array(
            'label' => 'Phone Display Text',
            'type' => 'text',
            'section' => 'gallerykitch_top_bar_section',
            'placeholder' => 'Call Us: (555) 123-4567'
        ),
        
        // Header Fields
        'logo_text_part1' => array(
            'label' => 'Logo Text (Part 1)',
            'type' => 'text',
            'section' => 'gallerykitch_header_section',
            'placeholder' => 'Gallery',
            'description' => 'First part of the logo text'
        ),
        'logo_text_part2' => array(
            'label' => 'Logo Text (Part 2)',
            'type' => 'text',
            'section' => 'gallerykitch_header_section',
            'placeholder' => 'Kitch',
            'description' => 'Second part of the logo text (highlighted)'
        ),
        'show_search' => array(
            'label' => 'Show Search Bar',
            'type' => 'checkbox',
            'section' => 'gallerykitch_header_section',
            'description' => 'Display search functionality in header'
        ),
        'search_placeholder' => array(
            'label' => 'Search Placeholder',
            'type' => 'text',
            'section' => 'gallerykitch_header_section',
            'placeholder' => 'Search menu items...'
        ),
        
        // Contact Fields
        'phone_number' => array(
            'label' => 'Phone Number',
            'type' => 'tel',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => '(555) 123-4567'
        ),
        'email' => array(
            'label' => 'Email Address',
            'type' => 'email',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => 'info@gallerykitch.com'
        ),
        'address' => array(
            'label' => 'Address',
            'type' => 'textarea',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => '123 Main Street, City, State 12345'
        ),
        
        // Other Settings
        'min_order_free_delivery' => array(
            'label' => 'Minimum Order for Free Delivery',
            'type' => 'number',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => '50',
            'description' => 'Minimum order amount in dollars'
        ),
        
        // Footer Settings
        'footer_title' => array(
            'label' => 'Footer Title',
            'type' => 'text',
            'section' => 'gallerykitch_footer_section',
            'placeholder' => 'GalleryKitch',
            'description' => 'Main title in footer'
        ),
        'footer_description' => array(
            'label' => 'Footer Description',
            'type' => 'textarea',
            'section' => 'gallerykitch_footer_section',
            'placeholder' => 'Experience fine dining redefined. Where every meal is a masterpiece.',
            'description' => 'Brief description about your restaurant'
        ),
        'footer_show_social' => array(
            'label' => 'Show Social Media',
            'type' => 'checkbox',
            'section' => 'gallerykitch_footer_section',
            'description' => 'Display social media links in footer'
        ),
        'footer_show_quick_links' => array(
            'label' => 'Show Quick Links',
            'type' => 'checkbox',
            'section' => 'gallerykitch_footer_section',
            'description' => 'Display quick links column'
        ),
        'footer_show_contact' => array(
            'label' => 'Show Contact Info',
            'type' => 'checkbox',
            'section' => 'gallerykitch_footer_section',
            'description' => 'Display contact information column'
        ),
        'footer_show_hours' => array(
            'label' => 'Show Business Hours',
            'type' => 'checkbox',
            'section' => 'gallerykitch_footer_section',
            'description' => 'Display business hours column'
        ),
        
        // Social Media Links
        'social_facebook' => array(
            'label' => 'Facebook URL',
            'type' => 'url',
            'section' => 'gallerykitch_social_section',
            'placeholder' => 'https://facebook.com/yourpage'
        ),
        'social_instagram' => array(
            'label' => 'Instagram URL',
            'type' => 'url',
            'section' => 'gallerykitch_social_section',
            'placeholder' => 'https://instagram.com/yourprofile'
        ),
        'social_twitter' => array(
            'label' => 'Twitter URL',
            'type' => 'url',
            'section' => 'gallerykitch_social_section',
            'placeholder' => 'https://twitter.com/yourprofile'
        ),
        'social_youtube' => array(
            'label' => 'YouTube URL',
            'type' => 'url',
            'section' => 'gallerykitch_social_section',
            'placeholder' => 'https://youtube.com/yourchannel'
        ),
        
        // Contact Info for Footer
        'contact_street' => array(
            'label' => 'Street Address',
            'type' => 'text',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => '123 Culinary Street'
        ),
        'contact_city_state' => array(
            'label' => 'City, State ZIP',
            'type' => 'text',
            'section' => 'gallerykitch_contact_section',
            'placeholder' => 'New York, NY 10001'
        ),
        
        // Business Hours
        'hours_monday_thursday' => array(
            'label' => 'Monday - Thursday',
            'type' => 'text',
            'section' => 'gallerykitch_hours_section',
            'placeholder' => 'Monday - Thursday: 11AM - 10PM'
        ),
        'hours_friday_saturday' => array(
            'label' => 'Friday - Saturday',
            'type' => 'text',
            'section' => 'gallerykitch_hours_section',
            'placeholder' => 'Friday - Saturday: 11AM - 11PM'
        ),
        'hours_sunday' => array(
            'label' => 'Sunday',
            'type' => 'text',
            'section' => 'gallerykitch_hours_section',
            'placeholder' => 'Sunday: 11AM - 9PM'
        ),
        'hours_holidays' => array(
            'label' => 'Holidays',
            'type' => 'text',
            'section' => 'gallerykitch_hours_section',
            'placeholder' => 'Holidays: 12PM - 8PM'
        ),
        
        // Hero Section Fields
        'hero_enable' => array(
            'label' => 'Enable Hero Section',
            'type' => 'checkbox',
            'section' => 'gallerykitch_hero_section',
            'description' => 'Show or hide the hero section on homepage'
        ),
        'hero_title' => array(
            'label' => 'Hero Title',
            'type' => 'text',
            'section' => 'gallerykitch_hero_section',
            'placeholder' => 'Welcome to GalleryKitch'
        ),
        'hero_subtitle' => array(
            'label' => 'Hero Subtitle',
            'type' => 'textarea',
            'section' => 'gallerykitch_hero_section',
            'placeholder' => 'WHERE CULINARY ART MEETS FINE DINING',
            'description' => 'Use &lt;br&gt; for line breaks'
        ),
        'hero_description' => array(
            'label' => 'Hero Description',
            'type' => 'textarea',
            'section' => 'gallerykitch_hero_section',
            'placeholder' => 'Experience exquisite flavors crafted by master chefs in an elegant atmosphere'
        ),
        'hero_button_text' => array(
            'label' => 'Button Text',
            'type' => 'text',
            'section' => 'gallerykitch_hero_section',
            'placeholder' => 'EXPLORE MENU →'
        ),
        'hero_button_link' => array(
            'label' => 'Button Link',
            'type' => 'text',
            'section' => 'gallerykitch_hero_section',
            'placeholder' => '#menu',
            'description' => 'Use # for smooth scroll to section ID'
        ),
        
        // Features Bar Fields
        'features_enable' => array(
            'label' => 'Enable Features Bar',
            'type' => 'checkbox',
            'section' => 'gallerykitch_features_section',
            'description' => 'Show or hide the features bar'
        ),
        'feature_1_text' => array(
            'label' => 'Feature 1',
            'type' => 'text',
            'section' => 'gallerykitch_features_section',
            'placeholder' => '✓ Fresh Ingredients Daily'
        ),
        'feature_2_text' => array(
            'label' => 'Feature 2',
            'type' => 'text',
            'section' => 'gallerykitch_features_section',
            'placeholder' => '🔒 Safe & Hygienic Kitchen'
        ),
        'feature_3_text' => array(
            'label' => 'Feature 3',
            'type' => 'text',
            'section' => 'gallerykitch_features_section',
            'placeholder' => '⚡ Fast Delivery Service'
        ),
        'feature_4_text' => array(
            'label' => 'Feature 4',
            'type' => 'text',
            'section' => 'gallerykitch_features_section',
            'placeholder' => '⭐ Award-Winning Chefs'
        ),
        
        // Menu Section Fields
        'menu_section_enable' => array(
            'label' => 'Enable Menu Section',
            'type' => 'checkbox',
            'section' => 'gallerykitch_menu_section',
            'description' => 'Show or hide the menu section'
        ),
        'menu_section_title' => array(
            'label' => 'Section Title',
            'type' => 'text',
            'section' => 'gallerykitch_menu_section',
            'placeholder' => 'Our Signature Menu'
        ),
        'menu_section_subtitle' => array(
            'label' => 'Section Subtitle',
            'type' => 'text',
            'section' => 'gallerykitch_menu_section',
            'placeholder' => 'Discover our carefully curated selection of culinary masterpieces'
        ),
    );
}

// Section callbacks
function gallerykitch_top_bar_section_callback() {
    echo '<p>Configure the top information bar that appears above the main header.</p>';
}

function gallerykitch_header_section_callback() {
    echo '<p>Customize your header logo and search functionality.</p>';
}

function gallerykitch_contact_section_callback() {
    echo '<p>Set your contact information and delivery settings.</p>';
}

function gallerykitch_footer_section_callback() {
    echo '<p>Customize your footer content and visibility options.</p>';
}

function gallerykitch_social_section_callback() {
    echo '<p>Add your social media profile links. Leave blank to hide a social media icon.</p>';
}

function gallerykitch_hours_section_callback() {
    echo '<p>Set your business hours for different days of the week.</p>';
}

function gallerykitch_hero_section_callback() {
    echo '<p>Customize the hero banner section that appears at the top of your homepage.</p>';
}

function gallerykitch_features_section_callback() {
    echo '<p>Configure the features bar that highlights your restaurant\'s key benefits.</p>';
}

function gallerykitch_menu_section_callback() {
    echo '<p>Set the title and subtitle for your menu section.</p>';
}

// Render individual fields
function gallerykitch_render_field($args) {
    $settings = get_option('gallerykitch_settings', gallerykitch_get_default_settings());
    $field_id = $args['field_id'];
    $field_type = $args['field_type'];
    $value = isset($settings[$field_id]) ? $settings[$field_id] : '';
    $name = "gallerykitch_settings[{$field_id}]";
    
    switch ($field_type) {
        case 'text':
        case 'email':
        case 'tel':
        case 'url':
            printf(
                '<input type="%s" name="%s" value="%s" placeholder="%s" class="regular-text">',
                esc_attr($field_type),
                esc_attr($name),
                esc_attr($value),
                esc_attr($args['placeholder'])
            );
            break;
            
        case 'number':
            printf(
                '<input type="number" name="%s" value="%s" placeholder="%s" class="small-text" min="0" step="1">',
                esc_attr($name),
                esc_attr($value),
                esc_attr($args['placeholder'])
            );
            break;
            
        case 'textarea':
            printf(
                '<textarea name="%s" rows="4" class="large-text">%s</textarea>',
                esc_attr($name),
                esc_textarea($value)
            );
            if ($field_id === 'hero_subtitle') {
                echo '<p class="description">You can use &lt;br&gt; tags for line breaks</p>';
            }
            break;
            
        case 'checkbox':
            printf(
                '<label><input type="checkbox" name="%s" value="1" %s> Enable</label>',
                esc_attr($name),
                checked($value, 1, false)
            );
            break;
            
        case 'select':
            if (!empty($args['options'])) {
                printf('<select name="%s">', esc_attr($name));
                foreach ($args['options'] as $option_value => $option_label) {
                    printf(
                        '<option value="%s" %s>%s</option>',
                        esc_attr($option_value),
                        selected($value, $option_value, false),
                        esc_html($option_label)
                    );
                }
                echo '</select>';
            }
            break;
    }
    
    if (!empty($args['description'])) {
        printf('<p class="description">%s</p>', esc_html($args['description']));
    }
}

// Sanitize settings
function gallerykitch_sanitize_settings($input) {
    $sanitized = array();
    $fields = gallerykitch_get_settings_fields();
    
    foreach ($fields as $field_id => $field) {
        if (!isset($input[$field_id])) {
            $sanitized[$field_id] = ($field['type'] === 'checkbox') ? false : '';
            continue;
        }
        
        switch ($field['type']) {
            case 'email':
                $sanitized[$field_id] = sanitize_email($input[$field_id]);
                break;
                
            case 'url':
                $sanitized[$field_id] = esc_url_raw($input[$field_id]);
                break;
                
            case 'number':
                $sanitized[$field_id] = absint($input[$field_id]);
                break;
                
            case 'textarea':
                $sanitized[$field_id] = sanitize_textarea_field($input[$field_id]);
                break;
                
            case 'checkbox':
                $sanitized[$field_id] = ($input[$field_id] == 1) ? true : false;
                break;
                
            default:
                $sanitized[$field_id] = sanitize_text_field($input[$field_id]);
                break;
        }
    }
    
    return $sanitized;
}

// Settings page HTML with Tabs
function gallerykitch_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Check if settings were saved
    if (isset($_GET['settings-updated'])) {
        add_settings_error(
            'gallerykitch_messages',
            'gallerykitch_message',
            'Settings Saved Successfully',
            'updated'
        );
    }
    
    settings_errors('gallerykitch_messages');
    
    // Get active tab
    $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'header';
    ?>
    <div class="wrap gallerykitch-settings-wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <!-- Tab Navigation -->
        <div class="nav-tab-wrapper">
            <a href="?page=gallerykitch-settings&tab=header" 
               class="nav-tab <?php echo $active_tab == 'header' ? 'nav-tab-active' : ''; ?>">
                <span class="dashicons dashicons-admin-appearance"></span> Header Settings
            </a>
            <a href="?page=gallerykitch-settings&tab=homepage" 
               class="nav-tab <?php echo $active_tab == 'homepage' ? 'nav-tab-active' : ''; ?>">
                <span class="dashicons dashicons-admin-home"></span> Homepage
            </a>
            <a href="?page=gallerykitch-settings&tab=footer" 
               class="nav-tab <?php echo $active_tab == 'footer' ? 'nav-tab-active' : ''; ?>">
                <span class="dashicons dashicons-editor-insertmore"></span> Footer Settings
            </a>
            <a href="?page=gallerykitch-settings&tab=contact" 
               class="nav-tab <?php echo $active_tab == 'contact' ? 'nav-tab-active' : ''; ?>">
                <span class="dashicons dashicons-phone"></span> Contact & Hours
            </a>
            <a href="?page=gallerykitch-settings&tab=social" 
               class="nav-tab <?php echo $active_tab == 'social' ? 'nav-tab-active' : ''; ?>">
                <span class="dashicons dashicons-share"></span> Social Media
            </a>
        </div>
        
        <form action="options.php" method="post">
            <?php settings_fields('gallerykitch_settings_group'); ?>
            
            <div class="gallerykitch-tab-content">
                
                <?php if ($active_tab == 'header') : ?>
                    <!-- Header Tab Content -->
                    <div class="gallerykitch-settings-section">
                        <?php
                        gallerykitch_render_settings_section('gallerykitch_top_bar_section');
                        gallerykitch_render_settings_section('gallerykitch_header_section');
                        ?>
                    </div>
                
                <?php elseif ($active_tab == 'homepage') : ?>
                    <!-- Homepage Tab Content -->
                    <div class="gallerykitch-settings-section">
                        <?php
                        gallerykitch_render_settings_section('gallerykitch_hero_section');
                        gallerykitch_render_settings_section('gallerykitch_features_section');
                        gallerykitch_render_settings_section('gallerykitch_menu_section');
                        ?>
                    </div>
                
                <?php elseif ($active_tab == 'footer') : ?>
                    <!-- Footer Tab Content -->
                    <div class="gallerykitch-settings-section">
                        <?php
                        gallerykitch_render_settings_section('gallerykitch_footer_section');
                        ?>
                    </div>
                
                <?php elseif ($active_tab == 'contact') : ?>
                    <!-- Contact & Hours Tab Content -->
                    <div class="gallerykitch-settings-section">
                        <?php
                        gallerykitch_render_settings_section('gallerykitch_contact_section');
                        gallerykitch_render_settings_section('gallerykitch_hours_section');
                        ?>
                    </div>
                
                <?php elseif ($active_tab == 'social') : ?>
                    <!-- Social Media Tab Content -->
                    <div class="gallerykitch-settings-section">
                        <?php
                        gallerykitch_render_settings_section('gallerykitch_social_section');
                        ?>
                    </div>
                
                <?php endif; ?>
                
            </div>
            
            <?php submit_button('Save Settings'); ?>
        </form>
    </div>

    <?php
}

// Helper function to render settings sections
function gallerykitch_render_settings_section($section_id) {
    global $wp_settings_sections, $wp_settings_fields;
    
    if (!isset($wp_settings_sections['gallerykitch-settings'][$section_id])) {
        return;
    }
    
    $section = $wp_settings_sections['gallerykitch-settings'][$section_id];
    
    echo '<h2>' . esc_html($section['title']) . '</h2>';
    
    if ($section['callback']) {
        call_user_func($section['callback'], $section);
    }
    
    if (!isset($wp_settings_fields['gallerykitch-settings'][$section_id])) {
        return;
    }
    
    echo '<table class="form-table" role="presentation">';
    do_settings_fields('gallerykitch-settings', $section_id);
    echo '</table>';
}

// Helper function to get a specific setting
function gallerykitch_get_setting($key, $default = '') {
    $settings = get_option('gallerykitch_settings', gallerykitch_get_default_settings());
    return isset($settings[$key]) ? $settings[$key] : $default;
}

// Footer menu fallback
function gallerykitch_footer_default_menu() {
    echo '<ul>';
    echo '<li><a href="#menu">Our Menu</a></li>';
    echo '<li><a href="#about">About Us</a></li>';
    echo '<li><a href="#">Reservations</a></li>';
    echo '<li><a href="#events">Events</a></li>';
    echo '</ul>';
}
// Header cart and search =====================
// Header cart and search =====================
