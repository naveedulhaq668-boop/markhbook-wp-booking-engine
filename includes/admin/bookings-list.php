<?php
/**
 * Bookings List
 */
global $wpdb;

// Handle bulk delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['booking_ids'])) {
    check_admin_referer('mb_delete_bookings');
    
    $booking_ids = array_map('intval', $_POST['booking_ids']);
    $ids_placeholders = implode(',', $booking_ids);
    
    // Get order IDs to delete
    $orders = $wpdb->get_results("
        SELECT woocommerce_order_id FROM {$wpdb->prefix}mb_bookings 
        WHERE id IN ($ids_placeholders)
    ");
    
    // Delete orders from WooCommerce first (this will trigger our hook to delete bookings)
    foreach ($orders as $order) {
        if ($order->woocommerce_order_id) {
            wp_delete_post($order->woocommerce_order_id, true);
        }
    }
    
    // Delete any remaining bookings without orders
    $wpdb->query("DELETE FROM {$wpdb->prefix}mb_bookings WHERE id IN ($ids_placeholders)");
    
    echo '<div class="notice notice-success"><p>' . count($booking_ids) . ' booking(s) deleted successfully.</p></div>';
}

// Handle single delete
if (isset($_GET['delete']) && isset($_GET['_wpnonce'])) {
    check_admin_referer('mb_delete_booking_' . $_GET['delete']);
    
    $booking_id = intval($_GET['delete']);
    $booking = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}mb_bookings WHERE id = $booking_id");
    
    if ($booking && $booking->woocommerce_order_id) {
        wp_delete_post($booking->woocommerce_order_id, true);
    }
    
    $wpdb->delete($wpdb->prefix . 'mb_bookings', array('id' => $booking_id));
    
    echo '<div class="notice notice-success"><p>Booking deleted successfully.</p></div>';
}

$bookings = $wpdb->get_results("
    SELECT b.*, p.title, p.neighborhood 
    FROM {$wpdb->prefix}mb_bookings b 
    JOIN {$wpdb->prefix}mb_places p ON b.place_id = p.id 
    ORDER BY b.check_in DESC
");
?>

<div class="wrap">
    <h1>Bookings</h1>

    <form method="post" id="bookings-form">
        <?php wp_nonce_field('mb_delete_bookings'); ?>
        
        <div class="tablenav top">
            <div class="alignleft actions">
                <select name="action">
                    <option value="">Bulk Actions</option>
                    <option value="delete">Delete</option>
                </select>
                <input type="submit" name="submit" id="doaction" class="button action" value="Apply">
            </div>
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <td class="manage-column column-cb check-column">
                        <input type="checkbox" id="cb-select-all-1">
                    </td>
                    <th>ID</th>
                    <th>Place</th>
                    <th>Guest Email</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Guests</th>
                    <th>Bedrooms</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order ID</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td class="check-column">
                            <input type="checkbox" name="booking_ids[]" value="<?php echo intval($booking->id); ?>">
                        </td>
                        <td><?php echo intval($booking->id); ?></td>
                        <td>
                            <strong><?php echo esc_html($booking->title); ?></strong><br>
                            <small><?php echo esc_html($booking->neighborhood); ?></small>
                        </td>
                        <td><?php echo esc_html($booking->guest_email); ?></td>
                        <td><?php echo esc_html($booking->check_in); ?></td>
                        <td><?php echo esc_html($booking->check_out); ?></td>
                        <td><?php echo intval($booking->guests); ?></td>
                        <td><?php echo intval($booking->bedrooms); ?></td>
                        <td>$<?php echo esc_html($booking->total_price); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo esc_attr($booking->status); ?>">
                                <?php echo ucfirst(esc_html($booking->status)); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($booking->woocommerce_order_id): ?>
                                <a href="<?php echo admin_url('post.php?post=' . $booking->woocommerce_order_id . '&action=edit'); ?>" target="_blank">
                                    #<?php echo $booking->woocommerce_order_id; ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=mark-bookings&delete=' . $booking->id), 'mb_delete_booking_' . $booking->id); ?>" class="button button-small button-link-delete" onclick="return confirm('Delete this booking?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    $('#cb-select-all-1').on('change', function() {
        $('input[name="booking_ids[]"]').prop('checked', this.checked);
    });
});
</script>

<style>
.status-badge {
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

.status-confirmed {
    background: #28a745;
    color: white;
}

.status-pending {
    background: #ffc107;
    color: #333;
}

.status-canceled {
    background: #dc3545;
    color: white;
}
</style>
