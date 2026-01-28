<?php
/**
 * Guest Users List
 */
global $wpdb;

// Handle bulk delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['guest_ids'])) {
    check_admin_referer('mb_delete_guests');
    
    $guest_ids = array_map('intval', $_POST['guest_ids']);
    $ids_placeholders = implode(',', $guest_ids);
    
    $wpdb->query("DELETE FROM {$wpdb->prefix}mb_guest_users WHERE id IN ($ids_placeholders)");
    
    echo '<div class="notice notice-success"><p>' . count($guest_ids) . ' guest user(s) deleted successfully.</p></div>';
}

// Handle single delete
if (isset($_GET['delete']) && isset($_GET['_wpnonce'])) {
    check_admin_referer('mb_delete_guest_' . $_GET['delete']);
    
    $guest_id = intval($_GET['delete']);
    $wpdb->delete($wpdb->prefix . 'mb_guest_users', array('id' => $guest_id));
    
    echo '<div class="notice notice-success"><p>Guest user deleted successfully.</p></div>';
}

$guests = $wpdb->get_results("
    SELECT g.*, o.post_title as order_title 
    FROM {$wpdb->prefix}mb_guest_users g 
    LEFT JOIN {$wpdb->posts} o ON g.order_id = o.ID 
    ORDER BY g.created_at DESC
");
?>

<div class="wrap">
    <h1>Guest Users</h1>

    <form method="post" id="guests-form">
        <?php wp_nonce_field('mb_delete_guests'); ?>
        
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
                    <th>Email</th>
                    <th>Order ID</th>
                    <th>Created</th>
                    <th>Last Updated</th>
                    <th>Action</th>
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
                                <a href="<?php echo admin_url('post.php?post=' . $guest->order_id . '&action=edit'); ?>" target="_blank">
                                    #<?php echo intval($guest->order_id); ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo esc_html($guest->created_at); ?></td>
                        <td><?php echo esc_html($guest->updated_at); ?></td>
                        <td>
                            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=mark-guests&delete=' . $guest->id), 'mb_delete_guest_' . $guest->id); ?>" class="button button-small button-link-delete" onclick="return confirm('Delete this guest user?')">Delete</a>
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
