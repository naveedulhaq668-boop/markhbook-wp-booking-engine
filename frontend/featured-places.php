<?php
/**
 * Featured Places
 */
?>

<div class="mb-featured-section">
    <h2>Featured Places</h2>
    
    <div class="featured-places-grid">
        <?php foreach ($places as $place): ?>
            <div class="featured-place-card">
                <div class="place-image">
                    <?php if ($place->featured_image_id): ?>
                        <?php echo wp_get_attachment_image($place->featured_image_id, 'medium', false, array('class' => 'place-thumb')); ?>
                    <?php else: ?>
                        <div class="placeholder-image">No Image</div>
                    <?php endif; ?>
                </div>

                <div class="place-info">
                    <h3><?php echo esc_html($place->title); ?></h3>
                    <p class="neighborhood"><?php echo esc_html($place->neighborhood); ?></p>
                    
                    <div class="place-features">
                        <span>🛏️ <?php echo intval($place->bedrooms); ?> Bedrooms</span>
                        <span>👥 <?php echo intval($place->guests); ?> Guests</span>
                    </div>

                    <div class="place-price">
                        <span class="price">$<?php echo esc_html($place->price_per_night); ?></span>
                        <span class="period">/night</span>
                    </div>

                    <a href="<?php echo esc_url(add_query_arg('place_id', $place->id, $detail_page_url)); ?>" class="btn-view-details">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
