<?php
/**
 * Frontend Shortcodes & Views
 */

class Mark_Booking_Frontend {

    public static function init() {
        add_shortcode('place_search_form', array(__CLASS__, 'search_form_shortcode'));
        add_shortcode('featured_places', array(__CLASS__, 'featured_places_shortcode'));
        add_shortcode('place_listings', array(__CLASS__, 'place_listings_shortcode'));
        add_shortcode('place_detail', array(__CLASS__, 'place_detail_shortcode'));
        add_shortcode('user_bookings', array(__CLASS__, 'user_bookings_shortcode'));
        add_action('wp_ajax_filter_places', array(__CLASS__, 'ajax_filter_places'));
        add_action('wp_ajax_nopriv_filter_places', array(__CLASS__, 'ajax_filter_places'));
        add_action('wp_ajax_check_availability', array(__CLASS__, 'ajax_check_availability'));
        add_action('wp_ajax_nopriv_check_availability', array(__CLASS__, 'ajax_check_availability'));
    }

    public static function search_form_shortcode() {
        ob_start();
        include MARK_BOOKING_PATH . 'frontend/search-form.php';
        return ob_get_clean();
    }

    public static function featured_places_shortcode($atts) {
        $atts = shortcode_atts(array(
            'count' => 4,
        ), $atts);

        global $wpdb;
        $places = $wpdb->get_results("
            SELECT * FROM {$wpdb->prefix}mb_places 
            WHERE featured = 1 
            LIMIT " . intval($atts['count'])
        );

        $detail_page_url = self::get_detail_page_url();

        ob_start();
        include MARK_BOOKING_PATH . 'frontend/featured-places.php';
        return ob_get_clean();
    }

    public static function place_listings_shortcode() {
        $detail_page_url = self::get_detail_page_url();

        ob_start();
        include MARK_BOOKING_PATH . 'frontend/place-listings.php';
        return ob_get_clean();
    }

    public static function place_detail_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
        ), $atts);

        global $wpdb;
        $place_id = intval($atts['id']);
        if (!$place_id) {
            $place_id = isset($_GET['place_id']) ? intval($_GET['place_id']) : 0;
        }

        if (!$place_id) {
            return '<div class="mb-alert">' . esc_html__('Place not found.', 'mark-booking') . '</div>';
        }

        $place = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mb_places WHERE id = %d",
            $place_id
        ));

        if (!$place) {
            return '<div class="mb-alert">' . esc_html__('Place not found.', 'mark-booking') . '</div>';
        }

        ob_start();
        include MARK_BOOKING_PATH . 'frontend/place-detail.php';
        return ob_get_clean();
    }

    public static function user_bookings_shortcode() {
        global $wpdb;
        
        // Check for token in URL
        $token = isset($_GET['token']) ? sanitize_text_field($_GET['token']) : null;
        
        if (!$token) {
            return '<div class="notice notice-warning"><p>Invalid or missing access token. Please use the link from your booking confirmation email.</p></div>';
        }

        // Verify token directly (plain SHA1 string comparison)
        $guest = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mb_guest_users WHERE password_hash = %s",
            $token
        ));

        if (!$guest) {
            return '<div class="notice notice-warning"><p>Invalid access token. Please check your booking confirmation email.</p></div>';
        }

        // Token is valid, get bookings for this guest
        $bookings = $wpdb->get_results($wpdb->prepare(
            "SELECT b.*, p.title, p.neighborhood, p.price_per_night 
             FROM {$wpdb->prefix}mb_bookings b 
             JOIN {$wpdb->prefix}mb_places p ON b.place_id = p.id 
             WHERE b.guest_email = %s 
             ORDER BY b.check_in DESC",
            $guest->email
        ));

        ob_start();
        include MARK_BOOKING_PATH . 'frontend/user-bookings.php';
        return ob_get_clean();
    }

    public static function ajax_filter_places() {
        check_ajax_referer('mark-booking-nonce', 'mb_nonce');

        global $wpdb;
        $neighborhood = isset($_POST['neighborhood']) ? sanitize_text_field($_POST['neighborhood']) : '';
        $bedrooms = isset($_POST['bedrooms']) ? intval($_POST['bedrooms']) : 0;
        $guests = isset($_POST['guests']) ? intval($_POST['guests']) : 0;
        $check_in = isset($_POST['check_in']) ? sanitize_text_field($_POST['check_in']) : '';
        $check_out = isset($_POST['check_out']) ? sanitize_text_field($_POST['check_out']) : '';

        $query = "SELECT * FROM {$wpdb->prefix}mb_places WHERE 1=1";

        if ($neighborhood) {
            $query .= $wpdb->prepare(" AND neighborhood LIKE %s", '%' . $wpdb->esc_like($neighborhood) . '%');
        }

        if ($bedrooms) {
            $query .= $wpdb->prepare(" AND bedrooms >= %d", $bedrooms);
        }

        if ($guests) {
            $query .= $wpdb->prepare(" AND guests >= %d", $guests);
        }

        // Check availability if dates provided
        if ($check_in && $check_out) {
            $check_in = sanitize_text_field($check_in);
            $check_out = sanitize_text_field($check_out);
            
            // Exclude places with overlapping bookings
            $query .= $wpdb->prepare(
                " AND id NOT IN (
                SELECT place_id FROM {$wpdb->prefix}mb_bookings 
                WHERE status = 'confirmed' 
                AND check_in < %s 
                AND check_out > %s
            )",
                $check_out,
                $check_in
            );
        }

        $places = $wpdb->get_results($query);
        wp_send_json_success($places);
    }

    public static function ajax_check_availability() {
        check_ajax_referer('mark-booking-nonce', 'mb_nonce');

        global $wpdb;
        $place_id = intval($_POST['place_id']);
        $check_in = sanitize_text_field($_POST['check_in']);
        $check_out = sanitize_text_field($_POST['check_out']);

        // Check if dates overlap with any confirmed booking
        $overlap = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}mb_bookings 
             WHERE place_id = %d 
             AND status = 'confirmed' 
             AND check_in < %s 
             AND check_out > %s",
            $place_id,
            $check_out,
            $check_in
        ));

        wp_send_json_success(array('available' => $overlap == 0));
    }

    // Helper function to get detail page URL
    public static function get_detail_page_url() {
        $detail_page = get_page_by_title('Single Place');
        return $detail_page ? get_permalink($detail_page) : home_url('/single-place/');
    }

    // Helper function to get listings page URL
    public static function get_listings_page_url() {
        $listings_page = get_page_by_title('Browse Places');
        return $listings_page ? get_permalink($listings_page) : home_url('/browse-places/');
    }
}
