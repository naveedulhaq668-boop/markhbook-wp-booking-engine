=== Mark Booking ===
Contributors: Naveed-ul-Haq
Donate link: https://github.com/markbooking/plugin
Tags: booking, reservation, rental, property, accommodation, woocommerce
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 7.2
Requires Plugins: woocommerce
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A complete booking engine for accommodations with WooCommerce integration. Manage properties, availability, and reservations.

== Description ==

Mark Booking is a professional, production-ready booking plugin for WordPress. Perfect for vacation rentals, apartments, event spaces, and any accommodation business.

**Features:**

- Complete Booking Management System
- Calendar-Based Availability Management
- WooCommerce Payment Integration
- Automatic Guest Account Creation
- Email Confirmation Notifications
- Amenities Management System
- Property Gallery Support
- Responsive Mobile Design
- Admin Dashboard with Statistics
- Secure Guest Portal

**Perfect For:**

- Vacation Rental Platforms
- Bed & Breakfast Management
- Short-term Rental Hosting
- Event Space Booking
- Co-working Space Reservations
- Any Accommodation Service

**Security:**

Built with WordPress security best practices:
- CSRF Protection (Nonces)
- SQL Injection Prevention (Prepared Statements)
- XSS Protection (Proper Escaping)
- Input Sanitization & Validation
- Password Hashing
- Role-Based Access Control

== Installation ==

1. Upload the `mark-booking` folder to `/wp-content/plugins/`
2. Activate the plugin from WordPress Admin
3. Navigate to Mark Booking menu
4. Configure your properties and amenities
5. Create frontend pages using shortcodes

== Getting Started ==

1. Create amenities (Admin > Mark Booking > Amenities)
2. Add your first property (Admin > Mark Booking > Places)
3. Create WordPress pages with shortcodes:
   - [place_search_form] - Search interface
   - [featured_places] - Featured properties
   - [place_listings] - Browse all properties
   - [place_detail] - Single property detail
   - [user_bookings] - Guest bookings dashboard
4. Configure WooCommerce for checkout

== Screenshots ==

1. Admin Dashboard with statistics
2. Places management interface
3. Add/edit property form
4. Amenities management
5. Bookings list overview
6. Guest users management
7. Frontend search form
8. Property listings page
9. Single property detail with booking widget
10. Guest portal showing bookings

== Frequently Asked Questions ==

= Do I need WooCommerce? =
Yes, WooCommerce is required for payment processing and checkout functionality.

= Can I customize the booking process? =
Yes, the plugin is fully customizable with hooks and filters. You can modify email templates, colors, and add custom fields.

= Is it secure? =
Yes. The plugin uses WordPress security best practices including CSRF protection, SQL injection prevention, and XSS protection.

= Does it support multiple languages? =
Yes, the plugin is fully translatable with .po/.pot files included.

= Can guests view their bookings? =
Yes, guests receive a secure token via email that allows them to access their booking portal.

= How does pricing work? =
Prices are set per property, per night. The total is automatically calculated based on check-in and check-out dates.

= Can I set availability periods? =
Yes, each property has start and end availability dates that can be managed from the admin.

= What payment methods are supported? =
Any payment method supported by WooCommerce (Stripe, PayPal, etc.) is supported by Mark Booking.

== Changelog ==

= 1.0.0 =
* Initial release
* Complete booking engine with property management
* WooCommerce checkout integration
* Guest user management system
* Email notifications and confirmations
* Responsive frontend design
* Comprehensive admin dashboard
* Security hardened with nonces, sanitization, and prepared statements

== Upgrade Notice ==

This is the initial release. No upgrades available yet.

== Support ==

For support, issues, or feature requests:
https://github.com/markbooking/plugin

== License ==

This plugin is licensed under the GPL v2 or later.

== Credits ==

Mark Booking is developed and maintained by the Mark Booking team.
