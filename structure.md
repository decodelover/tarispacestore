# Syre Bijouteries - Project Structure

## Authentication Architecture

### Separate Admin and User Systems
- **Admin authentication**: Uses `admins` table with separate session variables (`$_SESSION['admin_id']`, etc.)
- **User authentication**: Uses `users` table with separate session variables (`$_SESSION['user_id']`, etc.)
- Both can be logged in simultaneously in the same browser session

### Admin Login
- URL: `/admin/login.php`
- Uses: `admins` table
- Session variables: `admin_id`, `admin_name`, `admin_email`, `admin_role`, `admin_type`
- Default: `admin@syrebijouteries.com` / `password`

### User Login
- URL: `/login.php`
- Uses: `users` table (customers only)
- Session variables: `user_id`, `user_name`, `user_email`, `user_type`
- Test: `customer@test.com` / `password`

---

## File Structure

```
syre-bijouteries/
│
├── index.php
├── about.php
├── contact.php
├── testimonial.php
├── cart.php
├── checkout.php
├── login.php                  # User login (uses `users` table)
├── register.php               # User registration
├── logout.php                 # User logout (preserves admin session)
├── products.php
├── product-detail.php
├── wishlist.php
├── search.php
├── faq.php
├── forgot-password.php
│
├── includes/
│   ├── config.php             # Config with separate auth functions
│   ├── header.php             # Main site header with navigation
│   ├── footer.php
│   ├── functions.php
│   └── ...
│
├── user/                      # Customer dashboard
│   ├── dashboard.php
│   ├── orders.php
│   ├── order-detail.php
│   ├── profile.php
│   ├── notifications.php
│   ├── addresses.php
│   ├── change-password.php
│   └── includes/
│       └── sidebar.php
│
├── admin/                     # Admin panel
│   ├── index.php              # Dashboard
│   ├── login.php              # Admin login (uses `admins` table)
│   ├── logout.php             # Admin logout (preserves user session)
│   ├── products.php
│   ├── add-product.php
│   ├── edit-product.php
│   ├── orders.php
│   ├── order-detail.php
│   ├── users.php              # Customer management
│   ├── testimonials.php
│   ├── gallery.php
│   ├── messages.php
│   ├── newsletter.php
│   ├── reports.php
│   ├── activity-logs.php
│   ├── settings.php
│   ├── profile.php
│   └── includes/
│       ├── header.php
│       └── footer.php
│
├── legal/
│   ├── terms.php
│   ├── privacy.php
│   └── refund.php
│
├── ajax/                      # AJAX handlers
│   └── ...
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
└── uploads/
    ├── products/
    ├── gallery/
    ├── avatars/
    ├── payment-proofs/
    └── testimonials/
```

---

## Database Tables

### `admins` - Admin Users
- id, name, email, phone, password, role, avatar, status, last_login, created_at, updated_at

### `users` - Customers Only
- id, name, email, phone, password, address, city, state, country, avatar, status, email_verified, verification_token, last_login, created_at, updated_at

### `activity_logs` - Admin Activity
- id, admin_id (FK to admins), activity_type, description, ip_address, user_agent, created_at

---

## Key Config Functions

```php
// User authentication
isLoggedIn()        // Check if customer is logged in
getUserId()         // Get current user ID
getCurrentUser()    // Get current user data
requireLogin()      // Redirect to login if not logged in

// Admin authentication
isAdminLoggedIn()   // Check if admin is logged in
getAdminId()        // Get current admin ID
getCurrentAdmin()   // Get current admin data
requireAdmin()      // Redirect to admin login if not logged in

// Role checks
hasAdminRole($role) // Check admin role
isSuperAdmin()      // Check if super admin

// Backward compatibility
isAdmin()           // Maps to isAdminLoggedIn()
```


