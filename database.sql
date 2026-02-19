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
    category VARCHAR(100),
    brand VARCHAR(100),
    movement_type VARCHAR(50),
    case_material VARCHAR(50),
    main_image VARCHAR(255),
    additional_images TEXT,
    featured TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_category (category),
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
INSERT INTO products (name, slug, description, short_description, price, sale_price, stock_quantity, category, brand, movement_type, case_material, main_image, featured, status, views) VALUES

-- SMART WATCHES
('Syre Pro Elite Smartwatch', 'syre-pro-elite-smartwatch', 'Experience the pinnacle of wearable technology with the Syre Pro Elite Smartwatch. Featuring a stunning 1.9" AMOLED display with always-on capability, advanced health monitoring including ECG and blood oxygen sensors, and seamless integration with both iOS and Android. The titanium case and sapphire crystal glass ensure durability while maintaining elegance. Water-resistant up to 100m.', 'Premium titanium smartwatch with advanced health monitoring and AMOLED display', 485000.00, 425000.00, 25, 'Smart Watches', 'Syre', 'Digital Quartz', 'Titanium', NULL, 1, 'active', 245),

('Syre Fitness Pro GPS Watch', 'syre-fitness-pro-gps-watch', 'The ultimate companion for athletes and fitness enthusiasts. Features built-in GPS, heart rate monitoring, VO2 max tracking, and 40+ sport modes. The rugged design with Gorilla Glass display withstands extreme conditions. Enjoy up to 14 days battery life in smartwatch mode or 40 hours with GPS active.', 'Advanced GPS fitness watch with comprehensive health tracking', 285000.00, NULL, 30, 'Smart Watches', 'Syre', 'Digital', 'Stainless Steel', NULL, 1, 'active', 189),

('Syre Classic Hybrid Smartwatch', 'syre-classic-hybrid-smartwatch', 'Where traditional craftsmanship meets modern technology. This hybrid smartwatch features classic analog hands with a hidden digital display. Track your fitness, receive notifications, and enjoy up to 30 days battery life. The genuine leather strap and polished steel case make it perfect for business or casual wear.', 'Elegant hybrid smartwatch combining classic design with smart features', 195000.00, 175000.00, 40, 'Smart Watches', 'Syre', 'Hybrid', 'Stainless Steel', NULL, 0, 'active', 156),

-- LUXURY WATCHES
('Royal Chronograph Automatic', 'royal-chronograph-automatic', 'A masterpiece of Swiss engineering, the Royal Chronograph features a self-winding automatic movement with 42-hour power reserve. The intricate skeleton dial reveals the mesmerizing mechanical heart beneath sapphire crystal. Rose gold accents complement the deep blue dial, while the genuine alligator leather strap adds timeless sophistication.', 'Swiss automatic chronograph with skeleton dial and rose gold accents', 1850000.00, 1650000.00, 15, 'Luxury Watches', 'Syre Prestige', 'Automatic', '18K Rose Gold', NULL, 1, 'active', 312),

('Executive Perpetual Calendar', 'executive-perpetual-calendar', 'The Executive Perpetual Calendar represents the pinnacle of horological achievement. This exceptional timepiece automatically adjusts for months of varying lengths and leap years. Features include moon phase display, day/date/month indicators, and a stunning guilloche dial. Limited edition of 500 pieces worldwide.', 'Limited edition perpetual calendar with moon phase and guilloche dial', 2450000.00, NULL, 8, 'Luxury Watches', 'Syre Prestige', 'Automatic', 'Platinum', NULL, 1, 'active', 278),

('Heritage Tourbillon', 'heritage-tourbillon', 'Witness the art of haute horlogerie with our Heritage Tourbillon. The mesmerizing rotating cage compensates for gravitational effects, ensuring unparalleled accuracy. Hand-finished movement with Geneva stripes and beveled edges visible through the exhibition caseback. A true collector''s piece crafted by master watchmakers.', 'Hand-crafted tourbillon with exhibition caseback and Geneva finishing', 3850000.00, 3500000.00, 5, 'Luxury Watches', 'Syre Prestige', 'Manual', '18K White Gold', NULL, 1, 'active', 198),

-- CLASSIC WATCHES
('Vintage Dress Watch', 'vintage-dress-watch', 'Timeless elegance for the distinguished gentleman. This Vintage Dress Watch features a slim 7mm profile that slides effortlessly under any cuff. The minimalist dial with Roman numerals and blued steel hands evokes the golden age of watchmaking. Swiss quartz movement ensures reliable precision.', 'Ultra-thin dress watch with minimalist design and Roman numerals', 145000.00, 125000.00, 35, 'Classic Watches', 'Syre Heritage', 'Quartz', 'Stainless Steel', NULL, 0, 'active', 167),

('Pilot Aviation Chronograph', 'pilot-aviation-chronograph', 'Inspired by vintage pilot watches, this chronograph features a large 44mm case for easy readability. The bi-directional rotating bezel with slide rule function allows for aviation calculations. Luminous hands and markers ensure visibility in low light conditions. Water-resistant to 100m.', 'Aviation-inspired chronograph with slide rule bezel', 225000.00, NULL, 28, 'Classic Watches', 'Syre Heritage', 'Automatic', 'Stainless Steel', NULL, 0, 'active', 145),

-- SPORTS WATCHES
('Diver Professional 300M', 'diver-professional-300m', 'Built for the depths, the Diver Professional 300M meets ISO 6425 dive watch standards. Features unidirectional rotating bezel with luminous markers, helium escape valve, and screw-down crown. The ceramic bezel insert is scratch-resistant, while the super-luminova hands and indices glow brilliantly underwater.', 'Professional dive watch with 300m water resistance and ceramic bezel', 345000.00, 295000.00, 25, 'Sports Watches', 'Syre Sport', 'Automatic', 'Titanium', NULL, 1, 'active', 234),

('Racing Tachymeter Chronograph', 'racing-tachymeter-chronograph', 'Precision timing for motorsport enthusiasts. The Racing Tachymeter features a 1/10th second chronograph, tachymeter scale for speed calculation, and motorsport-inspired design. The perforated leather racing strap and bold dial colors pay homage to classic racing heritage.', 'Motorsport chronograph with tachymeter and racing strap', 275000.00, NULL, 32, 'Sports Watches', 'Syre Sport', 'Quartz', 'Carbon Fiber', NULL, 0, 'active', 189),

-- WOMEN''S WATCHES
('Elegance Diamond Bezel', 'elegance-diamond-bezel', 'Sophistication personified, the Elegance Diamond Bezel features 36 brilliant-cut diamonds adorning the bezel. The mother-of-pearl dial with delicate hands creates a feminine aesthetic, while the Swiss quartz movement ensures precision. The satin-finished bracelet with butterfly clasp provides comfort and security.', 'Ladies diamond watch with mother-of-pearl dial and Swiss movement', 425000.00, 375000.00, 20, 'Women Watches', 'Syre Elegance', 'Quartz', 'Stainless Steel', NULL, 1, 'active', 267),

('Rose Gold Fashion Watch', 'rose-gold-fashion-watch', 'Make a statement with our Rose Gold Fashion Watch. The mesh bracelet in warm rose gold tones complements any outfit, from casual to formal. Features include a sunray dial, date function, and scratch-resistant mineral crystal. Lightweight and comfortable for all-day wear.', 'Trendy rose gold mesh bracelet watch with sunray dial', 125000.00, 105000.00, 45, 'Women Watches', 'Syre Elegance', 'Quartz', 'Rose Gold PVD', NULL, 0, 'active', 178),

-- WATCH ACCESSORIES
('Premium Watch Winder Box', 'premium-watch-winder-box', 'Keep your automatic watches running perfectly with our Premium Watch Winder Box. Features 4 winder slots with adjustable TPD settings (turns per day) and multiple rotation programs to suit different movement types. The piano lacquer finish and LED interior lighting showcase your collection beautifully.', 'Luxury 4-slot watch winder with adjustable settings and LED lighting', 85000.00, 72000.00, 30, 'Accessories', NULL, NULL, 'Wood/Leather', NULL, 0, 'active', 445),

('Leather Watch Roll (3 Slots)', 'leather-watch-roll-3-slots', 'Travel in style with our genuine leather watch roll. Handcrafted from full-grain Italian leather, this roll safely holds 3 watches with soft microfiber cushions. The snap closure keeps your timepieces secure during travel. Available in classic brown or sophisticated black.', 'Handcrafted Italian leather travel roll for 3 watches', 35000.00, NULL, 50, 'Accessories', NULL, NULL, 'Italian Leather', NULL, 0, 'active', 523),

('Watch Care Kit Complete', 'watch-care-kit-complete', 'Everything you need to maintain your watch collection. Includes microfiber cleaning cloths, specialized watch cleaning solution, spring bar tool, loupe magnifier, and soft-bristle brush. Presented in a convenient zippered case for organized storage.', 'Complete watch maintenance kit with cleaning solution and tools', 18000.00, 15000.00, 80, 'Accessories', NULL, NULL, NULL, NULL, 0, 'active', 389)

ON DUPLICATE KEY UPDATE name = name;

-- =============================================
-- SAMPLE TESTIMONIALS
-- =============================================
INSERT INTO testimonials (name, email, rating, message, status, featured) VALUES
('Chidi Okonkwo', 'chidi.o@email.com', 5, 'The Syre Pro Elite is absolutely stunning! The build quality is exceptional and the smartwatch features work flawlessly. Syre Bijouteries is my go-to for premium timepieces.', 'approved', 1),
('Adaeze Nnamdi', 'adaeze.n@email.com', 5, 'Purchased the Royal Chronograph for my husband. The craftsmanship is impeccable and delivery was fast. Outstanding customer service!', 'approved', 1),
('Emeka Adekunle', 'emeka.a@email.com', 4, 'Great selection of luxury watches at competitive prices. The Diver Professional 300M exceeded my expectations.', 'approved', 0)
ON DUPLICATE KEY UPDATE name = name;

-- =============================================
-- DEFAULT EMAIL TEMPLATES
-- =============================================
INSERT INTO email_templates (name, subject, body, template_type, status) VALUES
('Welcome Promo', 'Welcome to Syre Bijouteries - Exclusive Offer Inside! ⌚', 'Welcome to the Syre Bijouteries family!\n\nAs a special thank you for joining us, we''re offering you an exclusive discount on your first purchase.\n\nUse code: WELCOME15 for 15% off your first timepiece!\n\nThis offer is valid for the next 7 days. Don''t miss out on our premium collection of luxury watches, smartwatches, and accessories.\n\nTime waits for no one - Shop now!', 'promotional', 'active'),
('New Arrivals', 'New Timepieces Have Arrived! ✨', 'Exciting news!\n\nWe''ve just added stunning new pieces to our collection. From Swiss automatic chronographs to cutting-edge smartwatches, there''s something special waiting for you.\n\nBe among the first to discover our latest arrivals before they sell out!\n\nVisit our store today and find your perfect timepiece.', 'announcement', 'active'),
('Monthly Newsletter', 'Your Monthly Watch Care Tips & Updates 💫', 'Hello Valued Customer!\n\nHere''s your monthly dose of watch care tips and exclusive updates from Syre Bijouteries.\n\n📌 Watch Care Tip of the Month:\nAlways store your automatic watches in a watch winder or wear them regularly to keep the movement running smoothly.\n\n🛍️ What''s New:\n- New luxury automatic watches in stock\n- Limited edition smartwatch collection\n- Premium accessories restocked\n\nThank you for being part of our community of watch enthusiasts!', 'newsletter', 'active')
ON DUPLICATE KEY UPDATE name = name;

-- =============================================
-- END OF SCHEMA
-- =============================================
