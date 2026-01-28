<?php
/**
 * Email Notifications
 */

class Mark_Booking_Email {

    public static function init() {
        // Hook will be called from WooCommerce integration
    }

    public static function send_booking_confirmation($order_id, $guest_email, $password) {
        $order = wc_get_order($order_id);
        $place_title = get_post_meta($order_id, '_mb_place_title', true);
        $check_in = get_post_meta($order_id, '_mb_check_in', true);
        $check_out = get_post_meta($order_id, '_mb_check_out', true);
        $total = $order->get_total();

        $subject = 'Booking Confirmation - ' . $place_title;
        $message = self::get_confirmation_email_html($guest_email, $password, $place_title, $check_in, $check_out, $total, $order_id);

        $headers = array('Content-Type: text/html; charset=UTF-8');

        wp_mail($guest_email, $subject, $message, $headers);
    }

    private static function get_confirmation_email_html($email, $password, $place, $check_in, $check_out, $total, $order_id) {
        $login_url = home_url('/user-bookings/');
        
        $html = "
        <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #007bff; color: white; padding: 20px; border-radius: 5px; }
                    .content { padding: 20px; background: #f9f9f9; margin: 20px 0; border-radius: 5px; }
                    .details { margin: 15px 0; }
                    .detail-row { margin: 10px 0; }
                    .label { font-weight: bold; color: #007bff; }
                    .button { display: inline-block; background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 15px; }
                    .footer { text-align: center; padding: 20px; color: #999; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Booking Confirmation!</h1>
                        <p>Thank you for your booking at " . esc_html($place) . "</p>
                    </div>
                    
                    <div class='content'>
                        <h2>Your Booking Details</h2>
                        
                        <div class='details'>
                            <div class='detail-row'>
                                <span class='label'>Place:</span> " . esc_html($place) . "
                            </div>
                            <div class='detail-row'>
                                <span class='label'>Check-in:</span> " . esc_html($check_in) . "
                            </div>
                            <div class='detail-row'>
                                <span class='label'>Check-out:</span> " . esc_html($check_out) . "
                            </div>
                            <div class='detail-row'>
                                <span class='label'>Total Price:</span> $" . esc_html($total) . "
                            </div>
                            <div class='detail-row'>
                                <span class='label'>Order ID:</span> #" . esc_html($order_id) . "
                            </div>
                        </div>

                        <h2>Your Login Credentials</h2>
                        
                        <div class='details'>
                            <div class='detail-row'>
                                <span class='label'>Email:</span> " . esc_html($email) . "
                            </div>
                            <div class='detail-row'>
                                <span class='label'>Password:</span> " . esc_html($password) . "
                            </div>
                        </div>

                        <p>Use these credentials to log in and view your booking details:</p>
                        <a href='" . esc_url($login_url) . "' class='button'>View Your Booking</a>
                    </div>

                    <div class='footer'>
                        <p>If you have any questions, please contact us.</p>
                        <p>&copy; " . esc_html(get_bloginfo('name')) . " " . date('Y') . "</p>
                    </div>
                </div>
            </body>
        </html>
        ";

        return $html;
    }
}
