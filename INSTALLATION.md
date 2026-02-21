# Installation Guide

This guide installs Tari Space Store locally with XAMPP on Windows.

## Requirements

- PHP 7.4+ (PHP 8.x recommended)
- MySQL/MariaDB (XAMPP default is fine)
- Apache (XAMPP)
- Browser

## 1. Clone Repository

```bash
git clone https://github.com/decodelover/tarispacestore.git
```

Move or rename project folder to:

`C:\xampp\htdocs\hairProject`

## 2. Start Services

From XAMPP Control Panel, start:
- Apache
- MySQL

## 3. Create and Import Database

Option A (phpMyAdmin):
1. Open `http://localhost/phpmyadmin`
2. Create database `syre_bijouteries`
3. Import `database.sql`

Option B (CLI):

```bash
"C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS syre_bijouteries;"
"C:\xampp\mysql\bin\mysql.exe" -u root syre_bijouteries < database.sql
```

## 4. Configure Application

Open `includes/config.php` and verify:

- `DB_HOST`
- `DB_USER`
- `DB_PASS`
- `DB_NAME` = `syre_bijouteries`
- `SITE_URL` = `http://localhost/hairProject`

## 5. Confirm Writable Upload Directories

Make sure these exist:

- `uploads/`
- `uploads/products/`
- `uploads/payment-proofs/`
- `uploads/avatars/`
- `uploads/testimonials/`
- `uploads/gallery/`

Current hero background image used by site:
- `uploads/hero image.jpg`

## 6. Open the App

- Storefront: `http://localhost/hairProject`
- Admin: `http://localhost/hairProject/admin`

## Default Accounts

Admin:
- Email: `admin@syrebijouteries.com`
- Password: `password`

Test customer:
- Email: `customer@test.com`
- Password: `password`

## Post-Install Sanity Checks

1. Load homepage and verify hero image appears.
2. Open `products.php` and test category filtering.
3. Login to admin and open `admin/users.php`.
4. Edit one user in `admin/edit-user.php` and save.
5. Verify product CRUD in admin panel.

## Troubleshooting

### Database connection failed
- Check credentials in `includes/config.php`
- Ensure MySQL is running

### Page styles/scripts not updating
- Hard refresh browser: `Ctrl + F5`

### Upload errors
- Ensure upload directories exist and are writable

### Admin login fails
- Re-import `database.sql` to restore seed admin
