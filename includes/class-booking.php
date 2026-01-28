<?php
/**
 * Booking Logic & WooCommerce Integration
 */

if (!defined('ABSPATH')) exit;

class Mark_Booking_Booking {

    const BOOKING_PRODUCT_ID = 70; // <-- change if needed

    public static function init() {

        // AJAX
        add_action('wp_ajax_create_booking', [__CLASS__, 'ajax_create_booking']);
        add_action('wp_ajax_nopriv_create_booking', [__CLASS__, 'ajax_create_booking']);

        // Cart / Checkout
        add_action('woocommerce_before_calculate_totals', [__CLASS__, 'set_dynamic_price']);
        add_filter('woocommerce_cart_item_name', [__CLASS__, 'cart_item_name'], 10, 2);
        add_filter('woocommerce_get_item_data', [__CLASS__, 'cart_item_meta'], 10, 2);

        // Order
        add_action(
            'woocommerce_checkout_create_order_line_item',
            [__CLASS__, 'add_booking_meta_to_order'],
            10,
            3
        );

        // Auto-populate checkout email field
        add_filter('woocommerce_checkout_get_value', [__CLASS__, 'auto_populate_email'], 10, 2);

        // Disable WooCommerce customer email, send custom booking email instead
        add_action('woocommerce_order_status_processing', [__CLASS__, 'on_order_paid']);
        add_action('woocommerce_order_status_completed', [__CLASS__, 'on_order_paid']);
        add_filter('woocommerce_email_enabled_customer_processing_order', [__CLASS__, 'disable_woo_email']);
        add_filter('woocommerce_email_enabled_customer_completed_order', [__CLASS__, 'disable_woo_email']);

        // Delete booking when order is deleted
        add_action('woocommerce_delete_order', [__CLASS__, 'on_order_deleted']);

        // Customize order display on order-received page and emails
        add_filter('woocommerce_order_item_name', [__CLASS__, 'customize_order_item_name'], 10, 2);
        add_filter('woocommerce_order_item_meta_get_formatted', [__CLASS__, 'customize_order_item_meta'], 10, 3);
    }

    /**
     * Create booking + add to cart
     */
    public static function ajax_create_booking() {

        check_ajax_referer('mark_booking_create_booking', 'mb_nonce');

        global $wpdb;

        try {
            $place_id  = intval($_POST['place_id']);
            $check_in  = sanitize_text_field($_POST['check_in']);
            $check_out = sanitize_text_field($_POST['check_out']);
            $guests    = intval($_POST['guests']);
            $bedrooms  = intval($_POST['bedrooms']);

            $check_in_ts  = strtotime($check_in);
            $check_out_ts = strtotime($check_out);

            if (!$check_in_ts || !$check_out_ts || $check_in_ts >= $check_out_ts) {
                wp_send_json_error('Invalid dates');
            }

            $place = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT * FROM {$wpdb->prefix}mb_places WHERE id = %d",
                    $place_id
                )
            );

            if (!$place) {
                wp_send_json_error('Place not found');
            }

            // Overlap check
            $overlap = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}mb_bookings
                     WHERE place_id = %d
                     AND status = 'confirmed'
                     AND check_in < %s
                     AND check_out > %s",
                    $place_id,
                    $check_out,
                    $check_in
                )
            );

            if ($overlap > 0) {
                wp_send_json_error('Dates not available');
            }

            $nights = ceil(($check_out_ts - $check_in_ts) / DAY_IN_SECONDS);
            $total_price = $nights * $place->price_per_night;

            // Empty cart
            WC()->cart->empty_cart();

            // Booking data stored INSIDE cart item
            $cart_item_data = [
                'mb_booking' => [
                    'place_id' => $place_id,
                    'place_title' => $place->title,
                    'check_in' => $check_in,
                    'check_out' => $check_out,
                    'guests' => $guests,
                    'bedrooms' => $bedrooms,
                    'nights' => $nights,
                    'price_per_night' => $place->price_per_night,
                    'total_price' => $total_price,
                ],
                'unique_key' => md5(microtime())
            ];

            WC()->cart->add_to_cart(
                self::BOOKING_PRODUCT_ID,
                1,
                0,
                [],
                $cart_item_data
            );

            wp_send_json_success([
                'redirect' => wc_get_checkout_url()
            ]);

        } catch (Exception $e) {
            wp_send_json_error($e->getMessage());
        }
    }

    /**
     * Set dynamic booking price
     */
    public static function set_dynamic_price($cart) {
        if (is_admin() && !defined('DOING_AJAX')) return;

        foreach ($cart->get_cart() as $cart_item) {
            if (isset($cart_item['mb_booking']['total_price'])) {
                $cart_item['data']->set_price(
                    $cart_item['mb_booking']['total_price']
                );
            }
        }
    }

    /**
     * Cart item title
     */
    public static function cart_item_name($name, $cart_item) {
        if (!isset($cart_item['mb_booking'])) return $name;

        $b = $cart_item['mb_booking'];

        return sprintf(
            '%s<br><small>%s → %s (%d nights)</small>',
            esc_html($b['place_title']),
            esc_html($b['check_in']),
            esc_html($b['check_out']),
            $b['nights']
        );
    }

    /**
     * Cart item meta
     */
    public static function cart_item_meta($data, $cart_item) {
        if (!isset($cart_item['mb_booking'])) return $data;

        $b = $cart_item['mb_booking'];

        $data[] = ['key' => 'Guests', 'value' => $b['guests']];
        $data[] = ['key' => 'Bedrooms', 'value' => $b['bedrooms']];
        $data[] = ['key' => 'Price / Night', 'value' => wc_price($b['price_per_night'])];

        return $data;
    }

    /**
     * Save booking data to order
     */
    public static function add_booking_meta_to_order($item, $cart_item_key, $values) {
        if (!isset($values['mb_booking'])) return;

        foreach ($values['mb_booking'] as $key => $value) {
            $item->add_meta_data('_mb_' . $key, $value);
        }
    }

    /**
     * Disable WooCommerce default customer email
     */
    public static function disable_woo_email() {
        return false;
    }

    /**
     * Auto-populate billing email with booking email
     */
    public static function auto_populate_email($value, $key) {
        return $value;
    }

    /**
     * Order paid → create booking + guest user + send custom email
     */
    public static function on_order_paid($order_id) {

        global $wpdb;

        $order = wc_get_order($order_id);

        foreach ($order->get_items() as $item) {

            $place_id = $item->get_meta('_mb_place_id');
            if (!$place_id) continue;

            $exists = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}mb_bookings
                     WHERE woocommerce_order_id = %d",
                    $order_id
                )
            );

            if ($exists) return;

            // Get email from checkout (billing email)
            $guest_email = $order->get_billing_email();
            
            $wpdb->insert(
                "{$wpdb->prefix}mb_bookings",
                [
                    'place_id' => $place_id,
                    'guest_email' => $guest_email,
                    'check_in' => $item->get_meta('_mb_check_in'),
                    'check_out' => $item->get_meta('_mb_check_out'),
                    'guests' => $item->get_meta('_mb_guests'),
                    'bedrooms' => $item->get_meta('_mb_bedrooms'),
                    'total_price' => $order->get_total(),
                    'status' => 'confirmed',
                    'woocommerce_order_id' => $order_id,
                ]
            );

            // Create guest user with generated token
            $token = sha1(uniqid('', true));
            Mark_Booking_Guest_User::create_guest($guest_email, $token, $order_id);

            // Send custom booking confirmation email with token link
            self::send_booking_confirmation_email($order_id, $guest_email, $token, $item);
        }
    }

    /**
     * Send custom booking confirmation email
     */
    public static function send_booking_confirmation_email($order_id, $email, $token, $item) {

        $order = wc_get_order($order_id);
        
        $place_title = $item->get_meta('_mb_place_title');
        $check_in = $item->get_meta('_mb_check_in');
        $check_out = $item->get_meta('_mb_check_out');
        $nights = $item->get_meta('_mb_nights');
        $total_price = $order->get_total();

        // Get dashboard page URL with token
        $dashboard_page = get_page_by_title('My Bookings');
        $dashboard_url = $dashboard_page ? get_permalink($dashboard_page) : home_url();
        $booking_link = add_query_arg('token', $token, $dashboard_url);

        $subject = "Booking Confirmation - {$place_title}";
        
        $message = "
            <h2>Your Booking is Confirmed!</h2>
            
            <h3>Booking Details</h3>
            <ul>
                <li><strong>Place:</strong> {$place_title}</li>
                <li><strong>Check-in:</strong> {$check_in}</li>
                <li><strong>Check-out:</strong> {$check_out}</li>
                <li><strong>Nights:</strong> {$nights}</li>
                <li><strong>Total Price:</strong> " . wc_price($total_price) . "</li>
            </ul>
            
            <h3>View Your Booking</h3>
            <p><a href='{$booking_link}' style='background: #0073aa; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>View Your Bookings</a></p>
            
            <p style='color: #666; font-size: 12px;'>Or copy this link: {$booking_link}</p>
            
            <p>Thank you for booking with us!</p>
        ";

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
        ];

        wp_mail($email, $subject, $message, $headers);
    }

    /**
     * Delete booking when WooCommerce order is deleted
     */
    public static function on_order_deleted($order_id) {
        global $wpdb;
        $wpdb->delete(
            "{$wpdb->prefix}mb_bookings",
            ['woocommerce_order_id' => $order_id]
        );
    }

    /**
     * Customize order item name on order-received page and emails
     */
    public static function customize_order_item_name($product_name, $item) {
        if ($item->get_meta('_mb_place_id')) {
            $product_name = $item->get_meta('_mb_place_title');
        }
        return $product_name;
    }

    /**
     * Customize order item meta on order-received page and emails
     */
    public static function customize_order_item_meta($formatted, $meta, $item) {
        if ($meta->key === '_mb_place_id') {
            return ''; // Hide place ID
        }
        if (strpos($meta->key, '_mb_') === 0) {
            $label = str_replace('_mb_', '', $meta->key);
            $label = ucwords(str_replace('_', ' ', $label));
            
            if ($meta->key === '_mb_total_price') {
                return $label . ': ' . wc_price($meta->value);
            }
            
            return $label . ': ' . $meta->value;
        }
        return $formatted;
    }
}

// INIT
Mark_Booking_Booking::init();
