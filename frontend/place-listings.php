<?php
/**
 * Place Listings Page
 */
global $wpdb;

// Get filter values
$neighborhood = isset($_GET['neighborhood']) ? sanitize_text_field($_GET['neighborhood']) : '';
$bedrooms = isset($_GET['bedrooms']) ? intval($_GET['bedrooms']) : 0;
$guests = isset($_GET['guests']) ? intval($_GET['guests']) : 0;
$check_in = isset($_GET['check_in']) ? sanitize_text_field($_GET['check_in']) : '';
$check_out = isset($_GET['check_out']) ? sanitize_text_field($_GET['check_out']) : '';

// Build query
$query = "SELECT * FROM {$wpdb->prefix}mb_places WHERE 1=1";

if ($neighborhood) {
    $query .= $wpdb->prepare(" AND neighborhood LIKE %s", '%' . $wpdb->esc_like($neighborhood) . '%');
}

if ($bedrooms) {
    $query .= $wpdb->prepare(" AND bedrooms >= %d", $bedrooms);
}

if ($guests) {
    $query .= $wpdb->prepare(" AND guests >= %d", $guests);
}

// Check availability if dates provided
if ($check_in && $check_out) {
    $query .= " AND id NOT IN (
        SELECT place_id FROM {$wpdb->prefix}mb_bookings 
        WHERE status = 'confirmed' 
        AND check_in < '" . esc_sql($check_out) . "' 
        AND check_out > '" . esc_sql($check_in) . "'
    )";
}

$places = $wpdb->get_results($query);
?>

<div class="mb-listings">
    <div class="listings-header">
        <h1>Available Places</h1>
        
        <div class="listings-filters">
            <form method="get" class="filter-form">
                <div class="filter-field">
                    <input type="text" name="neighborhood" placeholder="Neighborhood" value="<?php echo esc_attr($neighborhood); ?>">
                </div>

                <div class="filter-field">
                    <input type="number" name="bedrooms" min="1" placeholder="Min Bedrooms" value="<?php echo esc_attr($bedrooms); ?>">
                </div>

                <div class="filter-field">
                    <input type="number" name="guests" min="1" placeholder="Min Guests" value="<?php echo esc_attr($guests); ?>">
                </div>

                <div class="filter-field">
                    <input type="date" name="check_in" value="<?php echo esc_attr($check_in); ?>">
                </div>

                <div class="filter-field">
                    <input type="date" name="check_out" value="<?php echo esc_attr($check_out); ?>">
                </div>

                <button type="submit" class="btn-filter">Filter</button>
            </form>
        </div>
    </div>

    <div class="listings-grid">
        <?php if (empty($places)): ?>
            <p class="no-results">No places found matching your criteria.</p>
        <?php else: ?>
            <?php foreach ($places as $place): ?>
                <div class="place-listing-card">
                    <div class="place-card-image">
                        <?php if ($place->featured_image_id): ?>
                            <?php echo wp_get_attachment_image($place->featured_image_id, 'medium', false, array('class' => 'card-image')); ?>
                        <?php else: ?>
                            <div class="placeholder-image">No Image</div>
                        <?php endif; ?>
                    </div>

                    <div class="place-card-info">
                        <h3><?php echo esc_html($place->title); ?></h3>
                        <p class="neighborhood"><?php echo esc_html($place->neighborhood); ?></p>
                        
                        <div class="card-features">
                            <span>🛏️ <?php echo intval($place->bedrooms); ?></span>
                            <span>👥 <?php echo intval($place->guests); ?></span>
                        </div>

                        <div class="card-footer">
                            <div class="card-price">
                                <span class="amount">$<?php echo esc_html($place->price_per_night); ?></span>
                                <span class="unit">/night</span>
                            </div>
                            <a href="<?php echo esc_url(add_query_arg('place_id', $place->id, $detail_page_url)); ?>" class="btn-details">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
