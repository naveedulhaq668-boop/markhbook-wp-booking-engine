<?php
/**
 * Bookings List
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}

global $wpdb;

// Handle bulk delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['booking_ids'])) {
    check_admin_referer('mb_delete_bookings');
    
    $booking_ids = array_map('intval', $_POST['booking_ids']);
    
    // Prepare placeholders for safe query
    $placeholders = implode(',', array_fill(0, count($booking_ids), '%d'));
    $query = $wpdb->prepare(
        "SELECT woocommerce_order_id FROM {$wpdb->prefix}mb_bookings WHERE id IN ($placeholders)",
        ...$booking_ids
    );
    $orders = $wpdb->get_results($query);
    
    // Delete orders from WooCommerce first (this will trigger our hook to delete bookings)
    foreach ($orders as $order) {
        if ($order->woocommerce_order_id) {
            wp_delete_post($order->woocommerce_order_id, true);
        }
    }
    
    // Delete any remaining bookings without orders
    $delete_query = $wpdb->prepare(
        "DELETE FROM {$wpdb->prefix}mb_bookings WHERE id IN ($placeholders)",
        ...$booking_ids
    );
    $wpdb->query($delete_query);
    
    echo '<div class="notice notice-success"><p>' . count($booking_ids) . esc_html__(' booking(s) deleted successfully.', 'mark-booking') . '</p></div>';
}

// Handle single delete
if (isset($_GET['delete']) && isset($_GET['_wpnonce'])) {
    check_admin_referer('mb_delete_booking_' . $_GET['delete']);
    
    $booking_id = intval($_GET['delete']);
    $booking = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}mb_bookings WHERE id = %d",
        $booking_id
    ));
    
    if ($booking && $booking->woocommerce_order_id) {
        wp_delete_post($booking->woocommerce_order_id, true);
    }
    
    $wpdb->delete($wpdb->prefix . 'mb_bookings', array('id' => $booking_id));
    
    echo '<div class="notice notice-success"><p>' . esc_html__('Booking deleted successfully.', 'mark-booking') . '</p></div>';
}

$bookings = $wpdb->get_results("
    SELECT b.*, p.title, p.neighborhood 
    FROM {$wpdb->prefix}mb_bookings b 
    JOIN {$wpdb->prefix}mb_places p ON b.place_id = p.id 
    ORDER BY b.check_in DESC
");
?>

<div class="wrap">
    <h1><?php esc_html_e('Bookings', 'mark-booking'); ?></h1>

    <form method="post" id="bookings-form">
        <?php wp_nonce_field('mb_delete_bookings'); ?>
        
        <div class="tablenav top">
            <div class="alignleft actions">
                <select name="action">
                    <option value=""><?php esc_html_e('Bulk Actions', 'mark-booking'); ?></option>
                    <option value="delete"><?php esc_html_e('Delete', 'mark-booking'); ?></option>
                </select>
                <input type="submit" name="submit" id="doaction" class="button action" value="<?php esc_attr_e('Apply', 'mark-booking'); ?>">
            </div>
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <td class="manage-column column-cb check-column">
                        <input type="checkbox" id="cb-select-all-1">
                    </td>
                    <th><?php esc_html_e('ID', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Place', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Guest Email', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Check-in', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Check-out', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Guests', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Bedrooms', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Total Price', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Status', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Order ID', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Action', 'mark-booking'); ?></th>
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
                        <td><?php echo esc_html(wc_price($booking->total_price)); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo esc_attr($booking->status); ?>">
                                <?php echo esc_html(ucfirst($booking->status)); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($booking->woocommerce_order_id): ?>
                                <a href="<?php echo esc_url(admin_url('post.php?post=' . intval($booking->woocommerce_order_id) . '&action=edit')); ?>" target="_blank">
                                    #<?php echo intval($booking->woocommerce_order_id); ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=mark-bookings&delete=' . intval($booking->id)), 'mb_delete_booking_' . intval($booking->id))); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e('Delete this booking?', 'mark-booking'); ?>')"><?php esc_html_e('Delete', 'mark-booking'); ?></a>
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
