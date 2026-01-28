<?php
/**
 * Places List & Management
 */
global $wpdb;

$places = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_places ORDER BY created_at DESC");
?>

<div class="wrap">
    <h1>Places
        <a href="<?php echo admin_url('admin.php?page=mark-booking-place-add'); ?>" class="page-title-action">Add New</a>
    </h1>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="notice notice-success"><p>Place deleted successfully.</p></div>
    <?php endif; ?>

    <?php if (isset($_GET['saved'])): ?>
        <div class="notice notice-success"><p>Place saved successfully.</p></div>
    <?php endif; ?>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Neighborhood</th>
                <th>Price/Night</th>
                <th>Bedrooms</th>
                <th>Guests</th>
                <th>Featured</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($places as $place): ?>
                <tr>
                    <td><strong><?php echo esc_html($place->title); ?></strong></td>
                    <td><?php echo esc_html($place->neighborhood); ?></td>
                    <td>$<?php echo esc_html($place->price_per_night); ?></td>
                    <td><?php echo intval($place->bedrooms); ?></td>
                    <td><?php echo intval($place->guests); ?></td>
                    <td><?php echo $place->featured ? '✓ Featured' : '-'; ?></td>
                    <td><?php echo esc_html($place->availability_start . ' to ' . $place->availability_end); ?></td>
                    <td>
                        <a href="<?php echo admin_url('admin.php?page=mark-booking-place-add&edit=' . $place->id); ?>">Edit</a> |
                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=mark-booking-places&action=delete&place_id=' . $place->id), 'mark-booking-delete-place'); ?>" onclick="return confirm('Delete this place?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
