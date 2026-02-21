# Project Structure

## Authentication Architecture

Two independent auth systems are implemented:

- Admin auth uses `admins` table and admin session keys
- Customer auth uses `users` table and customer session keys

Both session contexts can exist in one browser session.

## Main Directory Layout

```text
hairProject/
|-- admin/
|   |-- index.php
|   |-- products.php
|   |-- add-product.php
|   |-- edit-product.php
|   |-- delete-product.php
|   |-- orders.php
|   |-- order-detail.php
|   |-- users.php
|   |-- edit-user.php
|   |-- messages.php
|   |-- testimonials.php
|   |-- newsletter.php
|   |-- email-templates.php
|   |-- reports.php
|   |-- activity-logs.php
|   |-- settings.php
|   |-- profile.php
|   |-- login.php
|   |-- logout.php
|   `-- includes/
|       |-- header.php
|       `-- footer.php
|-- ajax/
|   |-- add_to_cart.php
|   `-- add_to_wishlist.php
|-- assets/
|   |-- css/
|   |-- js/
|   `-- images/
|-- includes/
|   |-- config.php
|   |-- functions.php
|   |-- session.php
|   |-- mailer.php
|   |-- header.php
|   `-- footer.php
|-- legal/
|-- uploads/
|-- user/
|   |-- dashboard.php
|   |-- profile.php
|   |-- orders.php
|   |-- order-detail.php
|   |-- addresses.php
|   |-- notifications.php
|   |-- change-password.php
|   `-- includes/sidebar.php
|-- index.php
|-- products.php
|-- product-detail.php
|-- cart.php
|-- checkout.php
|-- login.php
|-- register.php
|-- search.php
|-- database.sql
`-- *.md
```

## Important Database Tables

- `admins`
- `users`
- `user_addresses`
- `user_notifications`
- `products`
- `orders`
- `order_items`
- `wishlist`
- `cart`
- `testimonials`
- `contact_messages`
- `newsletter_subscribers`
- `email_templates`
- `activity_logs`
- `site_settings`

## Key Permission Functions

In `includes/config.php`:

- `requireAdmin()`
- `canManageProducts()`
- `requireProductManagementAccess()`
- `canManageUsers()`
- `requireUserManagementAccess()`

## User Management Flow

- List users: `admin/users.php`
- Edit user: `admin/edit-user.php?id=...`
- Suspend/activate/delete: `POST` actions on `admin/users.php` with CSRF

## Product Taxonomy Helpers

- `getStoreCategoryOptions()`
- `getStoreAudienceOptions()`
- `getStoreStyleOptions()`
- `getStoreCategoryIconMap()`
- `getStoreProductPlaceholderImages()`
