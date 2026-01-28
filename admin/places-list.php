<?php
/**
 * Places List & Management
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}

global $wpdb;

$places = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_places ORDER BY created_at DESC");
?>

<div class="wrap">
    <h1><?php esc_html_e('Places', 'mark-booking'); ?>
        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-place-add')); ?>" class="page-title-action"><?php esc_html_e('Add New', 'mark-booking'); ?></a>
    </h1>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="notice notice-success"><p><?php esc_html_e('Place deleted successfully.', 'mark-booking'); ?></p></div>
    <?php endif; ?>

    <?php if (isset($_GET['saved'])): ?>
        <div class="notice notice-success"><p><?php esc_html_e('Place saved successfully.', 'mark-booking'); ?></p></div>
    <?php endif; ?>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php esc_html_e('Title', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Neighborhood', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Price/Night', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Bedrooms', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Guests', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Featured', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Availability', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Actions', 'mark-booking'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($places as $place): ?>
                <tr>
                    <td><strong><?php echo esc_html($place->title); ?></strong></td>
                    <td><?php echo esc_html($place->neighborhood); ?></td>
                    <td><?php echo esc_html(wc_price($place->price_per_night)); ?></td>
                    <td><?php echo intval($place->bedrooms); ?></td>
                    <td><?php echo intval($place->guests); ?></td>
                    <td><?php echo $place->featured ? '✓ ' . esc_html__('Featured', 'mark-booking') : '-'; ?></td>
                    <td><?php echo esc_html($place->availability_start . ' to ' . $place->availability_end); ?></td>
                    <td>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-place-add&edit=' . intval($place->id))); ?>"><?php esc_html_e('Edit', 'mark-booking'); ?></a> |
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=mark-booking-places&action=delete&place_id=' . intval($place->id)), 'mark-booking-delete-place')); ?>" onclick="return confirm('<?php esc_attr_e('Delete this place?', 'mark-booking'); ?>')" class="delete"><?php esc_html_e('Delete', 'mark-booking'); ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
