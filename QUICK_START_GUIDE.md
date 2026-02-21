# Quick Start Guide

Use this guide to run the project in a few minutes.

## Step 1: Start XAMPP

Start Apache and MySQL.

## Step 2: Project Location

Project should be at:

`C:\xampp\htdocs\hairProject`

## Step 3: Import Database

```bash
"C:\xampp\mysql\bin\mysql.exe" -u root syre_bijouteries < database.sql
```

## Step 4: Open URLs

- Storefront: `http://localhost/hairProject`
- Admin panel: `http://localhost/hairProject/admin`

## Step 5: Login Accounts

Admin:
- `admin@syrebijouteries.com` / `password`

Customer:
- `customer@test.com` / `password`

## Quick Functional Test

1. Home page loads with hero background.
2. Shop page shows categories:
   - Watches
   - Rings
   - Earrings
   - Glasses
   - Chains
3. Admin dashboard opens.
4. Admin can:
   - Add/edit products
   - Edit users
   - Suspend/activate users
   - Delete users
5. Checkout flow works from cart.

## Product Catalog Seed State

Seed data includes category-based product records with:
- Main image URL
- Additional images JSON
- Price and optional sale price
- Stock
- Category/audience/style fields

## If Something Looks Old

- Hard refresh browser: `Ctrl + F5`
- Confirm `database.sql` was imported into `syre_bijouteries`
- Check `includes/config.php` `SITE_URL`
