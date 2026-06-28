<?php
/**
 * Theme Setup and Configuration
 * 
 * @package AutomationPro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add custom image sizes
 */
function autopro_custom_image_sizes() {
    add_image_size('autopro-featured', 1200, 600, true);
    add_image_size('autopro-portfolio', 800, 600, true);
    add_image_size('autopro-thumbnail', 400, 300, true);
}
add_action('after_setup_theme', 'autopro_custom_image_sizes');

/**
 * Add custom logo support with inline styles
 */
function autopro_custom_logo_setup() {
    $defaults = array(
        'height' => 50,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
        'header-text' => array('site-title', 'site-description'),
        'unlink-homepage-logo' => false,
    );
    
    add_theme_support('custom-logo', $defaults);
}
add_action('after_setup_theme', 'autopro_custom_logo_setup');

/**
 * Custom logo output with proper styling
 */
function autopro_custom_logo() {
    if (function_exists('the_custom_logo')) {
        the_custom_logo();
    }
}

/**
 * Enqueue Google Fonts
 */
function autopro_google_fonts() {
    wp_enqueue_style(
        'autopro-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'autopro_google_fonts');

/**
 * Add preconnect for Google Fonts
 */
function autopro_resource_hints($urls, $relation_type) {
    if (wp_style_is('autopro-google-fonts', 'queue') && 'preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
    }
    
    return $urls;
}
add_filter('wp_resource_hints', 'autopro_resource_hints', 10, 2);

/**
 * Remove unnecessary WordPress default styles
 */
function autopro_dequeue_styles() {
    // Remove block library CSS if not using Gutenberg
    // wp_dequeue_style('wp-block-library');
}
add_action('wp_enqueue_scripts', 'autopro_dequeue_styles', 100);
