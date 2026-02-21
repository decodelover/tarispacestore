<?php
/**
 * Syre Bijouteries - PHPMailer Configuration
 * Handles all email sending functionality
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

// Ensure app config/settings helpers are available.
if (!defined('SITE_URL')) {
    require_once __DIR__ . '/config.php';
}

// Mail defaults (overridden by site_settings values if present).
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
}
if (!defined('SMTP_USERNAME')) {
    define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');
}
if (!defined('SMTP_PASSWORD')) {
    define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');
}
if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 587));
}
if (!defined('SMTP_SECURE')) {
    define('SMTP_SECURE', getenv('SMTP_SECURE') ?: 'tls');
}
if (!defined('MAIL_FROM_EMAIL')) {
    define('MAIL_FROM_EMAIL', getenv('MAIL_FROM_EMAIL') ?: SMTP_USERNAME);
}
if (!defined('MAIL_FROM_NAME')) {
    define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: SITE_NAME);
}

function getMailerSettings() {
    $secure = strtolower(trim((string)getSetting('smtp_secure', SMTP_SECURE)));
    if (!in_array($secure, ['ssl', 'tls', 'starttls', 'none'], true)) {
        $secure = 'tls';
    }

    $port = (int)getSetting('smtp_port', (string)SMTP_PORT);
    if ($port <= 0) {
        $port = $secure === 'ssl' ? 465 : 587;
    }

    $host = trim((string)getSetting('smtp_host', SMTP_HOST));
    $username = trim((string)getSetting('smtp_username', SMTP_USERNAME));
    $password = (string)getSetting('smtp_password', SMTP_PASSWORD);
    $fromEmail = trim((string)getSetting('mail_from_email', MAIL_FROM_EMAIL));
    $fromName = trim((string)getSetting('mail_from_name', MAIL_FROM_NAME));

    if ($fromEmail === '') {
        $fromEmail = $username;
    }
    if ($fromName === '') {
        $fromName = getSiteDisplayName(SITE_NAME);
    }

    return [
        'host' => $host,
        'port' => $port,
        'secure' => $secure,
        'username' => $username,
        'password' => $password,
        'from_email' => $fromEmail,
        'from_name' => $fromName,
        'reply_to_email' => trim((string)getSetting('mail_reply_to_email', '')),
        'reply_to_name' => trim((string)getSetting('mail_reply_to_name', '')),
    ];
}

function setMailerLastError($message) {
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['mailer_last_error'] = (string)$message;
    }
    error_log('Email Error: ' . $message);
}

function clearMailerLastError() {
    if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['mailer_last_error'])) {
        unset($_SESSION['mailer_last_error']);
    }
}

function getMailerLastError() {
    return $_SESSION['mailer_last_error'] ?? '';
}

function handleMailerException(Exception $e) {
    setMailerLastError($e->getMessage());
    return false;
}

/**
 * Create and configure PHPMailer instance
 */
function createMailer() {
    clearMailerLastError();
    $mail = new PHPMailer(true);
    $settings = getMailerSettings();

    if ($settings['host'] === '' || $settings['username'] === '' || $settings['password'] === '' || $settings['from_email'] === '') {
        throw new Exception('SMTP settings are incomplete. Configure Email settings in Admin > Settings.');
    }
    
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $settings['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $settings['username'];
    $mail->Password   = $settings['password'];
    $mail->Port       = $settings['port'];
    $mail->SMTPDebug  = SMTP::DEBUG_OFF;
    $mail->Timeout    = 20;

    if ($settings['secure'] === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($settings['secure'] === 'tls' || $settings['secure'] === 'starttls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPAutoTLS = false;
        $mail->SMTPSecure = false;
    }
    
    // Default sender
    $mail->setFrom($settings['from_email'], $settings['from_name']);
    if ($settings['reply_to_email'] !== '') {
        $mail->addReplyTo($settings['reply_to_email'], $settings['reply_to_name'] ?: $settings['from_name']);
    }
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    
    return $mail;
}

/**
 * Get email template base layout
 */
function getEmailTemplate($content, $title = "Syre Bijouteries") {
    $siteUrl = SITE_URL;
    $year = date('Y');
    
    return "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>{$title}</title>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
            .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
            .email-header { background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%); padding: 30px; text-align: center; }
            .email-header h1 { color: #ffffff; margin: 0; font-size: 28px; text-shadow: 1px 1px 2px rgba(0,0,0,0.2); }
            .email-header .logo { font-family: Georgia, serif; font-size: 32px; font-weight: bold; color: #fff; }
            .email-body { padding: 40px 30px; color: #333333; line-height: 1.6; }
            .email-body h2 { color: #D4AF37; margin-top: 0; }
            .email-footer { background-color: #1a1a1a; padding: 30px; text-align: center; color: #888888; font-size: 12px; }
            .email-footer a { color: #D4AF37; text-decoration: none; }
            .btn { display: inline-block; padding: 14px 30px; background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%); color: #ffffff !important; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
            .btn:hover { background: linear-gradient(135deg, #C4A030 0%, #E6C200 100%); }
            .code-box { background-color: #f8f8f8; border: 2px dashed #D4AF37; padding: 20px; text-align: center; margin: 20px 0; border-radius: 10px; }
            .code-box .code { font-size: 36px; font-weight: bold; color: #D4AF37; letter-spacing: 8px; font-family: 'Courier New', monospace; }
            .order-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .order-table th, .order-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
            .order-table th { background-color: #f8f8f8; color: #333; font-weight: 600; }
            .total-row { font-weight: bold; background-color: #fff9e6; }
            .social-links { margin: 20px 0; }
            .social-links a { display: inline-block; margin: 0 10px; color: #D4AF37; }
            .divider { height: 1px; background: linear-gradient(90deg, transparent, #D4AF37, transparent); margin: 30px 0; }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='email-header'>
                <div class='logo'>Syre<span style='color:#1a1a1a;'>Bijouteries</span></div>
                <p style='color:#fff; margin:10px 0 0 0; font-size:14px;'>Premium Jewelry and Accessories</p>
            </div>
            <div class='email-body'>
                {$content}
            </div>
            <div class='email-footer'>
                <div class='social-links'>
                    <a href='#'>Facebook</a> | 
                    <a href='#'>Instagram</a> | 
                    <a href='#'>Twitter</a>
                </div>
                <p>&copy; {$year} Syre Bijouteries. All rights reserved.</p>
                <p>
                    <a href='{$siteUrl}'>Visit our website</a> | 
                    <a href='{$siteUrl}/contact.php'>Contact Us</a>
                </p>
                <p style='margin-top:15px; color:#666;'>
                    This email was sent from Syre Bijouteries.<br>
                    If you didn't request this email, please ignore it.
                </p>
            </div>
        </div>
    </body>
    </html>";
}

/**
 * Send email verification code
 */
function sendVerificationEmail($email, $firstName, $code) {
    try {
        $mail = createMailer();
        $mail->addAddress($email, $firstName);
        $mail->Subject = "Verify Your Email - Syre Bijouteries";
        
        $content = "
            <h2>Welcome to Syre Bijouteries, {$firstName}! ⌚</h2>
            <p>Thank you for creating an account with us. To complete your registration and start shopping for premium jewelry and accessories, please verify your email address.</p>
            
            <div class='code-box'>
                <p style='margin:0 0 10px 0; color:#666;'>Your Verification Code:</p>
                <div class='code'>{$code}</div>
                <p style='margin:10px 0 0 0; color:#888; font-size:12px;'>This code expires in 30 minutes</p>
            </div>
            
            <p>Enter this code on the verification page to activate your account.</p>
            
            <div class='divider'></div>
            
            <p style='color:#888; font-size:13px;'>If you didn't create an account with Syre Bijouteries, please ignore this email or contact our support team if you have concerns.</p>
        ";
        
        $mail->Body = getEmailTemplate($content, 'Verify Your Email');
        $mail->AltBody = "Your verification code is: {$code}. This code expires in 30 minutes.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Send welcome email after verification
 */
function sendWelcomeEmail($email, $firstName) {
    try {
        $mail = createMailer();
        $mail->addAddress($email, $firstName);
        $mail->Subject = "Welcome to Syre Bijouteries! 🎉";
        
        $siteUrl = SITE_URL;
        
        $content = "
            <h2>Welcome to the Syre Bijouteries Family! 🎉</h2>
            <p>Dear {$firstName},</p>
            <p>Your email has been verified and your account is now fully activated! We're thrilled to have you as part of our community of style enthusiasts.</p>
            
            <div style='background: linear-gradient(135deg, #fff9e6 0%, #fff5d6 100%); padding: 25px; border-radius: 10px; margin: 25px 0;'>
                <h3 style='color:#D4AF37; margin-top:0;'>⌚ What's Next?</h3>
                <ul style='margin:0; padding-left:20px;'>
                    <li style='margin-bottom:10px;'>Browse our <strong>premium collection</strong> of watches, rings, earrings, glasses, and chains</li>
                    <li style='margin-bottom:10px;'>Save your <strong>favorite items</strong> to your wishlist</li>
                    <li style='margin-bottom:10px;'>Enjoy <strong>exclusive offers</strong> for registered members</li>
                    <li style='margin-bottom:10px;'>Track your orders from your <strong>personal dashboard</strong></li>
                </ul>
            </div>
            
            <div style='text-align:center;'>
                <a href='{$siteUrl}/products.php' class='btn'>Start Shopping</a>
            </div>
            
            <div class='divider'></div>
            
            <p style='text-align:center; color:#666;'>
                Need help? Our customer support team is always here for you!<br>
                <a href='{$siteUrl}/contact.php' style='color:#D4AF37;'>Contact Support</a>
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, 'Welcome to Syre Bijouteries');
        $mail->AltBody = "Welcome to Syre Bijouteries, {$firstName}! Your account is now active. Start shopping at: " . SITE_URL;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Send order confirmation email
 */
function sendOrderConfirmationEmail($email, $firstName, $orderData) {
    try {
        $mail = createMailer();
        $mail->addAddress($email, $firstName);
        $mail->Subject = "Order Confirmed #{$orderData['order_number']} - Syre Bijouteries";
        
        $siteUrl = SITE_URL;
        
        // Build order items table
        $itemsHtml = '';
        foreach ($orderData['items'] as $item) {
            $itemsHtml .= "
                <tr>
                    <td>{$item['product_name']}</td>
                    <td style='text-align:center;'>{$item['quantity']}</td>
                    <td style='text-align:right;'>₦" . number_format($item['product_price'], 2) . "</td>
                    <td style='text-align:right;'>₦" . number_format($item['subtotal'], 2) . "</td>
                </tr>
            ";
        }
        
        $content = "
            <h2>Thank You for Your Order! 🛍️</h2>
            <p>Dear {$firstName},</p>
            <p>Great news! We've received your order and it's being processed. Here are the details:</p>
            
            <div style='background-color:#f8f8f8; padding:20px; border-radius:10px; margin:20px 0;'>
                <table style='width:100%;'>
                    <tr>
                        <td><strong>Order Number:</strong></td>
                        <td style='text-align:right; color:#D4AF37; font-weight:bold;'>#{$orderData['order_number']}</td>
                    </tr>
                    <tr>
                        <td><strong>Order Date:</strong></td>
                        <td style='text-align:right;'>" . date('F j, Y', strtotime($orderData['created_at'])) . "</td>
                    </tr>
                    <tr>
                        <td><strong>Payment Method:</strong></td>
                        <td style='text-align:right;'>" . ucwords(str_replace('_', ' ', $orderData['payment_method'])) . "</td>
                    </tr>
                </table>
            </div>
            
            <h3 style='color:#333;'>Order Items</h3>
            <table class='order-table'>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style='text-align:center;'>Qty</th>
                        <th style='text-align:right;'>Price</th>
                        <th style='text-align:right;'>Total</th>
                    </tr>
                </thead>
                <tbody>
                    {$itemsHtml}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan='3' style='text-align:right;'><strong>Subtotal:</strong></td>
                        <td style='text-align:right;'>₦" . number_format($orderData['total_amount'], 2) . "</td>
                    </tr>
                    <tr>
                        <td colspan='3' style='text-align:right;'><strong>Shipping:</strong></td>
                        <td style='text-align:right;'>₦" . number_format($orderData['shipping_fee'], 2) . "</td>
                    </tr>
                    <tr class='total-row'>
                        <td colspan='3' style='text-align:right;'><strong>Grand Total:</strong></td>
                        <td style='text-align:right; color:#D4AF37; font-size:18px;'>₦" . number_format($orderData['grand_total'], 2) . "</td>
                    </tr>
                </tfoot>
            </table>
            
            <h3 style='color:#333;'>Shipping Address</h3>
            <div style='background-color:#f8f8f8; padding:15px; border-radius:8px;'>
                <p style='margin:0;'>
                    {$orderData['shipping_address']}<br>
                    {$orderData['shipping_city']}, {$orderData['shipping_state']}<br>
                    Phone: {$orderData['shipping_phone']}
                </p>
            </div>
            
            <div style='text-align:center; margin-top:30px;'>
                <a href='{$siteUrl}/user/order-detail.php?id={$orderData['id']}' class='btn'>View Order Details</a>
            </div>
            
            <div class='divider'></div>
            
            <p style='color:#666; font-size:13px;'>
                <strong>What's Next?</strong><br>
                • We'll process your order and prepare it for shipping<br>
                • You'll receive an email when your order ships<br>
                • Track your order status in your dashboard
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, 'Order Confirmation');
        $mail->AltBody = "Order #{$orderData['order_number']} confirmed. Total: ₦" . number_format($orderData['grand_total'], 2);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Send order status update email
 */
function sendOrderStatusEmail($email, $firstName, $orderNumber, $newStatus) {
    try {
        $mail = createMailer();
        $mail->addAddress($email, $firstName);
        
        $statusMessages = [
            'processing' => [
                'subject' => "Your Order is Being Processed! 📦",
                'icon' => '📦',
                'message' => "Great news! Your order <strong>#{$orderNumber}</strong> is now being processed. Our team is carefully preparing your items.",
                'color' => '#3498db'
            ],
            'shipped' => [
                'subject' => "Your Order Has Been Shipped! 🚚",
                'icon' => '🚚',
                'message' => "Exciting news! Your order <strong>#{$orderNumber}</strong> has been shipped and is on its way to you!",
                'color' => '#9b59b6'
            ],
            'delivered' => [
                'subject' => "Your Order Has Been Delivered! ✅",
                'icon' => '✅',
                'message' => "Your order <strong>#{$orderNumber}</strong> has been delivered! We hope you love your new purchase.",
                'color' => '#27ae60'
            ],
            'cancelled' => [
                'subject' => "Order Cancelled - #{$orderNumber}",
                'icon' => '❌',
                'message' => "Your order <strong>#{$orderNumber}</strong> has been cancelled. If you have any questions, please contact our support team.",
                'color' => '#e74c3c'
            ]
        ];
        
        $status = $statusMessages[$newStatus] ?? [
            'subject' => "Order Update - #{$orderNumber}",
            'icon' => '📋',
            'message' => "Your order <strong>#{$orderNumber}</strong> status has been updated to: " . ucfirst($newStatus),
            'color' => '#D4AF37'
        ];
        
        $mail->Subject = $status['subject'] . " - Syre Bijouteries";
        
        $siteUrl = SITE_URL;
        
        $content = "
            <div style='text-align:center; margin-bottom:30px;'>
                <span style='font-size:60px;'>{$status['icon']}</span>
            </div>
            
            <h2 style='text-align:center; color:{$status['color']};'>Order Status Update</h2>
            
            <p>Dear {$firstName},</p>
            <p>{$status['message']}</p>
            
            <div style='text-align:center; margin:30px 0;'>
                <a href='{$siteUrl}/user/orders.php' class='btn'>Track Your Order</a>
            </div>
            
            <div class='divider'></div>
            
            <p style='text-align:center; color:#888; font-size:13px;'>
                Questions about your order? <a href='{$siteUrl}/contact.php' style='color:#D4AF37;'>Contact our support team</a>
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, 'Order Update');
        $mail->AltBody = "Your order #{$orderNumber} status: {$newStatus}";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Send custom email from admin to user
 */
function sendCustomEmail($toEmail, $toName, $subject, $message, $templateType = 'general') {
    try {
        $mail = createMailer();
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = $subject . " - Syre Bijouteries";
        
        // Process message - convert new lines to HTML breaks
        $processedMessage = nl2br(htmlspecialchars($message));
        
        $content = "
            <h2>{$subject}</h2>
            <p>Dear {$toName},</p>
            <div style='margin:20px 0;'>
                {$processedMessage}
            </div>
            <div class='divider'></div>
            <p style='color:#888; font-size:13px;'>
                This message was sent from Syre Bijouteries Admin.<br>
                If you have any questions, feel free to reply to this email.
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, $subject);
        $mail->AltBody = strip_tags($message);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Send promotional/newsletter email
 */
function sendPromoEmail($toEmail, $toName, $subject, $promoContent, $ctaLink = '', $ctaText = 'Shop Now') {
    try {
        $mail = createMailer();
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = $subject;
        
        $siteUrl = SITE_URL;
        $ctaButton = '';
        
        if (!empty($ctaLink)) {
            $ctaButton = "<div style='text-align:center; margin:30px 0;'>
                <a href='{$ctaLink}' class='btn'>{$ctaText}</a>
            </div>";
        }
        
        $content = "
            <p>Dear {$toName},</p>
            <div style='margin:20px 0;'>
                {$promoContent}
            </div>
            {$ctaButton}
            <div class='divider'></div>
            <p style='text-align:center; color:#888; font-size:12px;'>
                You're receiving this email because you're a valued customer of Syre Bijouteries.<br>
                <a href='{$siteUrl}/unsubscribe.php?email={$toEmail}' style='color:#888;'>Unsubscribe</a>
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, $subject);
        $mail->AltBody = strip_tags($promoContent);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}

/**
 * Generate 6-digit verification code
 */
function generateVerificationCode() {
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Save verification code to database
 */
function saveVerificationCode($userId, $email, $code) {
    global $conn;
    
    // Delete any existing codes for this user
    $stmt = $conn->prepare("DELETE FROM email_verification_codes WHERE user_id = ? OR email = ?");
    $stmt->bind_param("is", $userId, $email);
    $stmt->execute();
    
    // Insert new code (expires in 30 minutes)
    $expiresAt = date('Y-m-d H:i:s', strtotime('+30 minutes'));
    $stmt = $conn->prepare("INSERT INTO email_verification_codes (user_id, email, code, expires_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $email, $code, $expiresAt);
    
    return $stmt->execute();
}

/**
 * Verify email code
 */
function verifyEmailCode($email, $code) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT user_id FROM email_verification_codes WHERE email = ? AND code = ? AND expires_at > NOW() AND used = 0");
    $stmt->bind_param("ss", $email, $code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userId = $row['user_id'];
        
        // Mark code as used
        $stmt = $conn->prepare("UPDATE email_verification_codes SET used = 1 WHERE email = ? AND code = ?");
        $stmt->bind_param("ss", $email, $code);
        $stmt->execute();
        
        // Mark user as verified
        $stmt = $conn->prepare("UPDATE users SET email_verified = 1 WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        return $userId;
    }
    
    return false;
}

/**
 * Resend verification code
 */
function resendVerificationCode($email) {
    global $conn;
    
    // Check if user exists and is not verified
    $stmt = $conn->prepare("SELECT id, first_name FROM users WHERE email = ? AND email_verified = 0");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $code = generateVerificationCode();
        
        if (saveVerificationCode($user['id'], $email, $code)) {
            return sendVerificationEmail($email, $user['first_name'], $code);
        }
    }
    
    return false;
}

/**
 * Send password reset email
 */
function sendPasswordResetEmail($email, $firstName, $resetLink) {
    try {
        $mail = createMailer();
        
        $mail->addAddress($email, $firstName);
        $mail->Subject = 'Reset Your Password - Syre Bijouteries';
        
        $content = "
            <div style='text-align: center; margin-bottom: 30px;'>
                <div style='width: 80px; height: 80px; background: linear-gradient(135deg, #D4AF37, #C5A028); border-radius: 20px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;'>
                    <span style='color: white; font-size: 40px;'>🔐</span>
                </div>
                <h2 style='color: #1a1a1a; font-size: 28px; margin: 0;'>Password Reset Request</h2>
            </div>
            
            <p style='color: #333; font-size: 16px; line-height: 1.6;'>Hello <strong>{$firstName}</strong>,</p>
            
            <p style='color: #666; font-size: 15px; line-height: 1.6;'>
                We received a request to reset the password for your Syre Bijouteries account. 
                Click the button below to create a new password:
            </p>
            
            <div style='text-align: center; margin: 35px 0;'>
                <a href='{$resetLink}' style='display: inline-block; background: linear-gradient(135deg, #D4AF37, #C5A028); color: #ffffff; text-decoration: none; padding: 16px 40px; border-radius: 50px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);'>
                    Reset Password
                </a>
            </div>
            
            <div style='background: #FFF9E6; border-left: 4px solid #D4AF37; padding: 15px 20px; margin: 25px 0; border-radius: 0 8px 8px 0;'>
                <p style='color: #856404; font-size: 14px; margin: 0;'>
                    <strong>⏰ This link expires in 1 hour.</strong><br>
                    If you didn't request this password reset, please ignore this email or contact our support team.
                </p>
            </div>
            
            <p style='color: #666; font-size: 14px; line-height: 1.6;'>
                If the button doesn't work, copy and paste this link into your browser:<br>
                <a href='{$resetLink}' style='color: #D4AF37; word-break: break-all;'>{$resetLink}</a>
            </p>
        ";
        
        $mail->Body = getEmailTemplate($content, 'Reset Your Password');
        $mail->AltBody = "Hello {$firstName},\n\nWe received a request to reset your password. Visit this link to create a new password: {$resetLink}\n\nThis link expires in 1 hour.\n\nIf you didn't request this, please ignore this email.\n\nSyre Bijouteries";
        
        return $mail->send();
    } catch (Exception $e) {
        return handleMailerException($e);
    }
}
