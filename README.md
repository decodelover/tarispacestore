# Tari Space Store (Syre Bijouteries Codebase)

A production-style PHP/MySQL ecommerce project for jewelry and accessories.

This project runs both storefront and admin panel from one codebase, with separate authentication systems for customers and admins.

## Overview

- Storefront URL: `http://localhost/hairProject`
- Admin URL: `http://localhost/hairProject/admin`
- Tech stack: PHP, MySQL/MariaDB, Tailwind utility classes, Bootstrap Icons, PHPMailer
- Database file: `database.sql`

## Current Product Taxonomy

Top categories:
- Watches
- Rings
- Earrings
- Glasses
- Chains

Audience options:
- Men
- Women
- Unisex

Style options:
- Classic
- Luxury
- Smart

## Customer Features

- Product catalog with category/audience/style filtering
- Search and pagination
- Product detail page with multiple images
- Cart and checkout flow
- Wishlist
- Account registration/login/logout
- Profile, addresses, password change
- Order history and order detail tracking
- Newsletter subscribe and contact form

## Admin Features

- Dashboard with sales and activity widgets
- Product add/edit/delete with image upload or URL
- Order management and status updates
- Message center and testimonial moderation
- Newsletter and email templates
- Reports and activity logs
- Settings and admin profile
- Customer management:
  - View customers
  - Edit customer profile and account fields
  - Suspend/activate users
  - Delete users

## Security and Access

- Separate admin and customer sessions
- Password hashing with `password_hash()` / `password_verify()`
- CSRF token helpers (`csrfField()`, `verifyCSRFToken()`)
- Input sanitization helpers
- Role-based admin permission checks:
  - `canManageProducts()` / `requireProductManagementAccess()`
  - `canManageUsers()` / `requireUserManagementAccess()`

## Local Setup (Short)

1. Clone repository:
   - `git clone https://github.com/decodelover/tarispacestore.git`
2. Put project under `C:\xampp\htdocs\hairProject`
3. Create DB `syre_bijouteries`
4. Import `database.sql`
5. Open `includes/config.php` and confirm DB + `SITE_URL`
6. Start Apache/MySQL from XAMPP

## Default Credentials

Admin:
- Email: `admin@syrebijouteries.com`
- Password hash is seeded in `database.sql` (default password used in docs: `password`)

Test customer:
- Email: `customer@test.com`
- Password: `password`

## Documentation Index

- `INSTALLATION.md` - Full installation guide
- `QUICK_START_GUIDE.md` - Fast local start and sanity checks
- `FEATURES_GUIDE.md` - Functional module breakdown
- `structure.md` - File and architecture map
- `UPGRADE_SUMMARY.md` - Upgrade and migration notes
- `CHANGELOG.md` - Version history
- `CONTRIBUTING.md` - Contribution workflow

## License

MIT. See `LICENSE`.
