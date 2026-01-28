<?php
/**
 * Guest Users List
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}

global $wpdb;

// Handle bulk delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['guest_ids'])) {
    check_admin_referer('mb_delete_guests');
    
    $guest_ids = array_map('intval', $_POST['guest_ids']);
    $placeholders = implode(',', array_fill(0, count($guest_ids), '%d'));
    
    $delete_query = $wpdb->prepare(
        "DELETE FROM {$wpdb->prefix}mb_guest_users WHERE id IN ($placeholders)",
        ...$guest_ids
    );
    $wpdb->query($delete_query);
    
    echo '<div class="notice notice-success"><p>' . count($guest_ids) . esc_html__(' guest user(s) deleted successfully.', 'mark-booking') . '</p></div>';
}

// Handle single delete
if (isset($_GET['delete']) && isset($_GET['_wpnonce'])) {
    check_admin_referer('mb_delete_guest_' . $_GET['delete']);
    
    $guest_id = intval($_GET['delete']);
    $wpdb->delete($wpdb->prefix . 'mb_guest_users', array('id' => $guest_id));
    
    echo '<div class="notice notice-success"><p>' . esc_html__('Guest user deleted successfully.', 'mark-booking') . '</p></div>';
}

$guests = $wpdb->get_results("
    SELECT g.*, o.post_title as order_title 
    FROM {$wpdb->prefix}mb_guest_users g 
    LEFT JOIN {$wpdb->posts} o ON g.order_id = o.ID 
    ORDER BY g.created_at DESC
");
?>

<div class="wrap">
    <h1><?php esc_html_e('Guest Users', 'mark-booking'); ?></h1>

    <form method="post" id="guests-form">
        <?php wp_nonce_field('mb_delete_guests'); ?>
        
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
                    <th><?php esc_html_e('Email', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Order ID', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Created', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Last Updated', 'mark-booking'); ?></th>
                    <th><?php esc_html_e('Action', 'mark-booking'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($guests as $guest): ?>
                    <tr>
                        <td class="check-column">
                            <input type="checkbox" name="guest_ids[]" value="<?php echo intval($guest->id); ?>">
                        </td>
                        <td><?php echo esc_html($guest->email); ?></td>
                        <td>
                            <?php if ($guest->order_id): ?>
                                <a href="<?php echo esc_url(admin_url('post.php?post=' . intval($guest->order_id) . '&action=edit')); ?>" target="_blank">
                                    #<?php echo intval($guest->order_id); ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo esc_html($guest->created_at); ?></td>
                        <td><?php echo esc_html($guest->updated_at); ?></td>
                        <td>
                            <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=mark-guests&delete=' . intval($guest->id)), 'mb_delete_guest_' . intval($guest->id))); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e('Delete this guest user?', 'mark-booking'); ?>')"><?php esc_html_e('Delete', 'mark-booking'); ?></a>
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
        $('input[name="guest_ids[]"]').prop('checked', this.checked);
    });
});
</script>
