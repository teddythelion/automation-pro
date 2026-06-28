<?php
/**
 * Custom Forms and AJAX Handlers
 * 
 * @package AutomationPro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * AJAX Form Submission Handler
 */
function autopro_handle_form_submission() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'autopro_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed.'));
    }
    
    // Sanitize inputs
    $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $company = isset($_POST['company']) ? sanitize_text_field($_POST['company']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';
    $form_type = isset($_POST['form_type']) ? sanitize_text_field($_POST['form_type']) : 'contact';
    
    // Validate required fields
    if (empty($name) || empty($email)) {
        wp_send_json_error(array('message' => 'Please fill in all required fields.'));
    }
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid email address.'));
    }
    
    // Prepare email
    $admin_email = get_option('admin_email');
    $site_name = get_bloginfo('name');
    
    $email_subject = sprintf('[%s] New %s Form Submission', $site_name, ucfirst($form_type));
    
    $email_body = "New form submission from {$site_name}\n\n";
    $email_body .= "Name: {$name}\n";
    $email_body .= "Email: {$email}\n";
    
    if (!empty($phone)) {
        $email_body .= "Phone: {$phone}\n";
    }
    
    if (!empty($company)) {
        $email_body .= "Company: {$company}\n";
    }
    
    $email_body .= "\nMessage:\n{$message}\n";
    
    // Headers
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $site_name . ' <' . $admin_email . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    // Send email
    $sent = wp_mail($admin_email, $email_subject, $email_body, $headers);
    
    if ($sent) {
        // Log submission (optional - store in database)
        autopro_log_form_submission(array(
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'company' => $company,
            'message' => $message,
            'form_type' => $form_type,
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'timestamp' => current_time('mysql'),
        ));
        
        wp_send_json_success(array(
            'message' => 'Thank you for your message! We\'ll be in touch soon.'
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'Sorry, there was an error sending your message. Please try again.'
        ));
    }
}
add_action('wp_ajax_autopro_submit_form', 'autopro_handle_form_submission');
add_action('wp_ajax_nopriv_autopro_submit_form', 'autopro_handle_form_submission');

/**
 * Log form submission to database (optional)
 */
function autopro_log_form_submission($data) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'autopro_form_submissions';
    
    // Check if table exists, if not create it
    if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") != $table_name) {
        autopro_create_submissions_table();
    }
    
    // Insert data
    $wpdb->insert(
        $table_name,
        array(
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company' => $data['company'],
            'message' => $data['message'],
            'form_type' => $data['form_type'],
            'ip_address' => $data['ip_address'],
            'user_agent' => $data['user_agent'],
            'submitted_at' => $data['timestamp'],
        ),
        array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );
}

/**
 * Create form submissions table
 */
function autopro_create_submissions_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'autopro_form_submissions';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE {$table_name} (
        id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        phone varchar(50),
        company varchar(255),
        message text,
        form_type varchar(50) NOT NULL,
        ip_address varchar(100),
        user_agent text,
        submitted_at datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY email (email),
        KEY submitted_at (submitted_at)
    ) {$charset_collate};";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

/**
 * Create table on theme activation
 */
function autopro_activate_theme() {
    autopro_create_submissions_table();
}
add_action('after_switch_theme', 'autopro_activate_theme');

/**
 * Newsletter subscription handler (example)
 */
function autopro_handle_newsletter_subscription() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'autopro_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed.'));
    }
    
    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid email address.'));
    }
    
    // Here you would integrate with your email service provider
    // (Mailchimp, ConvertKit, etc.)
    
    // For now, just send success
    wp_send_json_success(array(
        'message' => 'Thank you for subscribing!'
    ));
}
add_action('wp_ajax_autopro_newsletter_subscribe', 'autopro_handle_newsletter_subscription');
add_action('wp_ajax_nopriv_autopro_newsletter_subscribe', 'autopro_handle_newsletter_subscription');
