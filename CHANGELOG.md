# Changelog

All notable changes are documented in this file.

Format follows Keep a Changelog and semantic versioning.

## [1.1.0] - 2026-02-21

### Added
- Admin user edit page: `admin/edit-user.php`
- User management permission helpers:
  - `canManageUsers()`
  - `requireUserManagementAccess()`
- CSRF-protected user state actions in admin users module
- Admin ability to delete users from users management screen

### Changed
- Refactored `admin/users.php` for stable filtering and validated actions
- Updated admin sidebar and quick-search handling for users/edit-user routes
- Fixed admin notifications link to use `messages.php`
- Refreshed project documentation set for current store architecture

### Catalog and Store Alignment
- Standardized category-oriented store model:
  - Watches, Rings, Earrings, Glasses, Chains
- Reinforced audience/style taxonomy:
  - Men, Women, Unisex
  - Classic, Luxury, Smart

## [1.0.0] - 2026-02-19

### Added
- Full storefront and admin system
- Product catalog, cart, checkout, orders
- User accounts and dashboard
- Admin product/order/message/report/settings modules
- Email and newsletter support
- Seed database and initial docs
