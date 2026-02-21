-- =============================================
-- Syre Bijouteries - Complete Database Schema
-- Version: 2.0 (Consolidated)
-- Date: January 2026
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS syre_bijouteries CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE syre_bijouteries;

-- =============================================
-- ADMINS TABLE (Separate from Users)
-- =============================================
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'manager') DEFAULT 'admin',
    avatar VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- USERS TABLE (Customers Only)
-- Note: Uses first_name and last_name columns
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Nigeria',
    profile_image VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    email_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(255),
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- USER ADDRESSES TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS user_addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    label VARCHAR(50) DEFAULT 'Home',
    recipient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(50) NOT NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_addresses (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- USER NOTIFICATIONS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS user_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('order', 'shipping', 'delivery', 'promo', 'system') DEFAULT 'system',
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_notifications (user_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- PRODUCTS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(250) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2),
    stock_quantity INT DEFAULT 0,
    category ENUM('Watches', 'Rings', 'Earrings', 'Glasses', 'Chains') DEFAULT 'Watches' COMMENT 'Top-level store category',
    brand ENUM('Men', 'Women', 'Unisex') DEFAULT 'Unisex' COMMENT 'Audience segment',
    movement_type ENUM('Classic', 'Luxury', 'Smart') DEFAULT 'Classic' COMMENT 'Style segment',
    case_material VARCHAR(50) COMMENT 'Primary product material',
    main_image VARCHAR(255),
    additional_images TEXT,
    featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_category (category),
    INDEX idx_audience (brand),
    INDEX idx_style (movement_type),
    INDEX idx_status (status),
    INDEX idx_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ORDERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_fee DECIMAL(10, 2) DEFAULT 0,
    grand_total DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'bank_transfer',
    payment_status ENUM('pending', 'confirmed', 'failed', 'refunded') DEFAULT 'pending',
    payment_proof VARCHAR(255),
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100),
    shipping_state VARCHAR(100),
    shipping_phone VARCHAR(20),
    notes TEXT,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_order_number (order_number),
    INDEX idx_user_id (user_id),
    INDEX idx_payment_status (payment_status),
    INDEX idx_order_status (order_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ORDER ITEMS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TESTIMONIALS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    rating INT CHECK (rating >= 1 AND rating <= 5),
    message TEXT NOT NULL,
    image VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- CONTACT MESSAGES TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    admin_reply TEXT,
    replied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- CART TABLE (Persistent Carts)
-- =============================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- WISHLIST TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- SITE SETTINGS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(50) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ACTIVITY LOGS TABLE (For Admins)
-- =============================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    activity_type VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_admin_id (admin_id),
    INDEX idx_activity_type (activity_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- NEWSLETTER SUBSCRIBERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) UNIQUE NOT NULL,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- PASSWORD RESETS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    expires_at TIMESTAMP NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- EMAIL VERIFICATION CODES TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS email_verification_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    email VARCHAR(150) NOT NULL,
    code VARCHAR(6) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_email (email),
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- EMAIL TEMPLATES TABLE (For Admin)
-- =============================================
CREATE TABLE IF NOT EXISTS email_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    template_type ENUM('promotional', 'announcement', 'newsletter') DEFAULT 'promotional',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_type (template_type),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- EMAIL LOGS TABLE (Track sent emails)
-- =============================================
CREATE TABLE IF NOT EXISTS email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    recipient_email VARCHAR(150) NOT NULL,
    recipient_name VARCHAR(200),
    subject VARCHAR(255) NOT NULL,
    template_id INT,
    status ENUM('sent', 'failed') DEFAULT 'sent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL,
    FOREIGN KEY (template_id) REFERENCES email_templates(id) ON DELETE SET NULL,
    INDEX idx_admin (admin_id),
    INDEX idx_recipient (recipient_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DEFAULT DATA INSERTS
-- =============================================

-- Insert Default Admin (password: password)
INSERT INTO admins (name, email, password, role, status) VALUES
('Admin Syre', 'admin@syrebijouteries.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active')
ON DUPLICATE KEY UPDATE name = name;

-- Insert Default Site Settings
INSERT INTO site_settings (setting_key, setting_value, setting_type) VALUES
('site_name', 'Syre Bijouteries', 'text'),
('site_email', 'info@syrebijouteries.com', 'email'),
('site_phone', '+234 123 456 7890', 'text'),
('site_address', 'Lagos, Nigeria', 'text'),
('social_facebook', 'https://facebook.com/syrebijouteries', 'url'),
('social_instagram', 'https://instagram.com/syrebijouteries', 'url'),
('social_twitter', 'https://twitter.com/syrebijouteries', 'url'),
('social_whatsapp', '+234 123 456 7890', 'text'),
('shipping_fee', '5000', 'number'),
('free_shipping_threshold', '500000', 'number'),
('bank_name', 'First Bank Nigeria', 'text'),
('bank_account_name', 'Syre Bijouteries Ltd', 'text'),
('bank_account_number', '1234567890', 'text')
ON DUPLICATE KEY UPDATE setting_value = setting_value;

-- Insert Sample Customer (password: password)
INSERT INTO users (first_name, last_name, email, password, phone, status, email_verified) VALUES
('Test', 'Customer', 'customer@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+234 800 000 0001', 'active', 1)
ON DUPLICATE KEY UPDATE first_name = first_name;

-- =============================================
-- SAMPLE PRODUCTS
-- =============================================
DELETE FROM products;
ALTER TABLE products AUTO_INCREMENT = 1;

INSERT INTO products (name, slug, description, short_description, price, sale_price, stock_quantity, category, brand, movement_type, case_material, main_image, additional_images, featured, status, views) VALUES
('Men Classic Watch', 'men-classic-watch', 'A refined classic men''s timepiece with durable steel case, clean dial balance, and all-day comfort for business and daily styling.', 'Classic men watch with premium steel finish', 165000.00, 149000.00, 28, 'Watches', 'Men', 'Classic', 'Stainless Steel', 'https://i.pinimg.com/736x/ad/27/e9/ad27e9537358c630fd3720e8ca9d79a2.jpg', '["https://i.pinimg.com/736x/40/5e/3d/405e3d48fc5fefb0bc52290be5e6136e.jpg","https://i.pinimg.com/736x/4a/34/5e/4a345ea3b00efbd28cc363ea13846f95.jpg","https://i.pinimg.com/736x/d9/1e/7d/d91e7d10e142d7bf7cc7ae3ecb27fd2a.jpg","https://i.pinimg.com/736x/88/51/3c/88513cc7442f46c25b6c012ce9f2135c.jpg"]', 1, 'active', 180),
('Men Luxury Watch', 'men-luxury-watch', 'A luxury men''s watch built with polished detailing, strong movement reliability, and statement presence for formal and premium wear.', 'Luxury men watch for premium occasions', 249000.00, 219000.00, 19, 'Watches', 'Men', 'Luxury', 'Stainless Steel', 'https://i.pinimg.com/736x/40/5e/3d/405e3d48fc5fefb0bc52290be5e6136e.jpg', '["https://i.pinimg.com/736x/ad/27/e9/ad27e9537358c630fd3720e8ca9d79a2.jpg","https://i.pinimg.com/736x/4a/34/5e/4a345ea3b00efbd28cc363ea13846f95.jpg","https://i.pinimg.com/736x/d9/1e/7d/d91e7d10e142d7bf7cc7ae3ecb27fd2a.jpg","https://i.pinimg.com/736x/88/51/3c/88513cc7442f46c25b6c012ce9f2135c.jpg"]', 1, 'active', 210),
('Women Smart Watch', 'women-smart-watch', 'A modern women''s smart watch combining elegant profile, smooth strap comfort, and smart utility for active lifestyle routines.', 'Smart women watch with modern elegance', 198000.00, 178000.00, 26, 'Watches', 'Women', 'Smart', 'Stainless Steel', 'https://i.pinimg.com/736x/4a/34/5e/4a345ea3b00efbd28cc363ea13846f95.jpg', '["https://i.pinimg.com/736x/ad/27/e9/ad27e9537358c630fd3720e8ca9d79a2.jpg","https://i.pinimg.com/736x/40/5e/3d/405e3d48fc5fefb0bc52290be5e6136e.jpg","https://i.pinimg.com/736x/d9/1e/7d/d91e7d10e142d7bf7cc7ae3ecb27fd2a.jpg","https://i.pinimg.com/736x/88/51/3c/88513cc7442f46c25b6c012ce9f2135c.jpg"]', 0, 'active', 160),
('Unisex Classic Watch', 'unisex-classic-watch', 'A balanced unisex classic watch with timeless proportions, clear readability, and reliable everyday performance.', 'Unisex classic watch with timeless look', 172000.00, 154000.00, 34, 'Watches', 'Unisex', 'Classic', 'Stainless Steel', 'https://i.pinimg.com/736x/d9/1e/7d/d91e7d10e142d7bf7cc7ae3ecb27fd2a.jpg', '["https://i.pinimg.com/736x/ad/27/e9/ad27e9537358c630fd3720e8ca9d79a2.jpg","https://i.pinimg.com/736x/40/5e/3d/405e3d48fc5fefb0bc52290be5e6136e.jpg","https://i.pinimg.com/736x/4a/34/5e/4a345ea3b00efbd28cc363ea13846f95.jpg","https://i.pinimg.com/736x/88/51/3c/88513cc7442f46c25b6c012ce9f2135c.jpg"]', 0, 'active', 145),
('Unisex Luxury Watch', 'unisex-luxury-watch', 'A premium unisex luxury watch designed for standout looks, precision feel, and durable finishing across formal and casual fits.', 'Unisex luxury watch with standout profile', 235000.00, NULL, 17, 'Watches', 'Unisex', 'Luxury', 'Stainless Steel', 'https://i.pinimg.com/736x/88/51/3c/88513cc7442f46c25b6c012ce9f2135c.jpg', '["https://i.pinimg.com/736x/ad/27/e9/ad27e9537358c630fd3720e8ca9d79a2.jpg","https://i.pinimg.com/736x/40/5e/3d/405e3d48fc5fefb0bc52290be5e6136e.jpg","https://i.pinimg.com/736x/4a/34/5e/4a345ea3b00efbd28cc363ea13846f95.jpg","https://i.pinimg.com/736x/d9/1e/7d/d91e7d10e142d7bf7cc7ae3ecb27fd2a.jpg"]', 0, 'active', 132),
('Men Classic Ring', 'men-classic-ring', 'A classic men''s ring crafted with smooth polish, comfort edge fit, and strong daily durability for understated style.', 'Classic men ring with comfort fit', 89000.00, 79000.00, 42, 'Rings', 'Men', 'Classic', 'Sterling Silver', 'https://i.pinimg.com/736x/5a/2d/6d/5a2d6d11a6cc0dc18b6c56e1fab9fbb6.jpg', '["https://i.pinimg.com/736x/ef/5d/7a/ef5d7ad9a4b955fb99fbba74099024f8.jpg","https://i.pinimg.com/736x/f4/0c/d9/f40cd9826712186a6fcb50dce69cb71d.jpg","https://i.pinimg.com/736x/63/5d/7c/635d7c711e18514ec637659f542faeae.jpg","https://i.pinimg.com/736x/fd/c3/77/fdc3779f15afc03322967e51c6f91098.jpg"]', 1, 'active', 140),
('Men Luxury Ring', 'men-luxury-ring', 'A luxury men''s ring featuring bold finishing, premium detailing, and a statement profile built for special occasions.', 'Luxury men ring with statement finish', 129000.00, 114000.00, 21, 'Rings', 'Men', 'Luxury', 'Sterling Silver', 'https://i.pinimg.com/736x/ef/5d/7a/ef5d7ad9a4b955fb99fbba74099024f8.jpg', '["https://i.pinimg.com/736x/5a/2d/6d/5a2d6d11a6cc0dc18b6c56e1fab9fbb6.jpg","https://i.pinimg.com/736x/f4/0c/d9/f40cd9826712186a6fcb50dce69cb71d.jpg","https://i.pinimg.com/736x/63/5d/7c/635d7c711e18514ec637659f542faeae.jpg","https://i.pinimg.com/736x/fd/c3/77/fdc3779f15afc03322967e51c6f91098.jpg"]', 1, 'active', 156),
('Women Smart Ring', 'women-smart-ring', 'A stylish women''s smart ring with sleek geometry, lightweight comfort, and modern appeal for everyday outfits.', 'Smart women ring for modern styling', 99000.00, 89000.00, 29, 'Rings', 'Women', 'Smart', 'Sterling Silver', 'https://i.pinimg.com/736x/f4/0c/d9/f40cd9826712186a6fcb50dce69cb71d.jpg', '["https://i.pinimg.com/736x/5a/2d/6d/5a2d6d11a6cc0dc18b6c56e1fab9fbb6.jpg","https://i.pinimg.com/736x/ef/5d/7a/ef5d7ad9a4b955fb99fbba74099024f8.jpg","https://i.pinimg.com/736x/63/5d/7c/635d7c711e18514ec637659f542faeae.jpg","https://i.pinimg.com/736x/fd/c3/77/fdc3779f15afc03322967e51c6f91098.jpg"]', 0, 'active', 124),
('Unisex Classic Ring', 'unisex-classic-ring', 'A versatile unisex classic ring designed with polished simplicity and reliable durability for daily wear.', 'Unisex classic ring with polished profile', 92000.00, 82000.00, 33, 'Rings', 'Unisex', 'Classic', 'Sterling Silver', 'https://i.pinimg.com/736x/63/5d/7c/635d7c711e18514ec637659f542faeae.jpg', '["https://i.pinimg.com/736x/5a/2d/6d/5a2d6d11a6cc0dc18b6c56e1fab9fbb6.jpg","https://i.pinimg.com/736x/ef/5d/7a/ef5d7ad9a4b955fb99fbba74099024f8.jpg","https://i.pinimg.com/736x/f4/0c/d9/f40cd9826712186a6fcb50dce69cb71d.jpg","https://i.pinimg.com/736x/fd/c3/77/fdc3779f15afc03322967e51c6f91098.jpg"]', 0, 'active', 118),
('Women Luxury Ring', 'women-luxury-ring', 'A women''s luxury ring with elegant brilliance, refined cuts, and premium finishing that elevates formal looks.', 'Women luxury ring with elegant brilliance', 135000.00, 121500.00, 18, 'Rings', 'Women', 'Luxury', 'Sterling Silver', 'https://i.pinimg.com/736x/fd/c3/77/fdc3779f15afc03322967e51c6f91098.jpg', '["https://i.pinimg.com/736x/5a/2d/6d/5a2d6d11a6cc0dc18b6c56e1fab9fbb6.jpg","https://i.pinimg.com/736x/ef/5d/7a/ef5d7ad9a4b955fb99fbba74099024f8.jpg","https://i.pinimg.com/736x/f4/0c/d9/f40cd9826712186a6fcb50dce69cb71d.jpg","https://i.pinimg.com/736x/63/5d/7c/635d7c711e18514ec637659f542faeae.jpg"]', 0, 'active', 136),
('Classic Hoop Earrings', 'classic-hoop-earrings', 'Classic hoop earrings with balanced size, polished shine, and lightweight comfort for daily and event use.', 'Classic hoop earrings with polished shine', 64000.00, 56000.00, 38, 'Earrings', 'Women', 'Classic', 'Gold Plated Alloy', 'https://i.pinimg.com/736x/bf/9f/77/bf9f7761bc5ea1e42e980ed645d76ce0.jpg', '["https://i.pinimg.com/736x/f0/b6/84/f0b684f5bde469a016cc75d148de4446.jpg","https://i.pinimg.com/736x/ed/11/8d/ed118dff38022a278e724417495341af.jpg","https://i.pinimg.com/736x/4d/fd/77/4dfd77e2f66601218f10960d7e737e02.jpg","https://i.pinimg.com/736x/c4/39/c2/c439c26d19985771c9c4add47c28aff8.jpg"]', 1, 'active', 170),
('Luxury Drop Earrings', 'luxury-drop-earrings', 'Luxury drop earrings with premium detailing and graceful movement, crafted to stand out in occasion styling.', 'Luxury drop earrings for occasion wear', 89000.00, 79000.00, 24, 'Earrings', 'Women', 'Luxury', 'Gold Plated Alloy', 'https://i.pinimg.com/736x/f0/b6/84/f0b684f5bde469a016cc75d148de4446.jpg', '["https://i.pinimg.com/736x/bf/9f/77/bf9f7761bc5ea1e42e980ed645d76ce0.jpg","https://i.pinimg.com/736x/ed/11/8d/ed118dff38022a278e724417495341af.jpg","https://i.pinimg.com/736x/4d/fd/77/4dfd77e2f66601218f10960d7e737e02.jpg","https://i.pinimg.com/736x/c4/39/c2/c439c26d19985771c9c4add47c28aff8.jpg"]', 1, 'active', 186),
('Smart Stud Earrings', 'smart-stud-earrings', 'Smart stud earrings designed for clean minimal style, secure wear, and comfortable day-long use.', 'Smart stud earrings with minimal profile', 58000.00, NULL, 46, 'Earrings', 'Unisex', 'Smart', 'Gold Plated Alloy', 'https://i.pinimg.com/736x/ed/11/8d/ed118dff38022a278e724417495341af.jpg', '["https://i.pinimg.com/736x/bf/9f/77/bf9f7761bc5ea1e42e980ed645d76ce0.jpg","https://i.pinimg.com/736x/f0/b6/84/f0b684f5bde469a016cc75d148de4446.jpg","https://i.pinimg.com/736x/4d/fd/77/4dfd77e2f66601218f10960d7e737e02.jpg","https://i.pinimg.com/736x/c4/39/c2/c439c26d19985771c9c4add47c28aff8.jpg"]', 0, 'active', 128),
('Crystal Statement Earrings', 'crystal-statement-earrings', 'Crystal statement earrings featuring bright finishes and bold styling to elevate evening and party looks.', 'Crystal earrings with bold statement design', 76000.00, 68000.00, 31, 'Earrings', 'Women', 'Luxury', 'Gold Plated Alloy', 'https://i.pinimg.com/736x/4d/fd/77/4dfd77e2f66601218f10960d7e737e02.jpg', '["https://i.pinimg.com/736x/bf/9f/77/bf9f7761bc5ea1e42e980ed645d76ce0.jpg","https://i.pinimg.com/736x/f0/b6/84/f0b684f5bde469a016cc75d148de4446.jpg","https://i.pinimg.com/736x/ed/11/8d/ed118dff38022a278e724417495341af.jpg","https://i.pinimg.com/736x/c4/39/c2/c439c26d19985771c9c4add47c28aff8.jpg"]', 0, 'active', 152),
('Pearl Everyday Earrings', 'pearl-everyday-earrings', 'Pearl-inspired everyday earrings with soft elegance, balanced weight, and versatile wear across outfits.', 'Pearl-inspired earrings for everyday elegance', 62000.00, 55000.00, 40, 'Earrings', 'Unisex', 'Classic', 'Gold Plated Alloy', 'https://i.pinimg.com/736x/c4/39/c2/c439c26d19985771c9c4add47c28aff8.jpg', '["https://i.pinimg.com/736x/bf/9f/77/bf9f7761bc5ea1e42e980ed645d76ce0.jpg","https://i.pinimg.com/736x/f0/b6/84/f0b684f5bde469a016cc75d148de4446.jpg","https://i.pinimg.com/736x/ed/11/8d/ed118dff38022a278e724417495341af.jpg","https://i.pinimg.com/736x/4d/fd/77/4dfd77e2f66601218f10960d7e737e02.jpg"]', 0, 'active', 120),
('Men Classic Glasses', 'men-classic-glasses', 'Classic men''s glasses with clean frame lines, reliable comfort, and durable build for everyday wear.', 'Classic men glasses with durable build', 73000.00, 65000.00, 36, 'Glasses', 'Men', 'Classic', 'Acetate', 'https://i.pinimg.com/736x/e1/03/a3/e103a3b0ccc565abebc188dc65c7d62b.jpg', '["https://i.pinimg.com/736x/c0/fa/d3/c0fad33bbd5554c99c741da9af52ea03.jpg","https://i.pinimg.com/736x/31/9d/ce/319dce0bb8075cc1b52c8475c03e8b84.jpg","https://i.pinimg.com/736x/f0/4b/4f/f04b4f2f6b3c01b2b18b6a00ff825908.jpg","https://i.pinimg.com/736x/dd/4a/3a/dd4a3ad75538a1f3b309227c8974516c.jpg"]', 1, 'active', 144),
('Men Luxury Glasses', 'men-luxury-glasses', 'Luxury men''s glasses crafted with premium frame details, strong fit, and elevated style for standout looks.', 'Luxury men glasses with premium frame', 109000.00, 97000.00, 20, 'Glasses', 'Men', 'Luxury', 'Acetate', 'https://i.pinimg.com/736x/c0/fa/d3/c0fad33bbd5554c99c741da9af52ea03.jpg', '["https://i.pinimg.com/736x/e1/03/a3/e103a3b0ccc565abebc188dc65c7d62b.jpg","https://i.pinimg.com/736x/31/9d/ce/319dce0bb8075cc1b52c8475c03e8b84.jpg","https://i.pinimg.com/736x/f0/4b/4f/f04b4f2f6b3c01b2b18b6a00ff825908.jpg","https://i.pinimg.com/736x/dd/4a/3a/dd4a3ad75538a1f3b309227c8974516c.jpg"]', 1, 'active', 162),
('Women Smart Glasses', 'women-smart-glasses', 'Smart women''s glasses with modern silhouette, lightweight comfort, and practical style for daily movement.', 'Smart women glasses with modern silhouette', 88000.00, 79000.00, 27, 'Glasses', 'Women', 'Smart', 'Acetate', 'https://i.pinimg.com/736x/31/9d/ce/319dce0bb8075cc1b52c8475c03e8b84.jpg', '["https://i.pinimg.com/736x/e1/03/a3/e103a3b0ccc565abebc188dc65c7d62b.jpg","https://i.pinimg.com/736x/c0/fa/d3/c0fad33bbd5554c99c741da9af52ea03.jpg","https://i.pinimg.com/736x/f0/4b/4f/f04b4f2f6b3c01b2b18b6a00ff825908.jpg","https://i.pinimg.com/736x/dd/4a/3a/dd4a3ad75538a1f3b309227c8974516c.jpg"]', 0, 'active', 133),
('Unisex Classic Glasses', 'unisex-classic-glasses', 'Unisex classic glasses balancing timeless aesthetics with durable comfort for professional and casual use.', 'Unisex classic glasses with timeless fit', 76000.00, 68000.00, 30, 'Glasses', 'Unisex', 'Classic', 'Acetate', 'https://i.pinimg.com/736x/f0/4b/4f/f04b4f2f6b3c01b2b18b6a00ff825908.jpg', '["https://i.pinimg.com/736x/e1/03/a3/e103a3b0ccc565abebc188dc65c7d62b.jpg","https://i.pinimg.com/736x/c0/fa/d3/c0fad33bbd5554c99c741da9af52ea03.jpg","https://i.pinimg.com/736x/31/9d/ce/319dce0bb8075cc1b52c8475c03e8b84.jpg","https://i.pinimg.com/736x/dd/4a/3a/dd4a3ad75538a1f3b309227c8974516c.jpg"]', 0, 'active', 126),
('Unisex Luxury Glasses', 'unisex-luxury-glasses', 'Unisex luxury glasses with refined frame detailing and a polished premium look suited for statement styling.', 'Unisex luxury glasses with refined detailing', 112000.00, NULL, 16, 'Glasses', 'Unisex', 'Luxury', 'Acetate', 'https://i.pinimg.com/736x/dd/4a/3a/dd4a3ad75538a1f3b309227c8974516c.jpg', '["https://i.pinimg.com/736x/e1/03/a3/e103a3b0ccc565abebc188dc65c7d62b.jpg","https://i.pinimg.com/736x/c0/fa/d3/c0fad33bbd5554c99c741da9af52ea03.jpg","https://i.pinimg.com/736x/31/9d/ce/319dce0bb8075cc1b52c8475c03e8b84.jpg","https://i.pinimg.com/736x/f0/4b/4f/f04b4f2f6b3c01b2b18b6a00ff825908.jpg"]', 0, 'active', 115),
('Men Classic Chain', 'men-classic-chain', 'A classic men''s chain with balanced weight, secure clasp locking, and versatile shine for daily layering.', 'Classic men chain with secure clasp', 92000.00, 82000.00, 35, 'Chains', 'Men', 'Classic', 'Stainless Steel', 'https://i.pinimg.com/736x/cd/84/5a/cd845ad88bc09f43bc373139d4d366d9.jpg', '["https://i.pinimg.com/736x/df/a7/f2/dfa7f2e52f83d427db26d933ffc07d6a.jpg","https://i.pinimg.com/736x/c0/45/99/c04599da7350fee3562590499dce9677.jpg","https://i.pinimg.com/736x/3f/8e/05/3f8e054d9a23835836440c8a2297858e.jpg","https://i.pinimg.com/736x/8a/af/a7/8aafa70569b4c771f79119abe2db6575.jpg"]', 1, 'active', 167),
('Men Luxury Chain', 'men-luxury-chain', 'A luxury men''s chain featuring premium polish, bold visual depth, and durable links for standout styling.', 'Luxury men chain with bold premium links', 136000.00, 121000.00, 22, 'Chains', 'Men', 'Luxury', 'Stainless Steel', 'https://i.pinimg.com/736x/df/a7/f2/dfa7f2e52f83d427db26d933ffc07d6a.jpg', '["https://i.pinimg.com/736x/cd/84/5a/cd845ad88bc09f43bc373139d4d366d9.jpg","https://i.pinimg.com/736x/c0/45/99/c04599da7350fee3562590499dce9677.jpg","https://i.pinimg.com/736x/3f/8e/05/3f8e054d9a23835836440c8a2297858e.jpg","https://i.pinimg.com/736x/8a/af/a7/8aafa70569b4c771f79119abe2db6575.jpg"]', 1, 'active', 182),
('Women Smart Chain', 'women-smart-chain', 'A smart women''s chain designed for elegant light layering, comfortable fit, and modern style flexibility.', 'Smart women chain for elegant layering', 99000.00, 89000.00, 28, 'Chains', 'Women', 'Smart', 'Stainless Steel', 'https://i.pinimg.com/736x/c0/45/99/c04599da7350fee3562590499dce9677.jpg', '["https://i.pinimg.com/736x/cd/84/5a/cd845ad88bc09f43bc373139d4d366d9.jpg","https://i.pinimg.com/736x/df/a7/f2/dfa7f2e52f83d427db26d933ffc07d6a.jpg","https://i.pinimg.com/736x/3f/8e/05/3f8e054d9a23835836440c8a2297858e.jpg","https://i.pinimg.com/736x/8a/af/a7/8aafa70569b4c771f79119abe2db6575.jpg"]', 0, 'active', 139),
('Unisex Classic Chain', 'unisex-classic-chain', 'A unisex classic chain built with durable links, polished texture, and balanced weight for daily use.', 'Unisex classic chain with polished texture', 95000.00, 85000.00, 32, 'Chains', 'Unisex', 'Classic', 'Stainless Steel', 'https://i.pinimg.com/736x/3f/8e/05/3f8e054d9a23835836440c8a2297858e.jpg', '["https://i.pinimg.com/736x/cd/84/5a/cd845ad88bc09f43bc373139d4d366d9.jpg","https://i.pinimg.com/736x/df/a7/f2/dfa7f2e52f83d427db26d933ffc07d6a.jpg","https://i.pinimg.com/736x/c0/45/99/c04599da7350fee3562590499dce9677.jpg","https://i.pinimg.com/736x/8a/af/a7/8aafa70569b4c771f79119abe2db6575.jpg"]', 0, 'active', 128),
('Unisex Luxury Chain', 'unisex-luxury-chain', 'A unisex luxury chain with premium finishing and bold structure that complements both occasion and casual outfits.', 'Unisex luxury chain with premium finish', 141000.00, NULL, 18, 'Chains', 'Unisex', 'Luxury', 'Stainless Steel', 'https://i.pinimg.com/736x/8a/af/a7/8aafa70569b4c771f79119abe2db6575.jpg', '["https://i.pinimg.com/736x/cd/84/5a/cd845ad88bc09f43bc373139d4d366d9.jpg","https://i.pinimg.com/736x/df/a7/f2/dfa7f2e52f83d427db26d933ffc07d6a.jpg","https://i.pinimg.com/736x/c0/45/99/c04599da7350fee3562590499dce9677.jpg","https://i.pinimg.com/736x/3f/8e/05/3f8e054d9a23835836440c8a2297858e.jpg"]', 0, 'active', 121);

-- End product seed


-- =============================================
-- SAMPLE TESTIMONIALS
-- =============================================
INSERT INTO testimonials (name, email, rating, message, status, featured) VALUES
('Chidi Okonkwo', 'chidi.o@email.com', 5, 'The quality is exceptional and delivery was smooth. Syre Bijouteries is now my go-to store for jewelry and accessories.', 'approved', 1),
('Adaeze Nnamdi', 'adaeze.n@email.com', 5, 'Purchased a ring and earrings set as a gift. The finishing was perfect and customer support was excellent.', 'approved', 1),
('Emeka Adekunle', 'emeka.a@email.com', 4, 'Great product variety at competitive prices. The chain and glasses I ordered exceeded my expectations.', 'approved', 0)
ON DUPLICATE KEY UPDATE name = name;

-- =============================================
-- DEFAULT EMAIL TEMPLATES
-- =============================================
INSERT INTO email_templates (name, subject, body, template_type, status) VALUES
('Welcome Promo', 'Welcome to Syre Bijouteries - Exclusive Offer Inside!', 'Welcome to the Syre Bijouteries family!\n\nAs a special thank you for joining us, we are offering you an exclusive discount on your first purchase.\n\nUse code: WELCOME15 for 15% off your first order.\n\nThis offer is valid for the next 7 days. Do not miss our premium collection of watches, rings, earrings, glasses, and chains.\n\nShop now and upgrade your style.', 'promotional', 'active'),
('New Arrivals', 'New Products Have Arrived!', 'Exciting news!\n\nWe have added fresh products to our catalog. From premium watches and rings to statement earrings, glasses, and chains, there is something special waiting for you.\n\nBe among the first to discover our latest arrivals before they sell out.\n\nVisit our store today and find your next favorite piece.', 'announcement', 'active'),
('Monthly Newsletter', 'Your Monthly Style Tips and Updates', 'Hello Valued Customer!\n\nHere is your monthly dose of style tips and store updates from Syre Bijouteries.\n\nStyle Tip of the Month:\nStore your jewelry in a dry pouch and clean regularly with a soft cloth to keep the finish looking new.\n\nWhat is New:\n- New watches, rings, and chains in stock\n- Fresh earrings and glasses arrivals\n- Expanded men, women, and unisex style options\n\nThank you for being part of our growing community!', 'newsletter', 'active')
ON DUPLICATE KEY UPDATE name = name;

-- =============================================
-- END OF SCHEMA
-- =============================================

