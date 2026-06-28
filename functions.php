<?php
/**
 * AI Laboratory Theme Functions
 *
 * @package AutomationPro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'AUTOPRO_VERSION', '1.0.4' );
define( 'AUTOPRO_THEME_DIR', get_template_directory() );
define( 'AUTOPRO_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function autopro_theme_setup() {
    load_theme_textdomain( 'automation-pro', AUTOPRO_THEME_DIR . '/languages' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'automation-pro' ),
        'footer'  => esc_html__( 'Footer Menu', 'automation-pro' ),
    ) );

    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ) );

    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'custom-logo', array(
        'height'      => 50,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'autopro_theme_setup' );

/**
 * Enqueue Scripts and Styles
 */
function autopro_enqueue_assets() {

    // Dark theme CSS
    wp_enqueue_style(
        'autopro-dark-theme',
        AUTOPRO_THEME_URI . '/assets/css/dark-theme.css',
        array(),
        AUTOPRO_VERSION
    );

    // Google Fonts — Inter + JetBrains Mono
    wp_enqueue_style(
        'autopro-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap',
        array(),
        null
    );

    // Navigation JS (only if file exists)
    if ( file_exists( AUTOPRO_THEME_DIR . '/assets/js/navigation.js' ) ) {
        wp_enqueue_script(
            'autopro-navigation',
            AUTOPRO_THEME_URI . '/assets/js/navigation.js',
            array(),
            AUTOPRO_VERSION,
            true
        );
    }

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'autopro_enqueue_assets' );

/**
 * Register Widget Areas
 */
function autopro_widgets_init() {
    $shared = array(
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    );
    register_sidebar( array_merge( $shared, array( 'name' => esc_html__( 'Footer 1', 'automation-pro' ), 'id' => 'footer-1' ) ) );
    register_sidebar( array_merge( $shared, array( 'name' => esc_html__( 'Footer 2', 'automation-pro' ), 'id' => 'footer-2' ) ) );
    register_sidebar( array_merge( $shared, array( 'name' => esc_html__( 'Footer 3', 'automation-pro' ), 'id' => 'footer-3' ) ) );
}
add_action( 'widgets_init', 'autopro_widgets_init' );

/**
 * Body classes
 */
function autopro_body_classes( $classes ) {
    $classes[] = 'has-sticky-header';
    if ( is_front_page() ) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter( 'body_class', 'autopro_body_classes' );

add_filter( 'excerpt_length', function() { return 30; } );
add_filter( 'excerpt_more',   function() { return '...'; } );

/**
 * Include required files
 */
require_once AUTOPRO_THEME_DIR . '/inc/theme-setup.php';
require_once AUTOPRO_THEME_DIR . '/inc/custom-post-types.php';
require_once AUTOPRO_THEME_DIR . '/inc/custom-forms.php';
require_once AUTOPRO_THEME_DIR . '/inc/seo-meta.php';
require_once AUTOPRO_THEME_DIR . '/inc/gutenberg-support.php';
