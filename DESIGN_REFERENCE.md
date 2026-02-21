# Design Reference

This document summarizes key UI direction and implementation references.

## Brand Direction

- Tone: premium, clean, product-focused
- Primary accent: gold-based branding
- Layout priority: clear product discovery and conversion flow

## Layout Principles

- Strong hero section with clear CTA
- Category-led browsing on shop pages
- Product cards with consistent spacing and metadata hierarchy
- Responsive behavior from mobile to desktop

## Typography and Icons

- Typography is managed primarily with utility classes and project CSS
- Bootstrap Icons are used for interface symbols and state cues

## Header and Footer

- Header is shared from `includes/header.php`
- Footer is shared from `includes/footer.php`
- Admin shell uses `admin/includes/header.php` and `admin/includes/footer.php`

## Hero Treatment

- Hero background image source:
  - `uploads/hero image.jpg`
- Hero overlays and blur effects are controlled via CSS in shared layout styles

## Product Discovery UX

- Shop pages prioritize category and filter visibility
- Product cards include:
  - image
  - product name
  - category metadata
  - price/sale state
  - stock state

## Admin UX Priorities

- Quick access to product and order operations
- Clear user management workflows:
  - list
  - edit
  - suspend/activate
  - delete
- Permission-driven navigation display for user management

## File References

- `assets/css/style.css`
- `includes/header.php`
- `includes/footer.php`
- `products.php`
- `admin/users.php`
- `admin/edit-user.php`
- `admin/includes/header.php`
- `admin/includes/footer.php`
