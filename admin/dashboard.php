<?php
/**
 * Admin Dashboard
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}
?>
<div class="wrap">
    <h1><?php esc_html_e('Mark Booking Dashboard', 'mark-booking'); ?></h1>
    
    <div class="mb-dashboard-stats">
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_places); ?></div>
            <div class="stat-label"><?php esc_html_e('Total Places', 'mark-booking'); ?></div>
        </div>
        
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_bookings); ?></div>
            <div class="stat-label"><?php esc_html_e('Confirmed Bookings', 'mark-booking'); ?></div>
        </div>
        
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_guests); ?></div>
            <div class="stat-label"><?php esc_html_e('Guest Users', 'mark-booking'); ?></div>
        </div>
    </div>

    <div class="mb-dashboard-actions">
        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-place-add')); ?>" class="button button-primary">+ <?php esc_html_e('Add New Place', 'mark-booking'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-places')); ?>" class="button"><?php esc_html_e('Manage Places', 'mark-booking'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-bookings')); ?>" class="button"><?php esc_html_e('View Bookings', 'mark-booking'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=mark-booking-amenities')); ?>" class="button"><?php esc_html_e('Manage Amenities', 'mark-booking'); ?></a>
    </div>
</div>
