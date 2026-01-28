<?php
/**
 * Admin Dashboard
 */
?>
<div class="wrap">
    <h1>Mark Booking Dashboard</h1>
    
    <div class="mb-dashboard-stats">
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_places); ?></div>
            <div class="stat-label">Total Places</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_bookings); ?></div>
            <div class="stat-label">Confirmed Bookings</div>
        </div>
        
        <div class="stat-box">
            <div class="stat-number"><?php echo intval($total_guests); ?></div>
            <div class="stat-label">Guest Users</div>
        </div>
    </div>

    <div class="mb-dashboard-actions">
        <a href="<?php echo admin_url('admin.php?page=mark-booking-place-add'); ?>" class="button button-primary">+ Add New Place</a>
        <a href="<?php echo admin_url('admin.php?page=mark-booking-places'); ?>" class="button">Manage Places</a>
        <a href="<?php echo admin_url('admin.php?page=mark-booking-bookings'); ?>" class="button">View Bookings</a>
        <a href="<?php echo admin_url('admin.php?page=mark-booking-amenities'); ?>" class="button">Manage Amenities</a>
    </div>
</div>
