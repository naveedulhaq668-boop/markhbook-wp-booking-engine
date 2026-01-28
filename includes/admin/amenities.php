<?php
/**
 * Amenities Management
 */
global $wpdb;

$amenities = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_amenities");
?>

<div class="wrap">
    <h1>Amenities</h1>

    <?php if (isset($_GET['saved'])): ?>
        <div class="notice notice-success"><p>Amenity saved successfully.</p></div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="notice notice-success"><p>Amenity deleted successfully.</p></div>
    <?php endif; ?>

    <div class="mb-amenities-form">
        <h2><?php _e('Add/Edit Amenity', 'mark-booking'); ?></h2>
        <form method="post">
            <?php wp_nonce_field('mark-booking-amenity', 'mark_booking_amenity_nonce'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="amenity_name">Amenity Name</label></th>
                    <td>
                        <input type="text" id="amenity_name" name="amenity_name" class="regular-text" required>
                    </td>
                </tr>

                <tr>
                    <th><label for="amenity_icon">Icon (FontAwesome class)</label></th>
                    <td>
                        <input type="text" id="amenity_icon" name="amenity_icon" placeholder="fa fa-wifi" class="regular-text">
                        <p class="description">e.g., fa fa-wifi, fa fa-snowflake, fa fa-swimming-pool</p>
                    </td>
                </tr>
            </table>

            <?php submit_button('Add Amenity'); ?>
        </form>
    </div>

    <hr>

    <h2><?php _e('Existing Amenities', 'mark-booking'); ?></h2>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Icon</th>
                <th>Actions</th>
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
                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=mark-booking-amenities&action=delete_amenity&amenity_id=' . $amenity->id), 'mark-booking-delete-amenity'); ?>" onclick="return confirm('Delete this amenity?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
