// Frontend JavaScript
jQuery(document).ready(function($) {
    // Initialize datepickers if needed
    $('.date-picker').datepicker({
        dateFormat: 'yy-mm-dd',
        minDate: 0
    });

    // Sticky header on scroll
    var header = $('.booking-widget.sticky');
    if (header.length) {
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 100) {
                header.addClass('visible');
            }
        });
    }
});
