<?php
/**
 * Gutenberg / Block Editor Support
 * Optional enhancement for future use
 * 
 * @package AutomationPro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Gutenberg support
 */
function autopro_gutenberg_support() {
    // Add support for full and wide align images
    add_theme_support('align-wide');
    
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add support for editor styles
    add_theme_support('editor-styles');
    
    // Add support for custom color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name' => __('AI Black', 'automation-pro'),
            'slug' => 'ai-black',
            'color' => '#000000',
        ),
        array(
            'name' => __('AI Dark', 'automation-pro'),
            'slug' => 'ai-dark',
            'color' => '#0a0a0a',
        ),
        array(
            'name' => __('AI Gray 900', 'automation-pro'),
            'slug' => 'ai-gray-900',
            'color' => '#111111',
        ),
        array(
            'name' => __('AI Blue', 'automation-pro'),
            'slug' => 'ai-blue',
            'color' => '#1877F2',
        ),
        array(
            'name' => __('AI Gray 100', 'automation-pro'),
            'slug' => 'ai-gray-100',
            'color' => '#cccccc',
        ),
    ));
    
    // Disable custom colors
    add_theme_support('disable-custom-colors');
    
    // Add support for custom font sizes
    add_theme_support('editor-font-sizes', array(
        array(
            'name' => __('Small', 'automation-pro'),
            'size' => 14,
            'slug' => 'small'
        ),
        array(
            'name' => __('Normal', 'automation-pro'),
            'size' => 18,
            'slug' => 'normal'
        ),
        array(
            'name' => __('Medium', 'automation-pro'),
            'size' => 24,
            'slug' => 'medium'
        ),
        array(
            'name' => __('Large', 'automation-pro'),
            'size' => 32,
            'slug' => 'large'
        ),
        array(
            'name' => __('Huge', 'automation-pro'),
            'size' => 48,
            'slug' => 'huge'
        )
    ));
    
    // Disable custom font sizes
    add_theme_support('disable-custom-font-sizes');
}
add_action('after_setup_theme', 'autopro_gutenberg_support');

/**
 * Enqueue block editor styles
 */
function autopro_block_editor_styles() {
    wp_enqueue_style(
        'autopro-block-editor-styles',
        get_template_directory_uri() . '/assets/css/editor-styles.css',
        array(),
        AUTOPRO_VERSION
    );
}
add_action('enqueue_block_editor_assets', 'autopro_block_editor_styles');
