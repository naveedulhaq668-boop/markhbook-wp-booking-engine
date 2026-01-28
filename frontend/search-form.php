<?php
/**
 * Search Form Shortcode
 */
?>

<div class="mb-search-form">
    <div class="search-form-hero">
        <h2>Find Your Perfect Place</h2>
        
        <form id="place-search-form" class="search-form">
            <div class="search-row">
                <div class="search-field">
                    <label>Destination</label>
                    <input type="text" name="neighborhood" placeholder="Enter neighborhood...">
                </div>

                <div class="search-field">
                    <label>Check-in</label>
                    <input type="date" name="check_in">
                </div>

                <div class="search-field">
                    <label>Check-out</label>
                    <input type="date" name="check_out">
                </div>

                <div class="search-field">
                    <label>Guests</label>
                    <input type="number" name="guests" min="1" value="1">
                </div>

                <div class="search-field">
                    <label>Bedrooms</label>
                    <input type="number" name="bedrooms" min="1" value="1">
                </div>

                <div class="search-field">
                    <button type="submit" class="btn-search">Search</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#place-search-form').on('submit', function(e) {
        e.preventDefault();

        var data = {
            action: 'filter_places',
            nonce: markBookingData.nonce,
            neighborhood: $('input[name="neighborhood"]').val(),
            bedrooms: $('input[name="bedrooms"]').val(),
            guests: $('input[name="guests"]').val(),
            check_in: $('input[name="check_in"]').val(),
            check_out: $('input[name="check_out"]').val(),
        };

        // Build URL with search parameters and redirect
        var neighborhood = $('input[name="neighborhood"]').val();
        var bedrooms = $('input[name="bedrooms"]').val();
        var guests = $('input[name="guests"]').val();
        var check_in = $('input[name="check_in"]').val();
        var check_out = $('input[name="check_out"]').val();

        var params = '?';
        if (neighborhood) params += 'neighborhood=' + encodeURIComponent(neighborhood) + '&';
        if (bedrooms) params += 'bedrooms=' + encodeURIComponent(bedrooms) + '&';
        if (guests) params += 'guests=' + encodeURIComponent(guests) + '&';
        if (check_in) params += 'check_in=' + encodeURIComponent(check_in) + '&';
        if (check_out) params += 'check_out=' + encodeURIComponent(check_out);

        var listingsUrl = markBookingData.listingsPageUrl;
        window.location.href = listingsUrl + params;
    });

    // Set minimum date to today
    var today = new Date().toISOString().split('T')[0];
    $('input[name="check_in"], input[name="check_out"]').attr('min', today);
});
</script>
