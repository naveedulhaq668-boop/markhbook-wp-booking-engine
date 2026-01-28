<?php
/**
 * Place Add/Edit Form
 */
global $wpdb;

$place_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$place = $place_id ? $wpdb->get_row("SELECT * FROM {$wpdb->prefix}mb_places WHERE id = {$place_id}") : null;

$amenities = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_amenities");
$selected_amenities = $place ? wp_list_pluck($wpdb->get_results("SELECT amenity_id FROM {$wpdb->prefix}mb_place_amenities WHERE place_id = {$place_id}"), 'amenity_id') : array();
$gallery_images = $place ? $wpdb->get_results("SELECT image_id FROM {$wpdb->prefix}mb_place_images WHERE place_id = {$place_id} ORDER BY display_order") : array();
?>

<div class="wrap">
    <h1><?php echo $place_id ? 'Edit Place' : 'Add New Place'; ?></h1>

    <form method="post" enctype="multipart/form-data" class="mb-place-form">
        <?php wp_nonce_field('mark-booking-place', 'mark_booking_place_nonce'); ?>
        
        <?php if ($place_id): ?>
            <input type="hidden" name="place_id" value="<?php echo $place_id; ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th><label for="title">Title</label></th>
                <td>
                    <input type="text" id="title" name="title" value="<?php echo $place ? esc_attr($place->title) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label for="neighborhood">Neighborhood / Destination</label></th>
                <td>
                    <input type="text" id="neighborhood" name="neighborhood" value="<?php echo $place ? esc_attr($place->neighborhood) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label for="price_per_night">Price per Night ($)</label></th>
                <td>
                    <input type="number" id="price_per_night" name="price_per_night" step="0.01" value="<?php echo $place ? esc_attr($place->price_per_night) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label>Room Details</label></th>
                <td>
                    <label>Bedrooms: <input type="number" name="bedrooms" value="<?php echo $place ? intval($place->bedrooms) : ''; ?>" required style="width: 100px;"></label> &nbsp;&nbsp;
                    <label>Guests: <input type="number" name="guests" value="<?php echo $place ? intval($place->guests) : ''; ?>" required style="width: 100px;"></label> &nbsp;&nbsp;
                    <label>Bathrooms: <input type="number" name="bathrooms" value="<?php echo $place ? intval($place->bathrooms) : ''; ?>" required style="width: 100px;"></label>
                </td>
            </tr>

            <tr>
                <th><label for="featured_image_id">Featured Image</label></th>
                <td>
                    <input type="hidden" id="featured_image_id" name="featured_image_id" value="<?php echo $place ? $place->featured_image_id : ''; ?>">
                    <button type="button" class="button" id="featured-image-btn">Select Image</button>
                    <div id="featured-image-preview">
                        <?php if ($place && $place->featured_image_id): ?>
                            <?php echo wp_get_attachment_image($place->featured_image_id, array(200, 200)); ?>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>

            <tr>
                <th><label for="gallery_images">Gallery Images</label></th>
                <td>
                    <button type="button" class="button" id="gallery-images-btn">Select Images</button>
                    <div id="gallery-images-list">
                        <?php foreach ($gallery_images as $img): ?>
                            <div class="gallery-item">
                                <?php echo wp_get_attachment_image($img->image_id, array(100, 100)); ?>
                                <input type="hidden" name="gallery_images[]" value="<?php echo $img->image_id; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </td>
            </tr>

            <tr>
                <th><label for="description">Description</label></th>
                <td>
                    <?php
                    wp_editor(
                        $place ? $place->description : '',
                        'description',
                        array(
                            'textarea_rows' => 5,
                            'media_buttons' => true,
                        )
                    );
                    ?>
                </td>
            </tr>

            <tr>
                <th><label>Amenities</label></th>
                <td>
                    <div class="amenities-list">
                        <?php foreach ($amenities as $amenity): ?>
                            <label>
                                <input type="checkbox" name="amenities[]" value="<?php echo $amenity->id; ?>" <?php echo in_array($amenity->id, $selected_amenities) ? 'checked' : ''; ?>>
                                <?php if ($amenity->icon): ?>
                                    <i class="<?php echo esc_attr($amenity->icon); ?>"></i>
                                <?php endif; ?>
                                <?php echo esc_html($amenity->name); ?>
                            </label><br>
                        <?php endforeach; ?>
                    </div>
                </td>
            </tr>

            <tr>
                <th><label>Availability Period</label></th>
                <td>
                    <label>Start Date: <input type="date" name="availability_start" value="<?php echo $place ? esc_attr($place->availability_start) : date('Y-m-d'); ?>" required></label> &nbsp;&nbsp;
                    <label>End Date: <input type="date" name="availability_end" value="<?php echo $place ? esc_attr($place->availability_end) : date('Y-m-d', strtotime('+30 days')); ?>" required></label>
                    <p class="description">Select the period when this place is available for booking.</p>
                </td>
            </tr>

            <tr>
                <th><label><input type="checkbox" name="featured" <?php echo $place && $place->featured ? 'checked' : ''; ?>> Featured Place</label></th>
                <td>
                    <p class="description">Check to display this place in featured section.</p>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    // Featured image
    $('#featured-image-btn').click(function() {
        var frame = wp.media({
            title: 'Select Featured Image',
            button: { text: 'Select' },
            multiple: false
        });

        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#featured_image_id').val(attachment.id);
            $('#featured-image-preview').html(attachment.url ? '<img src="' + attachment.url + '" style="max-width: 200px;">' : '');
        });

        frame.open();
    });

    // Gallery images
    $('#gallery-images-btn').click(function() {
        var frame = wp.media({
            title: 'Select Gallery Images',
            button: { text: 'Select' },
            multiple: true
        });

        frame.on('select', function() {
            var attachments = frame.state().get('selection');
            $('#gallery-images-list').html('');
            
            attachments.each(function(model) {
                var attachment = model.toJSON();
                var html = '<div class="gallery-item">';
                html += '<img src="' + attachment.url + '" style="max-width: 100px;">';
                html += '<input type="hidden" name="gallery_images[]" value="' + attachment.id + '">';
                html += '</div>';
                $('#gallery-images-list').append(html);
            });
        });

        frame.open();
    });
});
</script>

<style>
.gallery-item {
    display: inline-block;
    margin: 10px;
}

.gallery-item img {
    max-width: 100px;
    height: auto;
    border: 1px solid #ccc;
    padding: 5px;
}

.amenities-list label {
    display: block;
    margin: 8px 0;
}
</style>
