<?php
/**
 * Database Tables Setup
 */

class Mark_Booking_Database {

    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Places table
        $places_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_places (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            neighborhood varchar(255) NOT NULL,
            price_per_night decimal(10, 2) NOT NULL,
            bedrooms int(11) NOT NULL,
            guests int(11) NOT NULL,
            bathrooms int(11) NOT NULL,
            featured_image_id bigint(20),
            description longtext,
            featured tinyint(1) DEFAULT 0,
            availability_start date,
            availability_end date,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            INDEX (featured),
            INDEX (neighborhood),
            INDEX (availability_start),
            INDEX (availability_end)
        ) $charset_collate;";

        // Place amenities table
        $amenities_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_amenities (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            icon varchar(255),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY name (name)
        ) $charset_collate;";

        // Place amenities relationship table
        $place_amenities_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_place_amenities (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            place_id bigint(20) NOT NULL,
            amenity_id bigint(20) NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY place_amenity (place_id, amenity_id),
            FOREIGN KEY (place_id) REFERENCES {$wpdb->prefix}mb_places(id) ON DELETE CASCADE,
            FOREIGN KEY (amenity_id) REFERENCES {$wpdb->prefix}mb_amenities(id) ON DELETE CASCADE,
            INDEX (place_id),
            INDEX (amenity_id)
        ) $charset_collate;";

        // Bookings table
        $bookings_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_bookings (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            place_id bigint(20) NOT NULL,
            guest_email varchar(255) NOT NULL,
            check_in date NOT NULL,
            check_out date NOT NULL,
            guests int(11) NOT NULL,
            bedrooms int(11) NOT NULL,
            total_price decimal(10, 2) NOT NULL,
            status varchar(50) DEFAULT 'pending',
            woocommerce_order_id bigint(20),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            FOREIGN KEY (place_id) REFERENCES {$wpdb->prefix}mb_places(id) ON DELETE CASCADE,
            INDEX (place_id),
            INDEX (guest_email),
            INDEX (check_in),
            INDEX (check_out),
            INDEX (status),
            INDEX (woocommerce_order_id)
        ) $charset_collate;";

        // Place images table
        $images_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_place_images (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            place_id bigint(20) NOT NULL,
            image_id bigint(20) NOT NULL,
            display_order int(11) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            FOREIGN KEY (place_id) REFERENCES {$wpdb->prefix}mb_places(id) ON DELETE CASCADE,
            INDEX (place_id)
        ) $charset_collate;";

        // Guest users table
        $guests_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_guest_users (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            email varchar(255) NOT NULL,
            password_hash varchar(255) NOT NULL,
            order_id bigint(20) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY email (email),
            INDEX (order_id)
        ) $charset_collate;";

        // Place ratings/reviews (static)
        $reviews_sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mb_place_ratings (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            place_id bigint(20) NOT NULL,
            rating decimal(2, 1) NOT NULL,
            display_count int(11) DEFAULT 0,
            PRIMARY KEY (id),
            FOREIGN KEY (place_id) REFERENCES {$wpdb->prefix}mb_places(id) ON DELETE CASCADE,
            UNIQUE KEY place_id (place_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($places_sql);
        dbDelta($amenities_sql);
        dbDelta($place_amenities_sql);
        dbDelta($bookings_sql);
        dbDelta($images_sql);
        dbDelta($guests_sql);
        dbDelta($reviews_sql);
    }
}
