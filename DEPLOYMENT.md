# Mark Booking - Deployment & Setup Guide

## Pre-Deployment Checklist

Before uploading to WordPress.org, verify:

✅ **Security**
- [x] All database queries use prepared statements
- [x] All output is properly escaped
- [x] All forms have nonce verification
- [x] All admin pages check user capabilities
- [x] No unescaped output in templates

✅ **Functionality**
- [x] Bookings can be created and viewed
- [x] WooCommerce integration works
- [x] Emails send correctly
- [x] Guest portal works with token access
- [x] Admin pages display correctly
- [x] All shortcodes work

✅ **Documentation**
- [x] readme.txt is WordPress.org compliant
- [x] README.md covers setup steps
- [x] Code is well-commented
- [x] CHANGELOG is maintained

✅ **Requirements**
- [x] Plugin header is complete
- [x] Minimum WordPress version specified (5.0)
- [x] Minimum PHP version specified (7.2)
- [x] WooCommerce is required

## Installation Instructions

### For End Users

1. **Download from WordPress.org**
   - Visit: https://wordpress.org/plugins/mark-booking/
   - Click "Download"

2. **Upload to WordPress**
   - Admin Dashboard > Plugins > Add New > Upload Plugin
   - Select the downloaded ZIP file
   - Click "Install Now"

3. **Activate Plugin**
   - Click "Activate Plugin"
   - WooCommerce must be installed and activated first

4. **Initial Setup**
   - Go to Mark Booking menu
   - Create amenities
   - Add properties
   - Create WordPress pages with shortcodes

### For Developers

1. **Clone Repository**
   ```bash
   git clone https://github.com/markbooking/plugin.git
   cd plugin
   ```

2. **Local WordPress Setup**
   - Install WordPress locally
   - Install and activate WooCommerce
   - Place plugin in `/wp-content/plugins/mark-booking/`

3. **Activate Plugin**
   - Admin Dashboard > Plugins > Mark Booking > Activate

## Configuration Steps

### 1. Create Amenities

1. Admin Dashboard > Mark Booking > Amenities
2. Add amenities (WiFi, AC, Pool, Parking, etc.)
3. Add FontAwesome icon classes for each

Example amenities:
- WiFi: `fa fa-wifi`
- Air Conditioning: `fa fa-snowflake`
- Pool: `fa fa-swimming-pool`
- Parking: `fa fa-parking`
- Kitchen: `fa fa-utensils`

### 2. Add Properties

1. Admin Dashboard > Mark Booking > Places
2. Click "Add New Place"
3. Fill in details:
   - Title
   - Neighborhood
   - Price per night
   - Room details (bedrooms, guests, bathrooms)
   - Featured image and gallery
   - Description
   - Select amenities
   - Set availability dates
   - Check "Featured" if needed

### 3. Create Frontend Pages

Create these WordPress pages and add shortcodes:

**Page: Browse Places**
- Slug: `browse-places`
- Content: `[place_listings]`

**Page: Single Place**
- Slug: `single-place`
- Content: `[place_detail]` (automatically detects place_id from URL)

**Page: My Bookings**
- Slug: `my-bookings`
- Content: `[user_bookings]` (secure token-based access)

**Page: Home/Hero**
- Content: `[place_search_form]` and/or `[featured_places]`

### 4. Configure WooCommerce

1. Create a simple product titled "Booking"
2. Set price to $1.00 (plugin overrides this dynamically)
3. Note the product ID
4. If needed, update BOOKING_PRODUCT_ID in class-booking.php (default: 70)

### 5. Email Configuration

For emails to work, install an SMTP plugin:
- Recommended: WP Mail SMTP by WPForms
- Alternative: Mailgun by 250ok
- Alternative: SendGrid

## Troubleshooting

### Emails Not Sending
- Install SMTP plugin for proper email delivery
- Check WordPress error logs: `/wp-content/debug.log`
- Verify SMTP settings in email plugin

### Bookings Not Creating
- Verify WooCommerce is installed and activated
- Check that booking product exists
- Verify nonce is in form: `[place_detail]` shortcode
- Check browser console for JavaScript errors

### Images Not Displaying
- Verify `/wp-content/uploads` folder permissions (755)
- Check that featured image ID is saved correctly
- Verify images are attached to properties

### Admin Pages Not Loading
- Clear browser cache
- Check user role has `manage_options` capability
- Verify PHP error logs for errors
- Check that all files were uploaded correctly

### Availability Not Blocking
- Verify booking status is "confirmed"
- Clear browser cache and revisit pages
- Check that dates are in correct format (Y-m-d)

## Development Notes

### Plugin Structure
```
mark-booking/
├── admin/                    # Admin page templates
│   ├── dashboard.php
│   ├── places-list.php
│   ├── place-form.php
│   ├── amenities.php
│   ├── bookings-list.php
│   └── guests-list.php
├── assets/                   # CSS and JavaScript
│   ├── css/
│   │   ├── admin.css
│   │   └── frontend.css
│   └── js/
│       ├── admin.js
│       └── frontend.js
├── frontend/                 # Frontend page templates
│   ├── search-form.php
│   ├── featured-places.php
│   ├── place-listings.php
│   ├── place-detail.php
│   └── user-bookings.php
├── includes/                 # Core plugin classes
│   ├── class-admin.php
│   ├── class-booking.php
│   ├── class-database.php
│   ├── class-email.php
│   ├── class-frontend.php
│   ├── class-guest-user.php
│   └── class-woocommerce.php
├── languages/                # Translation files
├── mark-booking.php          # Main plugin file
├── readme.txt                # WordPress.org description
├── README.md                 # Developer documentation
├── LICENSE                   # GPL v2 license
├── CHANGELOG.md              # Version history
└── CONTRIBUTING.md           # Development guidelines
```

### Database Tables
- `wp_mb_places` - Property listings
- `wp_mb_amenities` - Amenity types
- `wp_mb_place_amenities` - Property-amenity mapping
- `wp_mb_bookings` - Booking records
- `wp_mb_place_images` - Gallery images
- `wp_mb_guest_users` - Guest accounts
- `wp_mb_place_ratings` - Property ratings

### Adding Custom Fields

1. **Add to Database** - Update `class-database.php`:
   ```sql
   ALTER TABLE wp_mb_places ADD COLUMN custom_field VARCHAR(255);
   ```

2. **Add to Admin Form** - Update `admin/place-form.php`:
   ```php
   <tr>
       <th><label for="custom_field">Custom Field</label></th>
       <td>
           <input type="text" name="custom_field" value="<?php echo esc_attr($place->custom_field); ?>">
       </td>
   </tr>
   ```

3. **Save Logic** - Update `class-admin.php` `save_place()`:
   ```php
   'custom_field' => sanitize_text_field($data['custom_field']),
   ```

4. **Display** - Update `frontend/place-detail.php`:
   ```php
   <div><?php echo esc_html($place->custom_field); ?></div>
   ```

## Performance Optimization

- Database indexes are already set up on frequently queried columns
- CSS and JS are properly enqueued and versioned
- Use WordPress caching plugins (WP Super Cache, W3 Total Cache)
- CDN recommended for static assets

## Security Best Practices

When modifying the plugin:

1. **Always use prepared statements:**
   ```php
   $wpdb->prepare("SELECT * FROM table WHERE id = %d", $id)
   ```

2. **Always escape output:**
   ```php
   esc_html($value)      // HTML content
   esc_attr($value)      // HTML attributes
   esc_url($value)       // URLs
   wp_kses_post($value)  // Allowed HTML in posts
   ```

3. **Always sanitize input:**
   ```php
   sanitize_text_field($value)   // General text
   sanitize_email($value)        // Email
   intval($value)                // Integer
   ```

4. **Always verify nonces:**
   ```php
   check_admin_referer('action', 'nonce_field_name');
   ```

5. **Always check capabilities:**
   ```php
   if (!current_user_can('manage_options')) {
       wp_die('Permission denied');
   }
   ```

## Support & Feedback

- Report bugs: https://github.com/markbooking/plugin/issues
- Request features: https://github.com/markbooking/plugin/discussions
- Documentation: README.md in plugin folder

## License

This plugin is released under the GPL v2 or later license. See LICENSE file for details.
