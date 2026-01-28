<?php
/**
 * Place Add/Edit Form
 */

if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to access this page.', 'mark-booking'));
}

global $wpdb;

$place_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$place = $place_id ? $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}mb_places WHERE id = %d",
    $place_id
)) : null;

$amenities = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}mb_amenities");
$selected_amenities = $place ? wp_list_pluck($wpdb->get_results($wpdb->prepare(
    "SELECT amenity_id FROM {$wpdb->prefix}mb_place_amenities WHERE place_id = %d",
    $place_id
)), 'amenity_id') : array();
$gallery_images = $place ? $wpdb->get_results($wpdb->prepare(
    "SELECT image_id FROM {$wpdb->prefix}mb_place_images WHERE place_id = %d ORDER BY display_order",
    $place_id
)) : array();
?>

<div class="wrap">
    <h1><?php echo $place_id ? esc_html__('Edit Place', 'mark-booking') : esc_html__('Add New Place', 'mark-booking'); ?></h1>

    <form method="post" enctype="multipart/form-data" class="mb-place-form">
        <?php wp_nonce_field('mark-booking-place', 'mark_booking_place_nonce'); ?>
        
        <?php if ($place_id): ?>
            <input type="hidden" name="place_id" value="<?php echo intval($place_id); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th><label for="title"><?php esc_html_e('Title', 'mark-booking'); ?></label></th>
                <td>
                    <input type="text" id="title" name="title" value="<?php echo $place ? esc_attr($place->title) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label for="neighborhood"><?php esc_html_e('Neighborhood / Destination', 'mark-booking'); ?></label></th>
                <td>
                    <input type="text" id="neighborhood" name="neighborhood" value="<?php echo $place ? esc_attr($place->neighborhood) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label for="price_per_night"><?php esc_html_e('Price per Night', 'mark-booking'); ?></label></th>
                <td>
                    <input type="number" id="price_per_night" name="price_per_night" step="0.01" value="<?php echo $place ? esc_attr($place->price_per_night) : ''; ?>" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th><label><?php esc_html_e('Room Details', 'mark-booking'); ?></label></th>
                <td>
                    <label><?php esc_html_e('Bedrooms:', 'mark-booking'); ?> <input type="number" name="bedrooms" value="<?php echo $place ? intval($place->bedrooms) : ''; ?>" required style="width: 100px;"></label> &nbsp;&nbsp;
                    <label><?php esc_html_e('Guests:', 'mark-booking'); ?> <input type="number" name="guests" value="<?php echo $place ? intval($place->guests) : ''; ?>" required style="width: 100px;"></label> &nbsp;&nbsp;
                    <label><?php esc_html_e('Bathrooms:', 'mark-booking'); ?> <input type="number" name="bathrooms" value="<?php echo $place ? intval($place->bathrooms) : ''; ?>" required style="width: 100px;"></label>
                </td>
            </tr>

            <tr>
                <th><label for="featured_image_id"><?php esc_html_e('Featured Image', 'mark-booking'); ?></label></th>
                <td>
                    <input type="hidden" id="featured_image_id" name="featured_image_id" value="<?php echo $place ? intval($place->featured_image_id) : ''; ?>">
                    <button type="button" class="button" id="featured-image-btn"><?php esc_html_e('Select Image', 'mark-booking'); ?></button>
                    <div id="featured-image-preview">
                        <?php if ($place && $place->featured_image_id): ?>
                            <?php echo wp_get_attachment_image($place->featured_image_id, array(200, 200)); ?>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>

            <tr>
                <th><label for="gallery_images"><?php esc_html_e('Gallery Images', 'mark-booking'); ?></label></th>
                <td>
                    <button type="button" class="button" id="gallery-images-btn"><?php esc_html_e('Select Images', 'mark-booking'); ?></button>
                    <div id="gallery-images-list">
                        <?php foreach ($gallery_images as $img): ?>
                            <div class="gallery-item">
                                <?php echo wp_get_attachment_image($img->image_id, array(100, 100)); ?>
                                <input type="hidden" name="gallery_images[]" value="<?php echo intval($img->image_id); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </td>
            </tr>

            <tr>
                <th><label for="description"><?php esc_html_e('Description', 'mark-booking'); ?></label></th>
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
                <th><label><?php esc_html_e('Amenities', 'mark-booking'); ?></label></th>
                <td>
                    <div class="amenities-list">
                        <?php foreach ($amenities as $amenity): ?>
                            <label>
                                <input type="checkbox" name="amenities[]" value="<?php echo intval($amenity->id); ?>" <?php echo in_array($amenity->id, $selected_amenities) ? 'checked' : ''; ?>>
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
                <th><label><?php esc_html_e('Availability Period', 'mark-booking'); ?></label></th>
                <td>
                    <label><?php esc_html_e('Start Date:', 'mark-booking'); ?> <input type="date" name="availability_start" value="<?php echo $place ? esc_attr($place->availability_start) : esc_attr(date('Y-m-d')); ?>" required></label> &nbsp;&nbsp;
                    <label><?php esc_html_e('End Date:', 'mark-booking'); ?> <input type="date" name="availability_end" value="<?php echo $place ? esc_attr($place->availability_end) : esc_attr(date('Y-m-d', strtotime('+30 days'))); ?>" required></label>
                    <p class="description"><?php esc_html_e('Select the period when this place is available for booking.', 'mark-booking'); ?></p>
                </td>
            </tr>

            <tr>
                <th><label><input type="checkbox" name="featured" <?php echo $place && $place->featured ? 'checked' : ''; ?>> <?php esc_html_e('Featured Place', 'mark-booking'); ?></label></th>
                <td>
                    <p class="description"><?php esc_html_e('Check to display this place in featured section.', 'mark-booking'); ?></p>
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
