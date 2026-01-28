<?php
/**
 * Single Place Detail Page
 */
global $wpdb;

$place_id = intval($place->id);

$gallery = $wpdb->get_results($wpdb->prepare(
    "SELECT image_id FROM {$wpdb->prefix}mb_place_images 
     WHERE place_id = %d 
     ORDER BY display_order LIMIT 5",
    $place_id
));

$amenities = $wpdb->get_results($wpdb->prepare(
    "SELECT a.* FROM {$wpdb->prefix}mb_amenities a
     JOIN {$wpdb->prefix}mb_place_amenities pa ON a.id = pa.amenity_id
     WHERE pa.place_id = %d",
    $place_id
));

$rating = $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}mb_place_ratings WHERE place_id = %d",
    $place_id
));

// Get booked dates for this place
$booked_dates = $wpdb->get_results($wpdb->prepare(
    "SELECT check_in, check_out FROM {$wpdb->prefix}mb_bookings 
     WHERE place_id = %d AND status = 'confirmed'",
    $place_id
));

$booked_dates_json = json_encode($booked_dates);
?>

<div class="mb-place-detail">
    <div class="place-detail-container">
        <!-- Left Column: Images & Info -->
        <div class="detail-left">
            <div class="gallery-section">
                <div class="main-gallery">
                    <?php if ($place->featured_image_id): ?>
                        <div class="main-image">
                            <?php echo wp_get_attachment_image($place->featured_image_id, 'large', false, array('class' => 'detail-main-img')); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($gallery)): ?>
                    <div class="gallery-thumbnails">
                        <?php foreach ($gallery as $idx => $img): ?>
                            <div class="thumbnail">
                                <?php echo wp_get_attachment_image($img->image_id, array(80, 80), false, array('class' => 'thumb-img')); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Title & Basic Info -->
            <div class="detail-info">
                <h1><?php echo esc_html($place->title); ?></h1>
                <p class="neighborhood-tag">📍 <?php echo esc_html($place->neighborhood); ?></p>

                <div class="place-meta">
                    <span class="meta-item">🛏️ <?php echo intval($place->bedrooms); ?> Bedrooms</span>
                    <span class="meta-item">👥 <?php echo intval($place->guests); ?> Guests</span>
                    <span class="meta-item">🚿 <?php echo intval($place->bathrooms); ?> Bathrooms</span>
                </div>

                <?php if ($rating): ?>
                    <div class="place-rating">
                        <div class="stars">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <span class="star <?php echo $i < intval($rating->rating) ? 'filled' : 'empty'; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-value"><?php echo esc_html($rating->rating); ?>/5</span>
                        <span class="review-count">(<?php echo intval($rating->display_count); ?> reviews)</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="detail-description">
                <h2>About This Place</h2>
                <div class="description-text">
                    <?php echo wp_kses_post($place->description); ?>
                </div>
            </div>

            <!-- Amenities -->
            <?php if (!empty($amenities)): ?>
                <div class="detail-amenities">
                    <h2>Amenities</h2>
                    <div class="amenities-grid">
                        <?php foreach ($amenities as $amenity): ?>
                            <div class="amenity-item">
                                <?php if ($amenity->icon): ?>
                                    <i class="<?php echo esc_attr($amenity->icon); ?>"></i>
                                <?php endif; ?>
                                <span><?php echo esc_html($amenity->name); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Availability Calendar -->
            <div class="detail-calendar">
                <h2>Availability Calendar</h2>
                <div class="calendar-info">
                    <div style="margin-bottom: 15px;">
                        <span style="color: #28a745; font-weight: bold;">✓ Available</span> | 
                        <span style="color: #dc3545; font-weight: bold;">✗ Booked</span>
                    </div>
                    <div id="availability-calendar"></div>
                </div>
            </div>
        </div>

        <!-- Right Column: Booking Widget (Sticky) -->
        <div class="detail-right">
            <div class="booking-widget sticky">
                <div class="widget-header">
                    <span class="price-display">$<?php echo esc_html($place->price_per_night); ?></span>
                    <span class="price-unit">per night</span>
                </div>

                <form id="booking-form" class="booking-form">
                    <?php wp_nonce_field('mark_booking_create_booking', 'mb_nonce'); ?>
                    <input type="hidden" name="action" value="create_booking">
                    <input type="hidden" name="place_id" value="<?php echo intval($place->id); ?>">

                    <div class="form-group">
                        <label>Check-in</label>
                        <input type="date" name="check_in" required>
                    </div>

                    <div class="form-group">
                        <label>Check-out</label>
                        <input type="date" name="check_out" required>
                    </div>

                    <div class="form-group">
                        <label>Guests</label>
                        <input type="number" name="guests" min="1" max="<?php echo intval($place->guests); ?>" value="1" required>
                    </div>

                    <div class="form-group">
                        <label>Bedrooms</label>
                        <input type="number" name="bedrooms" min="1" max="<?php echo intval($place->bedrooms); ?>" value="1" required>
                    </div>

                    <div class="price-calculation">
                        <div class="calc-row">
                            <span>Nights:</span>
                            <span id="nights-count">0</span>
                        </div>
                        <div class="calc-row">
                            <span>Price per night:</span>
                            <span>$<?php echo esc_html($place->price_per_night); ?></span>
                        </div>
                        <div class="calc-row total">
                            <span>Total:</span>
                            <span id="total-price">$0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-book-now">Book Now</button>
                </form>

                <div id="booking-message" class="booking-message" style="display: none;"></div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    var pricePerNight = <?php echo floatval($place->price_per_night); ?>;
    var placeId = <?php echo intval($place->id); ?>;

    // Update price calculation
    function updatePrice() {
        var checkIn = $('input[name="check_in"]').val();
        var checkOut = $('input[name="check_out"]').val();
        var bedrooms = parseInt($('input[name="bedrooms"]').val()) || 0;

        if (checkIn && checkOut) {
            var checkInDate = new Date(checkIn);
            var checkOutDate = new Date(checkOut);
            var nights = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));

            if (nights > 0) {
                $('#nights-count').text(nights);
                var total = nights * pricePerNight;
                $('#total-price').text('$' + total.toFixed(2));
            }
        }
    }

    $('input[name="check_in"], input[name="check_out"], input[name="bedrooms"]').on('change', updatePrice);

    // Handle booking submission
    $('#booking-form').on('submit', function(e) {
        e.preventDefault();

        var $message = $('#booking-message');
        var data = {
            action: 'create_booking',
            mb_nonce: $('input[name="mb_nonce"]').val(),
            place_id: $('input[name="place_id"]').val(),
            check_in: $('input[name="check_in"]').val(),
            check_out: $('input[name="check_out"]').val(),
            guests: $('input[name="guests"]').val(),
            bedrooms: $('input[name="bedrooms"]').val(),
        };

        $.post(markBookingData.ajaxurl, data, function(response) {
            if (response.success) {
                $message.removeClass('error').addClass('success').text('Redirecting to checkout...').show();
                setTimeout(function() {
                    window.location.href = response.data.redirect;
                }, 1500);
            } else {
                $message.removeClass('success').addClass('error').text('Error: ' + response.data).show();
            }
        });
    });

    // Set minimum date to today
    var today = new Date().toISOString().split('T')[0];
    $('input[name="check_in"], input[name="check_out"]').attr('min', today);

    // Render availability calendar
    renderCalendar();

    function renderCalendar() {
        var bookedDates = <?php echo $booked_dates_json; ?>;
        var bookedDateStrings = [];
        
        // Convert booked date ranges to array of strings
        bookedDates.forEach(function(booking) {
            var current = new Date(booking.check_in);
            var end = new Date(booking.check_out);
            while (current < end) {
                bookedDateStrings.push(current.toISOString().split('T')[0]);
                current.setDate(current.getDate() + 1);
            }
        });

        // Get availability period
        var availStart = new Date('<?php echo $place->availability_start; ?>');
        var availEnd = new Date('<?php echo $place->availability_end; ?>');

        var html = '<div class="simple-calendar">';
        var current = new Date(availStart);
        
        while (current <= availEnd) {
            var dateStr = current.toISOString().split('T')[0];
            var isBooked = bookedDateStrings.indexOf(dateStr) > -1;
            var dayClass = isBooked ? 'booked' : 'available';
            var dayStatus = isBooked ? '✗' : '✓';
            
            html += '<div class="calendar-day ' + dayClass + '" title="' + dateStr + '">';
            html += '<span class="day-status">' + dayStatus + '</span>';
            html += '<span class="day-num">' + current.getDate() + '</span>';
            html += '</div>';
            
            current.setDate(current.getDate() + 1);
        }
        
        html += '</div>';
        $('#availability-calendar').html(html);
    }
});
</script>

<style>
.mb-place-detail {
    padding: 20px;
}

.place-detail-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

.gallery-section {
    margin-bottom: 30px;
}

.main-image {
    margin-bottom: 15px;
}

.detail-main-img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 8px;
}

.gallery-thumbnails {
    display: flex;
    gap: 10px;
    overflow-x: auto;
}

.thumbnail {
    flex-shrink: 0;
}

.thumb-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
}

.detail-info {
    margin-bottom: 30px;
}

.detail-info h1 {
    margin: 0 0 10px 0;
    font-size: 32px;
}

.neighborhood-tag {
    color: #666;
    margin: 5px 0 15px 0;
}

.place-meta {
    display: flex;
    gap: 20px;
    margin: 15px 0;
    font-size: 16px;
}

.place-rating {
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.stars {
    display: flex;
}

.star {
    font-size: 20px;
    color: #ccc;
}

.star.filled {
    color: #ffc107;
}

.detail-description,
.detail-amenities,
.detail-calendar {
    margin-bottom: 40px;
}

.detail-description h2,
.detail-amenities h2,
.detail-calendar h2 {
    font-size: 24px;
    margin-bottom: 15px;
}

.description-text {
    line-height: 1.6;
    color: #555;
}

.amenities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 15px;
}

.amenity-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 5px;
}

.amenity-item i {
    font-size: 20px;
    color: #007bff;
}

.booking-widget {
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.booking-widget.sticky {
    position: sticky;
    top: 20px;
}

.widget-header {
    text-align: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.price-display {
    font-size: 32px;
    font-weight: bold;
    color: #007bff;
}

.price-unit {
    color: #999;
    margin-left: 5px;
}

.booking-form {
    margin: 20px 0;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.price-calculation {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 5px;
    margin: 20px 0;
}

.calc-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 14px;
}

.calc-row.total {
    font-weight: bold;
    font-size: 16px;
    padding-top: 8px;
    border-top: 1px solid #ddd;
}

.btn-book-now {
    width: 100%;
    padding: 15px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-book-now:hover {
    background: #0056b3;
}

.booking-message {
    padding: 12px;
    margin-top: 15px;
    border-radius: 5px;
    text-align: center;
}

.booking-message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.booking-message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

@media (max-width: 768px) {
    .place-detail-container {
        grid-template-columns: 1fr;
    }

    .booking-widget.sticky {
        position: static;
    }

    .place-meta {
        flex-direction: column;
        gap: 5px;
    }

    .detail-main-img {
        height: 250px;
    }
}
</style>
