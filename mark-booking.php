<?php
/**
 * Plugin Name: Markh Booking
 * Plugin URI: https://github.com/naveedulhaq668-boop/markhbook-wp-booking-engine
 * Description: Complete booking engine for accommodations with WooCommerce checkout integration. Manage properties, availability, and reservations all from your WordPress admin.
 * Version: 1.0.0
 * Author: naveedulhaq
 * Author URI: https://github.com/naveedulhaq668-boop
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: mark-booking
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2+
 * Tested up to: 6.4
 * WC requires at least: 4.0
 * WC tested up to: 8.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define('MARK_BOOKING_PATH', plugin_dir_path(__FILE__));
define('MARK_BOOKING_URL', plugin_dir_url(__FILE__));
define('MARK_BOOKING_VERSION', '1.0.0');
define('MARK_BOOKING_PLUGIN_FILE', __FILE__);

// Require core classes
require_once MARK_BOOKING_PATH . 'includes/class-database.php';
require_once MARK_BOOKING_PATH . 'includes/class-admin.php';
require_once MARK_BOOKING_PATH . 'includes/class-frontend.php';
require_once MARK_BOOKING_PATH . 'includes/class-booking.php';
require_once MARK_BOOKING_PATH . 'includes/class-woocommerce.php';
require_once MARK_BOOKING_PATH . 'includes/class-guest-user.php';
require_once MARK_BOOKING_PATH . 'includes/class-email.php';

// Plugin activation & deactivation
register_activation_hook(__FILE__, 'mark_booking_activate');
register_deactivation_hook(__FILE__, 'mark_booking_deactivate');

function mark_booking_activate() {
    if (!class_exists('WooCommerce')) {
        wp_die(esc_html__('Mark Booking requires WooCommerce to be installed and activated.', 'mark-booking'));
    }
    
    Mark_Booking_Database::create_tables();
    flush_rewrite_rules();
}

function mark_booking_deactivate() {
    flush_rewrite_rules();
}

// Initialize plugin
add_action('plugins_loaded', 'mark_booking_init');

function mark_booking_init() {
    // Load text domain
    load_plugin_textdomain('mark-booking', false, dirname(plugin_basename(__FILE__)) . '/languages');
    
    // Check WooCommerce is active
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', 'mark_booking_woocommerce_missing_notice');
        return;
    }
    
    // Initialize classes
    Mark_Booking_Admin::init();
    Mark_Booking_Frontend::init();
    Mark_Booking_Booking::init();
    Mark_Booking_WooCommerce::init();
    Mark_Booking_Guest_User::init();
    Mark_Booking_Email::init();
}

function mark_booking_woocommerce_missing_notice() {
    ?>
    <div class="notice notice-error">
        <p>
            <strong><?php esc_html_e('Mark Booking Error:', 'mark-booking'); ?></strong> 
            <?php esc_html_e('This plugin requires WooCommerce to be installed and activated.', 'mark-booking'); ?>
        </p>
    </div>
    <?php
}

// Enqueue admin scripts
add_action('admin_enqueue_scripts', 'mark_booking_admin_scripts');

function mark_booking_admin_scripts($hook_suffix) {
    // Only load on Mark Booking pages
    if (strpos($hook_suffix, 'mark-booking') === false) {
        return;
    }
    
    wp_enqueue_style('mark-booking-admin', MARK_BOOKING_URL . 'assets/css/admin.css', array(), MARK_BOOKING_VERSION);
    wp_enqueue_script('mark-booking-admin', MARK_BOOKING_URL . 'assets/js/admin.js', array('jquery'), MARK_BOOKING_VERSION, true);
    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_style('jquery-ui-style', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
}

// Enqueue frontend scripts
add_action('wp_enqueue_scripts', 'mark_booking_frontend_scripts');

function mark_booking_frontend_scripts() {
    wp_enqueue_style('mark-booking-frontend', MARK_BOOKING_URL . 'assets/css/frontend.css', array(), MARK_BOOKING_VERSION);
    wp_enqueue_script('mark-booking-frontend', MARK_BOOKING_URL . 'assets/js/frontend.js', array('jquery'), MARK_BOOKING_VERSION, true);
    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_style('jquery-ui-style', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
    
    // Get page URLs for shortcodes
    $listings_page = get_page_by_title('Browse Places');
    $detail_page = get_page_by_title('Single Place');
    
    wp_localize_script('mark-booking-frontend', 'markBookingData', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mark-booking-nonce'),
        'listingsPageUrl' => $listings_page ? get_permalink($listings_page) : home_url('/browse-places/'),
        'detailPageUrl' => $detail_page ? get_permalink($detail_page) : home_url('/single-place/'),
    ));
}
