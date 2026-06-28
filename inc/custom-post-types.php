<?php
/**
 * Custom Post Types
 * Portfolio and Case Studies
 * 
 * @package AutomationPro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Portfolio Custom Post Type
 */
function autopro_register_portfolio_cpt() {
    $labels = array(
        'name' => _x('Portfolio', 'Post Type General Name', 'automation-pro'),
        'singular_name' => _x('Portfolio Item', 'Post Type Singular Name', 'automation-pro'),
        'menu_name' => _x('Portfolio', 'Admin Menu text', 'automation-pro'),
        'name_admin_bar' => _x('Portfolio Item', 'Add New on Toolbar', 'automation-pro'),
        'archives' => __('Portfolio Archives', 'automation-pro'),
        'attributes' => __('Portfolio Attributes', 'automation-pro'),
        'parent_item_colon' => __('Parent Portfolio:', 'automation-pro'),
        'all_items' => __('All Portfolio', 'automation-pro'),
        'add_new_item' => __('Add New Portfolio Item', 'automation-pro'),
        'add_new' => __('Add New', 'automation-pro'),
        'new_item' => __('New Portfolio Item', 'automation-pro'),
        'edit_item' => __('Edit Portfolio Item', 'automation-pro'),
        'update_item' => __('Update Portfolio Item', 'automation-pro'),
        'view_item' => __('View Portfolio Item', 'automation-pro'),
        'view_items' => __('View Portfolio', 'automation-pro'),
        'search_items' => __('Search Portfolio', 'automation-pro'),
        'not_found' => __('Not found', 'automation-pro'),
        'not_found_in_trash' => __('Not found in Trash', 'automation-pro'),
        'featured_image' => __('Featured Image', 'automation-pro'),
        'set_featured_image' => __('Set featured image', 'automation-pro'),
        'remove_featured_image' => __('Remove featured image', 'automation-pro'),
        'use_featured_image' => __('Use as featured image', 'automation-pro'),
        'insert_into_item' => __('Insert into portfolio', 'automation-pro'),
        'uploaded_to_this_item' => __('Uploaded to this portfolio', 'automation-pro'),
        'items_list' => __('Portfolio list', 'automation-pro'),
        'items_list_navigation' => __('Portfolio list navigation', 'automation-pro'),
        'filter_items_list' => __('Filter portfolio list', 'automation-pro'),
    );
    
    $args = array(
        'label' => __('Portfolio', 'automation-pro'),
        'description' => __('AI integration and automation portfolio items', 'automation-pro'),
        'labels' => $labels,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'taxonomies' => array('portfolio_category'),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'hierarchical' => false,
        'exclude_from_search' => false,
        'show_in_rest' => true,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'rewrite' => array('slug' => 'portfolio'),
    );
    
    register_post_type('ai_portfolio', $args);
}
add_action('init', 'autopro_register_portfolio_cpt', 0);

/**
 * Register Portfolio Category Taxonomy
 */
function autopro_register_portfolio_taxonomy() {
    $labels = array(
        'name' => _x('Portfolio Categories', 'Taxonomy General Name', 'automation-pro'),
        'singular_name' => _x('Portfolio Category', 'Taxonomy Singular Name', 'automation-pro'),
        'menu_name' => __('Categories', 'automation-pro'),
        'all_items' => __('All Categories', 'automation-pro'),
        'parent_item' => __('Parent Category', 'automation-pro'),
        'parent_item_colon' => __('Parent Category:', 'automation-pro'),
        'new_item_name' => __('New Category Name', 'automation-pro'),
        'add_new_item' => __('Add New Category', 'automation-pro'),
        'edit_item' => __('Edit Category', 'automation-pro'),
        'update_item' => __('Update Category', 'automation-pro'),
        'view_item' => __('View Category', 'automation-pro'),
        'separate_items_with_commas' => __('Separate categories with commas', 'automation-pro'),
        'add_or_remove_items' => __('Add or remove categories', 'automation-pro'),
        'choose_from_most_used' => __('Choose from the most used', 'automation-pro'),
        'popular_items' => __('Popular Categories', 'automation-pro'),
        'search_items' => __('Search Categories', 'automation-pro'),
        'not_found' => __('Not Found', 'automation-pro'),
        'no_terms' => __('No categories', 'automation-pro'),
        'items_list' => __('Categories list', 'automation-pro'),
        'items_list_navigation' => __('Categories list navigation', 'automation-pro'),
    );
    
    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'portfolio-category'),
    );
    
    register_taxonomy('portfolio_category', array('ai_portfolio'), $args);
}
add_action('init', 'autopro_register_portfolio_taxonomy', 0);

/**
 * Register Case Studies Custom Post Type
 */
function autopro_register_case_studies_cpt() {
    $labels = array(
        'name' => _x('Case Studies', 'Post Type General Name', 'automation-pro'),
        'singular_name' => _x('Case Study', 'Post Type Singular Name', 'automation-pro'),
        'menu_name' => _x('Case Studies', 'Admin Menu text', 'automation-pro'),
        'name_admin_bar' => _x('Case Study', 'Add New on Toolbar', 'automation-pro'),
        'archives' => __('Case Study Archives', 'automation-pro'),
        'attributes' => __('Case Study Attributes', 'automation-pro'),
        'parent_item_colon' => __('Parent Case Study:', 'automation-pro'),
        'all_items' => __('All Case Studies', 'automation-pro'),
        'add_new_item' => __('Add New Case Study', 'automation-pro'),
        'add_new' => __('Add New', 'automation-pro'),
        'new_item' => __('New Case Study', 'automation-pro'),
        'edit_item' => __('Edit Case Study', 'automation-pro'),
        'update_item' => __('Update Case Study', 'automation-pro'),
        'view_item' => __('View Case Study', 'automation-pro'),
        'view_items' => __('View Case Studies', 'automation-pro'),
        'search_items' => __('Search Case Studies', 'automation-pro'),
        'not_found' => __('Not found', 'automation-pro'),
        'not_found_in_trash' => __('Not found in Trash', 'automation-pro'),
    );
    
    $args = array(
        'label' => __('Case Studies', 'automation-pro'),
        'description' => __('Client success stories and case studies', 'automation-pro'),
        'labels' => $labels,
        'menu_icon' => 'dashicons-chart-line',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 6,
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => true,
        'hierarchical' => false,
        'exclude_from_search' => false,
        'show_in_rest' => true,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'rewrite' => array('slug' => 'case-studies'),
    );
    
    register_post_type('ai_case_study', $args);
}
add_action('init', 'autopro_register_case_studies_cpt', 0);

/**
 * Flush rewrite rules on theme activation
 */
function autopro_flush_rewrites() {
    autopro_register_portfolio_cpt();
    autopro_register_portfolio_taxonomy();
    autopro_register_case_studies_cpt();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'autopro_flush_rewrites');
