<?php
/**
 * Admin Interface & CRUD Operations
 */

class Mark_Booking_Admin {

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
        add_action('admin_init', array(__CLASS__, 'handle_place_actions'));
        add_action('admin_init', array(__CLASS__, 'handle_amenity_actions'));
    }

    public static function add_admin_menu() {
        add_menu_page(
            'Mark Booking',
            'Mark Booking',
            'manage_options',
            'mark-booking',
            array(__CLASS__, 'dashboard_page'),
            'dashicons-calendar',
            30
        );

        add_submenu_page(
            'mark-booking',
            'Places',
            'Places',
            'manage_options',
            'mark-booking-places',
            array(__CLASS__, 'places_page')
        );

        add_submenu_page(
            'mark-booking',
            'Add Place',
            'Add Place',
            'manage_options',
            'mark-booking-place-add',
            array(__CLASS__, 'place_form_page')
        );

        add_submenu_page(
            'mark-booking',
            'Amenities',
            'Amenities',
            'manage_options',
            'mark-booking-amenities',
            array(__CLASS__, 'amenities_page')
        );

        add_submenu_page(
            'mark-booking',
            'Bookings',
            'Bookings',
            'manage_options',
            'mark-booking-bookings',
            array(__CLASS__, 'bookings_page')
        );

        add_submenu_page(
            'mark-booking',
            'Guest Users',
            'Guest Users',
            'manage_options',
            'mark-booking-guests',
            array(__CLASS__, 'guests_page')
        );
    }

    public static function dashboard_page() {
        global $wpdb;
        $total_places = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}mb_places");
        $total_bookings = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}mb_bookings WHERE status='confirmed'");
        $total_guests = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}mb_guest_users");
        
        include MARK_BOOKING_PATH . 'admin/dashboard.php';
    }

    public static function places_page() {
        include MARK_BOOKING_PATH . 'admin/places-list.php';
    }

    public static function place_form_page() {
        include MARK_BOOKING_PATH . 'admin/place-form.php';
    }

    public static function amenities_page() {
        include MARK_BOOKING_PATH . 'admin/amenities.php';
    }

    public static function bookings_page() {
        include MARK_BOOKING_PATH . 'admin/bookings-list.php';
    }

    public static function guests_page() {
        include MARK_BOOKING_PATH . 'admin/guests-list.php';
    }

    // Place CRUD Operations
    public static function handle_place_actions() {
        if (!current_user_can('manage_options')) return;

        // Delete place
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['place_id'])) {
            check_admin_referer('mark-booking-delete-place');
            global $wpdb;
            $place_id = intval($_GET['place_id']);
            $wpdb->delete($wpdb->prefix . 'mb_places', array('id' => $place_id));
            wp_safe_remote_post(admin_url('admin-ajax.php'), array(
                'blocking' => false,
                'sslverify' => apply_filters('https_local_over_ssl', false),
            ));
            wp_redirect(admin_url('admin.php?page=mark-booking-places&deleted=1'));
            exit;
        }

        // Save place
        if (isset($_POST['mark_booking_place_nonce']) && wp_verify_nonce($_POST['mark_booking_place_nonce'], 'mark-booking-place')) {
            self::save_place($_POST);
        }
    }

    public static function save_place($data) {
        global $wpdb;

        $place_id = isset($data['place_id']) ? intval($data['place_id']) : 0;
        $place_data = array(
            'title' => sanitize_text_field($data['title']),
            'neighborhood' => sanitize_text_field($data['neighborhood']),
            'price_per_night' => floatval($data['price_per_night']),
            'bedrooms' => intval($data['bedrooms']),
            'guests' => intval($data['guests']),
            'bathrooms' => intval($data['bathrooms']),
            'description' => wp_kses_post($data['description']),
            'featured_image_id' => intval($data['featured_image_id']),
            'featured' => isset($data['featured']) ? 1 : 0,
            'availability_start' => sanitize_text_field($data['availability_start']),
            'availability_end' => sanitize_text_field($data['availability_end']),
        );

        if ($place_id) {
            $wpdb->update($wpdb->prefix . 'mb_places', $place_data, array('id' => $place_id));
        } else {
            $wpdb->insert($wpdb->prefix . 'mb_places', $place_data);
            $place_id = $wpdb->insert_id;
        }

        // Save amenities
        if (isset($data['amenities'])) {
            $wpdb->delete($wpdb->prefix . 'mb_place_amenities', array('place_id' => $place_id));
            foreach ($data['amenities'] as $amenity_id) {
                $wpdb->insert($wpdb->prefix . 'mb_place_amenities', array(
                    'place_id' => $place_id,
                    'amenity_id' => intval($amenity_id),
                ));
            }
        }

        // Save gallery images
        if (isset($data['gallery_images'])) {
            $wpdb->delete($wpdb->prefix . 'mb_place_images', array('place_id' => $place_id));
            $order = 0;
            foreach ($data['gallery_images'] as $image_id) {
                $wpdb->insert($wpdb->prefix . 'mb_place_images', array(
                    'place_id' => $place_id,
                    'image_id' => intval($image_id),
                    'display_order' => $order++,
                ));
            }
        }

        wp_redirect(admin_url('admin.php?page=mark-booking-places&saved=1'));
        exit;
    }

    // Amenity CRUD Operations
    public static function handle_amenity_actions() {
        if (!current_user_can('manage_options')) return;

        if (isset($_POST['mark_booking_amenity_nonce']) && wp_verify_nonce($_POST['mark_booking_amenity_nonce'], 'mark-booking-amenity')) {
            self::save_amenity($_POST);
        }

        if (isset($_GET['action']) && $_GET['action'] === 'delete_amenity' && isset($_GET['amenity_id'])) {
            check_admin_referer('mark-booking-delete-amenity');
            global $wpdb;
            $amenity_id = intval($_GET['amenity_id']);
            $wpdb->delete($wpdb->prefix . 'mb_amenities', array('id' => $amenity_id));
            wp_redirect(admin_url('admin.php?page=mark-booking-amenities&deleted=1'));
            exit;
        }
    }

    public static function save_amenity($data) {
        global $wpdb;
        $amenity_id = isset($data['amenity_id']) ? intval($data['amenity_id']) : 0;
        
        $amenity_data = array(
            'name' => sanitize_text_field($data['amenity_name']),
            'icon' => sanitize_text_field($data['amenity_icon']),
        );

        if ($amenity_id) {
            $wpdb->update($wpdb->prefix . 'mb_amenities', $amenity_data, array('id' => $amenity_id));
        } else {
            $wpdb->insert($wpdb->prefix . 'mb_amenities', $amenity_data);
        }

        wp_redirect(admin_url('admin.php?page=mark-booking-amenities&saved=1'));
        exit;
    }
}
