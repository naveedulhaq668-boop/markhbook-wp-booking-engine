<?php
/**
 * User Bookings Dashboard
 */
global $wpdb;

// Get guest from token (already validated by shortcode, but double-check here)
$token = isset($_GET['token']) ? sanitize_text_field($_GET['token']) : null;

if (!$token) {
    return;
}

// Verify token directly (plain SHA1 string comparison)
$guest = $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}mb_guest_users WHERE password_hash = %s",
    $token
));

if (!$guest) {
    return;
}

// Get bookings
$bookings = $wpdb->get_results($wpdb->prepare(
    "SELECT b.*, p.title, p.neighborhood 
     FROM {$wpdb->prefix}mb_bookings b 
     JOIN {$wpdb->prefix}mb_places p ON b.place_id = p.id 
     WHERE b.guest_email = %s 
     ORDER BY b.check_in DESC",
    $guest->email
));
?>

<div class="mb-user-dashboard">
    <h2 style="margin-bottom: 30px;">My Bookings</h2>

    <?php if (empty($bookings)): ?>
        <div class="no-bookings">
            <p>You don't have any bookings yet.</p>
            <a href="<?php echo site_url('/browse-places/'); ?>" class="button">Browse Places</a>
        </div>
    <?php else: ?>
        <div class="bookings-list">
            <?php foreach ($bookings as $booking): ?>
                <div class="booking-card">
                    <div class="booking-header">
                        <h3><?php echo esc_html($booking->title); ?></h3>
                        <span class="booking-status status-<?php echo esc_attr($booking->status); ?>">
                            <?php echo ucfirst(esc_html($booking->status)); ?>
                        </span>
                    </div>

                    <div class="booking-details">
                        <div class="detail-row">
                            <span class="label">📍 Neighborhood:</span>
                            <span><?php echo esc_html($booking->neighborhood); ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="label">📅 Check-in:</span>
                            <span><?php echo esc_html($booking->check_in); ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="label">📅 Check-out:</span>
                            <span><?php echo esc_html($booking->check_out); ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="label">👥 Guests:</span>
                            <span><?php echo intval($booking->guests); ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="label">🛏️ Bedrooms:</span>
                            <span><?php echo intval($booking->bedrooms); ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="label">💰 Total Price:</span>
                            <span class="price">$<?php echo esc_html($booking->total_price); ?></span>
                        </div>
                    </div>

                    <div class="booking-actions">
                        <?php if ($booking->woocommerce_order_id): ?>
                            <?php 
                            $order_url = '#';
                            if (function_exists('wc_get_account_order_details_url')) {
                                $order_url = wc_get_account_order_details_url($booking->woocommerce_order_id);
                            } else {
                                // Fallback if WooCommerce not available
                                $order_url = wc_get_endpoint_url('view-order', $booking->woocommerce_order_id, wc_get_page_permalink('myaccount'));
                            }
                            ?>
                            <a href="<?php echo esc_url($order_url); ?>" class="button button-secondary">
                                View Order #<?php echo intval($booking->woocommerce_order_id); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.mb-user-dashboard {
    padding: 20px;
    max-width: 900px;
    margin: 0 auto;
}

.mb-user-dashboard h2 {
    margin-bottom: 30px;
}

.no-bookings {
    text-align: center;
    padding: 40px 20px;
    background: #f5f5f5;
    border-radius: 8px;
}

.bookings-list {
    display: grid;
    gap: 20px;
}

.booking-card {
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.booking-header h3 {
    margin: 0;
}

.booking-status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.booking-status.status-confirmed {
    background: #d4edda;
    color: #155724;
}

.booking-status.status-pending {
    background: #fff3cd;
    color: #856404;
}

.booking-status.status-canceled {
    background: #f8d7da;
    color: #721c24;
}

.booking-details {
    display: grid;
    gap: 12px;
    margin-bottom: 15px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
}

.detail-row .label {
    font-weight: 500;
    color: #333;
}

.detail-row .price {
    font-weight: bold;
    color: #007bff;
    font-size: 18px;
}

.booking-actions {
    display: flex;
    gap: 10px;
}

.booking-actions .button {
    flex: 1;
    text-align: center;
}
</style>
