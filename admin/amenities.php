<?php
/**
 * Amenities Management
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}

global $wpdb;

$amenities = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_amenities");
?>

<div class="wrap">
    <h1><?php esc_html_e('Amenities', 'mark-booking'); ?></h1>

    <?php if (isset($_GET['saved'])): ?>
        <div class="notice notice-success"><p><?php esc_html_e('Amenity saved successfully.', 'mark-booking'); ?></p></div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="notice notice-success"><p><?php esc_html_e('Amenity deleted successfully.', 'mark-booking'); ?></p></div>
    <?php endif; ?>

    <div class="mb-amenities-form">
        <h2><?php esc_html_e('Add/Edit Amenity', 'mark-booking'); ?></h2>
        <form method="post">
            <?php wp_nonce_field('mark-booking-amenity', 'mark_booking_amenity_nonce'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="amenity_name"><?php esc_html_e('Amenity Name', 'mark-booking'); ?></label></th>
                    <td>
                        <input type="text" id="amenity_name" name="amenity_name" class="regular-text" required>
                    </td>
                </tr>

                <tr>
                    <th><label for="amenity_icon"><?php esc_html_e('Icon (FontAwesome class)', 'mark-booking'); ?></label></th>
                    <td>
                        <input type="text" id="amenity_icon" name="amenity_icon" placeholder="fa fa-wifi" class="regular-text">
                        <p class="description"><?php esc_html_e('e.g., fa fa-wifi, fa fa-snowflake, fa fa-swimming-pool', 'mark-booking'); ?></p>
                    </td>
                </tr>
            </table>

            <?php submit_button(esc_attr__('Add Amenity', 'mark-booking')); ?>
        </form>
    </div>

    <hr>

    <h2><?php esc_html_e('Existing Amenities', 'mark-booking'); ?></h2>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th><?php esc_html_e('Name', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Icon', 'mark-booking'); ?></th>
                <th><?php esc_html_e('Actions', 'mark-booking'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($amenities as $amenity): ?>
                <tr>
                    <td><?php echo esc_html($amenity->name); ?></td>
                    <td>
                        <?php if ($amenity->icon): ?>
                            <i class="<?php echo esc_attr($amenity->icon); ?>"></i> <?php echo esc_html($amenity->icon); ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=mark-booking-amenities&action=delete_amenity&amenity_id=' . intval($amenity->id)), 'mark-booking-delete-amenity')); ?>" onclick="return confirm('<?php esc_attr_e('Delete this amenity?', 'mark-booking'); ?>')" class="delete"><?php esc_html_e('Delete', 'mark-booking'); ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
