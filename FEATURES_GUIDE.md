# Features Guide

This document describes the implemented features by module.

## 1. Catalog and Products

### Store Taxonomy
- Categories: Watches, Rings, Earrings, Glasses, Chains
- Audience: Men, Women, Unisex
- Style: Classic, Luxury, Smart

### Product Data Model
Each product supports:
- `name`, `slug`, `description`, `short_description`
- `price`, `sale_price`
- `stock_quantity`, `status`
- `category`, `brand` (audience), `movement_type` (style)
- `main_image`, `additional_images`
- `featured`, `views`

### Frontend Catalog
- Category and filter chips
- Search by keyword
- Pagination
- Product cards with pricing and status

## 2. Customer Experience

- Registration and login
- Profile and address management
- Password change
- Cart and checkout
- Order history and order detail
- Wishlist
- Newsletter subscribe
- Contact submission
- Testimonials submission

## 3. Admin Panel

### Dashboard
- Summary cards and recent activities

### Product Management
- Add product
- Edit product
- Delete product
- URL image and upload support

### Order Management
- Order listing with filters
- Order detail page
- Update order and payment status

### User Management
- Users listing with search/status/role filters
- Edit user page (`admin/edit-user.php`)
- Suspend/activate user actions
- Delete user action
- CSRF-protected user actions
- Activity log entries for user updates/deletes

### Communication
- Contact messages
- Email templates
- Newsletter management
- Testimonials moderation

### Reporting and Settings
- Reports page
- Activity logs page
- Site/email settings
- Admin profile settings

## 4. Security Controls

- Separate admin and user sessions
- Password hashing
- CSRF utilities in forms
- Sanitization helpers
- Role-based permission helpers

Permission helpers:
- `canManageProducts()`
- `requireProductManagementAccess()`
- `canManageUsers()`
- `requireUserManagementAccess()`

## 5. UI and Layout Notes

- Shared header/footer includes
- Hero background image from `uploads/hero image.jpg`
- Mobile-first responsive layouts
- Bootstrap Icons + utility CSS patterns

## 6. Seed and Demo Data

`database.sql` includes:
- Admin seed user
- Customer seed user
- Product seed set aligned with store categories
- Site settings
- Testimonials and email template seeds

## 7. Files Most Relevant for Maintenance

- `includes/config.php`
- `database.sql`
- `products.php`
- `product-detail.php`
- `admin/products.php`
- `admin/add-product.php`
- `admin/edit-product.php`
- `admin/users.php`
- `admin/edit-user.php`
- `admin/includes/header.php`
- `admin/includes/footer.php`
