<?php
/**
 * WooCommerce Integration
 */

class Mark_Booking_WooCommerce {

    public static function init() {
        add_action('woocommerce_order_status_completed', array(__CLASS__, 'on_order_completed'));
        add_action('woocommerce_order_status_processing', array(__CLASS__, 'on_order_completed'));
        add_filter('woocommerce_email_classes', array(__CLASS__, 'add_custom_email_class'));
        add_filter('woocommerce_order_data_store_cpt_args', array(__CLASS__, 'register_order_type'));
    }

    public static function on_order_completed($order_id) {
        $booking_id = get_post_meta($order_id, '_mb_booking_id', true);

        if ($booking_id) {
            global $wpdb;
            $booking = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}mb_bookings WHERE id = {$booking_id}");

            // Confirm booking
            Mark_Booking_Booking::confirm_booking($order_id);

            // Create guest user
            $order = wc_get_order($order_id);
            $guest_email = $order->get_billing_email();
            
            $password = wp_generate_password(12, true);
            Mark_Booking_Guest_User::create_guest($guest_email, $password, $order_id);

            // Send confirmation email
            Mark_Booking_Email::send_booking_confirmation($order_id, $guest_email, $password);
        }
    }

    public static function add_custom_email_class($email_classes) {
        require_once MARK_BOOKING_PATH . 'includes/class-email.php';
        $email_classes['Mark_Booking_Email_Confirmation'] = 'Mark_Booking_Email_Confirmation';
        return $email_classes;
    }

    public static function register_order_type($args) {
        return $args;
    }
}
