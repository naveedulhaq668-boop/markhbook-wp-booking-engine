# Contributing to Mark Booking

Thank you for your interest in contributing to Mark Booking! This document provides guidelines and instructions for contributing to the project.

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Create a feature branch for your work
4. Make your changes
5. Test thoroughly
6. Submit a pull request

## Development Setup

### Requirements
- WordPress 5.0+
- WooCommerce 4.0+
- PHP 7.2+
- MySQL 5.6+

### Local Setup
```bash
git clone https://github.com/markbooking/plugin.git mark-booking
cd mark-booking
```

## Code Standards

### PHP
- Follow WordPress Coding Standards
- Use proper indentation (4 spaces)
- Use meaningful variable and function names
- Add comments for complex logic
- Use `wp-coding-standards/wpcs` for linting

### Security
- Always use `$wpdb->prepare()` for database queries
- Escape output with `esc_html()`, `esc_attr()`, `esc_url()`
- Sanitize input with `sanitize_text_field()`, `sanitize_email()`, etc.
- Verify nonces on all forms with `check_admin_referer()`
- Check user capabilities with `current_user_can()`

### Documentation
- Document functions with PHPDoc comments
- Add inline comments for non-obvious code
- Update README if adding new features

## Testing

Before submitting a PR:

1. Test in WordPress environment
2. Test with WooCommerce
3. Test on mobile devices
4. Verify no PHP errors or warnings
5. Check admin and frontend functionality

## Reporting Issues

When reporting bugs, include:
- WordPress version
- WooCommerce version
- PHP version
- Steps to reproduce
- Expected vs actual behavior
- Screenshots if applicable

## Feature Requests

Feature requests are welcome! Please include:
- Clear description of the feature
- Use case and why it's needed
- Potential implementation approach
- Any concerns or considerations

## Pull Request Process

1. Update documentation and README if needed
2. Add/update tests if applicable
3. Ensure code follows standards
4. Provide clear description of changes
5. Link related issues if applicable

## Questions?

Feel free to open an issue for questions or discussions about the plugin development.

## License

By contributing, you agree that your contributions will be licensed under the plugin's GPL v2+ license.
