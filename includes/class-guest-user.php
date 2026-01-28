<?php
/**
 * Guest User Management
 */

class Mark_Booking_Guest_User {

    public static function init() {
        add_action('wp_ajax_guest_login', array(__CLASS__, 'ajax_guest_login'));
        add_action('wp_ajax_nopriv_guest_login', array(__CLASS__, 'ajax_guest_login'));
    }

    public static function create_guest($email, $token, $order_id) {
        global $wpdb;

        // Check if guest already exists
        $existing = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mb_guest_users WHERE email = %s",
            $email
        ));

        if ($existing) {
            return false;
        }

        // Store token directly (plain SHA1, already secure and random)
        // No need for wp_hash_password - token IS the secure identifier

        // Insert guest user
        $wpdb->insert($wpdb->prefix . 'mb_guest_users', array(
            'email' => $email,
            'password_hash' => $token,
            'order_id' => $order_id,
        ));

        return true;
    }

    public static function ajax_guest_login() {
        check_ajax_referer('mark-booking-nonce', 'mb_nonce');

        $email = sanitize_email($_POST['email']);
        $password = sanitize_text_field($_POST['password']);

        if (!is_email($email)) {
            wp_send_json_error('Invalid email format');
        }

        global $wpdb;
        $guest = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mb_guest_users WHERE email = %s",
            $email
        ));

        if (!$guest) {
            wp_send_json_error('Invalid email or password');
        }

        // Verify password
        if (!wp_check_password($password, $guest->password_hash)) {
            wp_send_json_error('Invalid email or password');
        }

        // Start session if not already started
        if (!isset($_SESSION)) {
            session_start();
        }

        // Set session
        $_SESSION['mb_guest_email'] = $email;
        $_SESSION['mb_guest_id'] = $guest->id;

        wp_send_json_success(array('message' => 'Login successful'));
    }

    public static function get_guest_by_email($email) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mb_guest_users WHERE email = %s",
            $email
        ));
    }

    public static function verify_password($email, $password) {
        $guest = self::get_guest_by_email($email);

        if (!$guest) {
            return false;
        }

        return wp_check_password($password, $guest->password_hash);
    }
}
