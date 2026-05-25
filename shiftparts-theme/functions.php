<?php
/**
 * ShiftParts Theme — Functions
 * Futurystyczny motyw WooCommerce dla sklepu z częściami do automatycznych skrzyń biegów
 *
 * @package ShiftParts
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SHIFTPARTS_VERSION', '1.0.0' );
define( 'SHIFTPARTS_DIR',     get_template_directory() );
define( 'SHIFTPARTS_URI',     get_template_directory_uri() );

/* ================================================================
   THEME SETUP
================================================================ */
add_action( 'after_setup_theme', 'shiftparts_setup' );
function shiftparts_setup() {
    load_theme_textdomain( 'shiftparts', SHIFTPARTS_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', ['search-form','comment-form','comment-list','gallery','caption','style','script'] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Menus
    register_nav_menus([
        'primary'     => __( 'Menu główne', 'shiftparts' ),
        'footer_1'    => __( 'Stopka — Sklep',    'shiftparts' ),
        'footer_2'    => __( 'Stopka — Informacje', 'shiftparts' ),
        'footer_3'    => __( 'Stopka — Pomoc',     'shiftparts' ),
    ]);

    // Custom image sizes
    add_image_size( 'shiftparts-hero',     1920, 900, true );
    add_image_size( 'shiftparts-category', 600,  450, true );
    add_image_size( 'shiftparts-product',  600,  600, true );
    add_image_size( 'shiftparts-thumb',    300,  300, true );
}

/* ================================================================
   ENQUEUE STYLES & SCRIPTS
================================================================ */
add_action( 'wp_enqueue_scripts', 'shiftparts_assets' );
function shiftparts_assets() {
    // Google Fonts — Rajdhani + Inter
    wp_enqueue_style(
        'shiftparts-fonts',
        'https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=Barlow+Condensed:wght@400;600;700&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style( 'shiftparts-style', get_stylesheet_uri(), ['shiftparts-fonts'], SHIFTPARTS_VERSION );

    // Components CSS
    wp_enqueue_style( 'shiftparts-components', SHIFTPARTS_URI . '/assets/css/components.css', ['shiftparts-style'], SHIFTPARTS_VERSION );

    // WooCommerce overrides
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'shiftparts-woo', SHIFTPARTS_URI . '/assets/css/woocommerce.css', ['shiftparts-style'], SHIFTPARTS_VERSION );
    }

    // Main JS (defer)
    wp_enqueue_script( 'shiftparts-main', SHIFTPARTS_URI . '/assets/js/main.js', ['jquery'], SHIFTPARTS_VERSION, true );

    // VIN Search JS
    wp_enqueue_script( 'shiftparts-vin', SHIFTPARTS_URI . '/assets/js/vin-search.js', ['jquery'], SHIFTPARTS_VERSION, true );

    // Localize JS
    wp_localize_script( 'shiftparts-main', 'shiftparts', [
        'ajax_url'   => admin_url( 'admin-ajax.php' ),
        'nonce'      => wp_create_nonce( 'shiftparts_nonce' ),
        'currency'   => get_woocommerce_currency_symbol(),
        'shop_url'   => get_permalink( wc_get_page_id( 'shop' ) ),
        'cart_url'   => wc_get_cart_url(),
    ]);

    if ( is_singular() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

/* ================================================================
   WIDGET AREAS
================================================================ */
add_action( 'widgets_init', 'shiftparts_widgets' );
function shiftparts_widgets() {
    $defaults = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ];

    register_sidebar( $defaults + ['name' => __('Sidebar sklepu','shiftparts'), 'id' => 'shop-sidebar'] );
    register_sidebar( $defaults + ['name' => __('Footer Kolumna 1','shiftparts'), 'id' => 'footer-1'] );
    register_sidebar( $defaults + ['name' => __('Footer Kolumna 2','shiftparts'), 'id' => 'footer-2'] );
    register_sidebar( $defaults + ['name' => __('Footer Kolumna 3','shiftparts'), 'id' => 'footer-3'] );
}

/* ================================================================
   WOOCOMMERCE SUPPORT
================================================================ */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper',     10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );
add_action(    'woocommerce_before_main_content', 'shiftparts_woo_wrapper_start', 10 );
add_action(    'woocommerce_after_main_content',  'shiftparts_woo_wrapper_end',   10 );

function shiftparts_woo_wrapper_start() {
    echo '<main id="main" class="site-main woo-main"><div class="container">';
}
function shiftparts_woo_wrapper_end() {
    echo '</div></main>';
}

// Products per page
add_filter( 'loop_shop_per_page', fn() => 24, 20 );

// Products per row
add_filter( 'loop_shop_columns', fn() => 4 );

// Remove default WC breadcrumbs (replaced with custom)
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/* ================================================================
   AJAX — VIN SEARCH
================================================================ */
add_action( 'wp_ajax_shiftparts_vin_search',        'shiftparts_vin_search_handler' );
add_action( 'wp_ajax_nopriv_shiftparts_vin_search', 'shiftparts_vin_search_handler' );

function shiftparts_vin_search_handler() {
    check_ajax_referer( 'shiftparts_nonce', 'nonce' );

    $vin   = sanitize_text_field( $_POST['vin']   ?? '' );
    $make  = sanitize_text_field( $_POST['make']  ?? '' );
    $model = sanitize_text_field( $_POST['model'] ?? '' );
    $year  = absint( $_POST['year'] ?? 0 );

    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        's'              => $model ?: $make,
    ];

    // Filter by category slug matching make
    if ( $make ) {
        $cat_slug = shiftparts_make_to_slug( $make );
        if ( $cat_slug ) {
            $args['tax_query'] = [[
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $cat_slug,
                'operator' => 'IN',
            ]];
            unset( $args['s'] );
        }
    }

    $query    = new WP_Query( $args );
    $products = [];

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) continue;
            $products[] = [
                'id'        => $product->get_id(),
                'name'      => $product->get_name(),
                'price'     => $product->get_price_html(),
                'image'     => get_the_post_thumbnail_url( null, 'shiftparts-thumb' ),
                'url'       => get_permalink(),
                'sku'       => $product->get_sku(),
                'in_stock'  => $product->is_in_stock(),
            ];
        }
        wp_reset_postdata();
    }

    wp_send_json_success([
        'products' => $products,
        'count'    => count( $products ),
        'vin'      => $vin,
        'make'     => $make,
        'model'    => $model,
    ]);
}

function shiftparts_make_to_slug( $make ) {
    $map = [
        'audi'       => 'audi-vw-skoda',
        'vw'         => 'audi-vw-skoda',
        'volkswagen' => 'audi-vw-skoda',
        'skoda'      => 'audi-vw-skoda',
        'mercedes'   => 'mercedes',
        'bmw'        => 'aisin-warner',
        'ford'       => 'ford-mazda',
        'mazda'      => 'ford-mazda',
        'chrysler'   => 'chrysler',
        'gm'         => 'gm',
        'chevrolet'  => 'gm',
        'nissan'     => 'nissan-jatco',
        'jatco'      => 'nissan-jatco',
        'zf'         => 'zf',
        'hyundai'    => 'hyundai-kia',
        'kia'        => 'hyundai-kia',
        'renault'    => 'renault-psa',
        'peugeot'    => 'renault-psa',
        'citroen'    => 'renault-psa',
        'toyota'     => 'toyota-lexus',
        'lexus'      => 'toyota-lexus',
        'honda'      => 'honda',
        'subaru'     => 'subaru',
        'mitsubishi' => 'mitsubishi',
    ];
    return $map[ strtolower( $make ) ] ?? false;
}

/* ================================================================
   AJAX — CART MINI REFRESH
================================================================ */
add_action( 'wp_ajax_shiftparts_cart_count',        'shiftparts_cart_count' );
add_action( 'wp_ajax_nopriv_shiftparts_cart_count', 'shiftparts_cart_count' );
function shiftparts_cart_count() {
    wp_send_json_success( WC()->cart->get_cart_contents_count() );
}

/* ================================================================
   CUSTOM POST TYPE — BRANDS (optional)
================================================================ */
add_action( 'init', 'shiftparts_register_taxonomies' );
function shiftparts_register_taxonomies() {
    register_taxonomy( 'transmission_brand', 'product', [
        'label'        => __( 'Marka skrzyni', 'shiftparts' ),
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'marka'],
        'show_in_rest' => true,
    ]);
}

/* ================================================================
   BREADCRUMBS
================================================================ */
function shiftparts_breadcrumbs() {
    if ( is_front_page() ) return;
    $items = [];
    $items[] = '<a href="' . home_url('/') . '">' . __('Strona główna','shiftparts') . '</a>';

    if ( is_shop() ) {
        $items[] = __('Sklep','shiftparts');
    } elseif ( is_product_category() ) {
        $items[] = '<a href="' . get_permalink(wc_get_page_id('shop')) . '">' . __('Sklep','shiftparts') . '</a>';
        $items[] = single_term_title('',false);
    } elseif ( is_product() ) {
        $items[] = '<a href="' . get_permalink(wc_get_page_id('shop')) . '">' . __('Sklep','shiftparts') . '</a>';
        $cats = wc_get_product_category_list( get_the_ID() );
        $items[] = strip_tags( $cats );
        $items[] = get_the_title();
    } elseif ( is_page() ) {
        $items[] = get_the_title();
    } elseif ( is_single() ) {
        $items[] = '<a href="' . get_permalink( get_option('page_for_posts') ) . '">' . __('Blog','shiftparts') . '</a>';
        $items[] = get_the_title();
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumbs"><div class="container">';
    echo implode( '<span class="breadcrumbs__sep">›</span>', $items );
    echo '</div></nav>';
}

/* ================================================================
   EXCERPT LENGTH
================================================================ */
add_filter( 'excerpt_length', fn() => 22 );

/* ================================================================
   INCLUDE ADDITIONAL FILES
================================================================ */
require_once SHIFTPARTS_DIR . '/inc/customizer.php';

/* ================================================================
   ADMIN: REMOVE GUTENBERG PATTERNS PANEL CLUTTER
================================================================ */
add_action( 'after_setup_theme', function() {
    remove_theme_support( 'core-block-patterns' );
});

/* ================================================================
   SECURITY: REMOVE WP VERSION FROM HEAD
================================================================ */
remove_action( 'wp_head', 'wp_generator' );

/* ================================================================
   HELPER: Category image map
================================================================ */
function shiftparts_get_category_image( $slug ) {
    $base = SHIFTPARTS_URI . '/assets/img/categories/';
    $map  = [
        'aisin-warner'  => 'aisin-warner.png',
        'audi-vw-skoda' => 'stronic.png',
        'chrysler'      => 'chrysler.png',
        'ford-mazda'    => 'powershift.png',
        'gm'            => 'gm.png',
        'mercedes'      => 'mercedes.png',
        'nissan-jatco'  => 'nissan.png',
        'zf'            => 'zf.png',
        'hyundai-kia'   => 'hyundai.png',
        'renault-psa'   => 'renault.png',
        'toyota-lexus'  => 'toyota.png',
        'honda'         => 'honda.png',
        'subaru'        => 'subaru.png',
        'mitsubishi'    => 'mitsubishi.png',
    ];
    return isset( $map[$slug] ) ? $base . $map[$slug] : $base . 'default.png';
}
