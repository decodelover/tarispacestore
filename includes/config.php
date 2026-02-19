<?php
/**
 * Syre Bijouteries - Configuration File
 * Database and Application Settings
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change in production
define('DB_PASS', ''); // Change in production
define('DB_NAME', 'syre_bijouteries');

// Site Configuration
define('SITE_NAME', 'Syre Bijouteries');
define('SITE_URL', 'http://localhost/hairProject'); // Change in production
define('ADMIN_EMAIL', 'admin@syrebijouteries.com');

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);

// Color Scheme (for email templates and dynamic styling)
define('PRIMARY_GOLD', '#D4AF37'); // Classic gold
define('SECONDARY_GOLD', '#FFD700'); // Bright gold
define('WHITE', '#FFFFFF');
define('BLACK', '#000000');

// Currency Symbol
define('CURRENCY', '₦');

// Create Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// =============================================
// HELPER FUNCTIONS
// =============================================

function sanitize($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

// =============================================
// CSRF PROTECTION FUNCTIONS
// =============================================

/**
 * Generate a CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get the CSRF token input field HTML
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token = null) {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? '';
    }
    
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Validate CSRF or die with error
 */
function requireCSRF() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCSRFToken()) {
            setMessage('error', 'Invalid security token. Please try again.');
            redirect($_SERVER['HTTP_REFERER'] ?? SITE_URL);
        }
    }
}

// =============================================
// USER AUTHENTICATION FUNCTIONS
// =============================================

/**
 * Check if a regular user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'customer';
}

/**
 * Get current logged in user ID
 */
function getUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Get current logged in user data
 */
function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) return null;
    
    $userId = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM users WHERE id = $userId");
    return $result->fetch_assoc();
}

/**
 * Require user login - redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login to continue";
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect(SITE_URL . '/login.php');
    }
}

// =============================================
// ADMIN AUTHENTICATION FUNCTIONS
// =============================================

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_type']);
}

/**
 * Get current admin ID
 */
function getAdminId() {
    return isAdminLoggedIn() ? $_SESSION['admin_id'] : null;
}

/**
 * Get current admin data
 */
function getCurrentAdmin() {
    global $conn;
    if (!isAdminLoggedIn()) return null;
    
    $adminId = $_SESSION['admin_id'];
    $result = $conn->query("SELECT * FROM admins WHERE id = $adminId");
    return $result->fetch_assoc();
}

/**
 * Check if current admin has specific role
 */
function hasAdminRole($role) {
    if (!isAdminLoggedIn()) return false;
    return $_SESSION['admin_role'] === $role;
}

/**
 * Check if admin is super admin
 */
function isSuperAdmin() {
    return hasAdminRole('super_admin');
}

/**
 * Require admin login - redirect to admin login if not logged in
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['error'] = "Please login to access admin panel";
        redirect(SITE_URL . '/admin/login.php');
    }
}

// =============================================
// BACKWARD COMPATIBILITY (for old code)
// =============================================

/**
 * Check if user is admin (backward compatibility)
 * This now checks admin session instead
 */
function isAdmin() {
    return isAdminLoggedIn();
}

// =============================================
// FILE UPLOAD FUNCTION
// =============================================

function uploadImage($file, $directory) {
    $target_dir = UPLOAD_DIR . $directory . '/';
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    // Generate unique filename
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $unique_name;
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
    }
    
    // Check file type
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF and WEBP allowed'];
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $unique_name, 'path' => $target_file];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file'];
    }
}

// =============================================
// MESSAGE FUNCTIONS
// =============================================

function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function getMessage($type) {
    if (isset($_SESSION[$type])) {
        $message = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $message;
    }
    return null;
}

// =============================================
// PRICE FORMATTING
// =============================================

function formatPrice($price) {
    return CURRENCY . number_format($price, 2);
}

// =============================================
// ACTIVITY LOGGING
// =============================================

/**
 * Log admin activity
 */
function logAdminActivity($conn, $adminId, $type, $description, $ipAddress = null) {
    if ($ipAddress === null) {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    }
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $stmt = $conn->prepare("INSERT INTO activity_logs (admin_id, activity_type, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $adminId, $type, $description, $ipAddress, $userAgent);
    return $stmt->execute();
}

/**
 * Backward compatibility alias
 */
function logActivity($conn, $userId, $type, $description, $ipAddress = null) {
    return logAdminActivity($conn, $userId, $type, $description, $ipAddress);
}

// =============================================
// CART INITIALIZATION
// =============================================

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =============================================
// GENERATE ORDER NUMBER
// =============================================

function generateOrderNumber() {
    return 'SB' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

// =============================================
// SITE SETTINGS HELPERS
// =============================================

function getSiteSettings($forceRefresh = false) {
    global $conn;
    static $settingsCache = null;

    if ($forceRefresh || $settingsCache === null) {
        $settingsCache = [];
        $result = @$conn->query("SELECT setting_key, setting_value FROM site_settings");

        if ($result instanceof mysqli_result) {
            while ($row = $result->fetch_assoc()) {
                $settingsCache[$row['setting_key']] = $row['setting_value'];
            }
        }
    }

    return $settingsCache;
}

function getSetting($key, $default = '') {
    $settings = getSiteSettings();

    if (array_key_exists($key, $settings) && $settings[$key] !== null && $settings[$key] !== '') {
        return $settings[$key];
    }

    return $default;
}

function formatPhoneLink($phone) {
    $cleaned = preg_replace('/[^0-9+]/', '', (string) $phone);
    return $cleaned ?: '';
}

function formatWhatsAppLink($phone) {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if ($digits === '') {
        return 'https://wa.me/';
    }

    if (substr($digits, 0, 1) === '0') {
        $digits = '234' . substr($digits, 1);
    }

    return 'https://wa.me/' . $digits;
}

function getSiteDisplayName($default = SITE_NAME) {
    $name = trim((string) getSetting('site_name', $default));
    return $name !== '' ? $name : $default;
}

function getSiteNameParts($default = SITE_NAME) {
    $name = getSiteDisplayName($default);
    $parts = preg_split('/\s+/', $name, 2);

    return [
        $parts[0] ?? $name,
        $parts[1] ?? ''
    ];
}
?>
