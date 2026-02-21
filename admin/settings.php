<?php
/**
 * Admin Site Settings - Syre Bijouteries
 */
$pageTitle = 'Settings';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Get all settings
$settingsResult = $conn->query("SELECT * FROM site_settings");
$settings = [];
while ($row = $settingsResult->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : 'general';

    if ($action === 'email_test') {
        $testEmail = trim($_POST['test_email'] ?? '');

        if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            setMessage('error', 'Enter a valid test email address.');
            redirect("settings.php#email");
        }

        require_once __DIR__ . '/../includes/mailer.php';
        $sent = sendCustomEmail(
            $testEmail,
            'Admin',
            'SMTP Test Email',
            "This is a test email from " . getSiteDisplayName(SITE_NAME) . ".\n\nIf you received this, your SMTP settings are working."
        );

        if ($sent) {
            setMessage('success', 'Test email sent successfully to ' . $testEmail);
        } else {
            $mailError = getMailerLastError();
            setMessage('error', 'Test email failed. ' . ($mailError ?: 'Please verify SMTP settings.'));
        }

        redirect("settings.php#email");
    }
    
    // Process settings
    $settingsToUpdate = [];
    
    switch ($action) {
        case 'general':
            $settingsToUpdate = [
                'site_name' => $_POST['site_name'] ?? '',
                'site_tagline' => $_POST['site_tagline'] ?? '',
                'site_email' => $_POST['site_email'] ?? '',
                'site_phone' => $_POST['site_phone'] ?? '',
                'site_address' => $_POST['site_address'] ?? '',
                'site_description' => $_POST['site_description'] ?? '',
            ];
            break;
            
        case 'social':
            $settingsToUpdate = [
                'social_facebook' => $_POST['social_facebook'] ?? '',
                'social_instagram' => $_POST['social_instagram'] ?? '',
                'social_twitter' => $_POST['social_twitter'] ?? '',
                'social_whatsapp' => $_POST['social_whatsapp'] ?? '',
                'social_tiktok' => $_POST['social_tiktok'] ?? '',
                'social_youtube' => $_POST['social_youtube'] ?? '',
            ];
            break;
            
        case 'shipping':
            $settingsToUpdate = [
                'shipping_fee' => $_POST['shipping_fee'] ?? '0',
                'free_shipping_threshold' => $_POST['free_shipping_threshold'] ?? '0',
                'shipping_note' => $_POST['shipping_note'] ?? '',
                'delivery_time' => $_POST['delivery_time'] ?? '',
            ];
            break;
            
        case 'payment':
            $settingsToUpdate = [
                'bank_name' => $_POST['bank_name'] ?? '',
                'bank_account_name' => $_POST['bank_account_name'] ?? '',
                'bank_account_number' => $_POST['bank_account_number'] ?? '',
                'payment_instructions' => $_POST['payment_instructions'] ?? '',
            ];
            break;

        case 'email':
            $smtpSecure = strtolower(trim($_POST['smtp_secure'] ?? 'tls'));
            if (!in_array($smtpSecure, ['none', 'ssl', 'tls', 'starttls'], true)) {
                $smtpSecure = 'tls';
            }

            $settingsToUpdate = [
                'smtp_host' => trim($_POST['smtp_host'] ?? ''),
                'smtp_port' => trim($_POST['smtp_port'] ?? '587'),
                'smtp_secure' => $smtpSecure,
                'smtp_username' => trim($_POST['smtp_username'] ?? ''),
                'mail_from_email' => trim($_POST['mail_from_email'] ?? ''),
                'mail_from_name' => trim($_POST['mail_from_name'] ?? ''),
                'mail_reply_to_email' => trim($_POST['mail_reply_to_email'] ?? ''),
                'mail_reply_to_name' => trim($_POST['mail_reply_to_name'] ?? ''),
            ];

            $smtpPassword = trim($_POST['smtp_password'] ?? '');
            if ($smtpPassword !== '') {
                $settingsToUpdate['smtp_password'] = $smtpPassword;
            }
            break;
            
        case 'homepage':
            $settingsToUpdate = [
                'hero_title' => $_POST['hero_title'] ?? '',
                'hero_subtitle' => $_POST['hero_subtitle'] ?? '',
                'about_title' => $_POST['about_title'] ?? '',
                'about_text' => $_POST['about_text'] ?? '',
            ];
            
            // Handle hero image upload
            if (!empty($_FILES['hero_image']['name'])) {
                $uploadResult = uploadImage($_FILES['hero_image'], 'site');
                if ($uploadResult['success']) {
                    $settingsToUpdate['hero_image'] = $uploadResult['filename'];
                }
            }
            
            // Handle about image upload
            if (!empty($_FILES['about_image']['name'])) {
                $uploadResult = uploadImage($_FILES['about_image'], 'site');
                if ($uploadResult['success']) {
                    $settingsToUpdate['about_image'] = $uploadResult['filename'];
                }
            }
            break;
    }
    
    // Update or insert settings
    foreach ($settingsToUpdate as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
                               ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
    }
    
    setMessage('success', 'Settings updated successfully!');
    redirect("settings.php#$action");
}

// Define setting tabs
$tabs = [
    'general' => ['icon' => 'gear', 'label' => 'General'],
    'social' => ['icon' => 'share', 'label' => 'Social Media'],
    'shipping' => ['icon' => 'truck', 'label' => 'Shipping'],
    'payment' => ['icon' => 'credit-card', 'label' => 'Payment'],
    'email' => ['icon' => 'envelope', 'label' => 'Email'],
    'homepage' => ['icon' => 'house', 'label' => 'Homepage'],
];

require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Site Settings</h1>
    <p class="text-gray-500">Manage your website configuration</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Sidebar Navigation -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <nav class="space-y-1">
                <?php foreach ($tabs as $key => $tab): ?>
                    <a href="#<?php echo $key; ?>" 
                       class="settings-nav flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition"
                       data-section="<?php echo $key; ?>">
                        <i class="bi bi-<?php echo $tab['icon']; ?>"></i>
                        <span><?php echo $tab['label']; ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
    
    <!-- Settings Content -->
    <div class="lg:col-span-3 space-y-6">
        
        <!-- General Settings -->
        <section id="general" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-gear text-gold-500"></i> General Settings
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="general">
                <div class="grid gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                        <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? "Syre Bijouteries"); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                        <input type="text" name="site_tagline" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Your premium jewelry and accessories destination">
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="site_email" value="<?php echo htmlspecialchars($settings['site_email'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="contact@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" name="site_phone" value="<?php echo htmlspecialchars($settings['site_phone'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="+1 234 567 8900">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="site_address" rows="2"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                  placeholder="45 Victoria Island, Lagos, Nigeria"><?php echo htmlspecialchars($settings['site_address'] ?? ''); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Site Description (SEO)</label>
                        <textarea name="site_description" rows="3"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                  placeholder="A brief description of your store for search engines..."><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </section>
        
        <!-- Social Media -->
        <section id="social" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-share text-gold-500"></i> Social Media Links
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="social">
                <div class="grid gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-blue-100 text-blue-600 rounded-xl">
                            <i class="bi bi-facebook text-xl"></i>
                        </div>
                        <input type="url" name="social_facebook" value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://facebook.com/yourpage">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-pink-100 text-pink-600 rounded-xl">
                            <i class="bi bi-instagram text-xl"></i>
                        </div>
                        <input type="url" name="social_instagram" value="<?php echo htmlspecialchars($settings['social_instagram'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://instagram.com/yourprofile">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-sky-100 text-sky-600 rounded-xl">
                            <i class="bi bi-twitter-x text-xl"></i>
                        </div>
                        <input type="url" name="social_twitter" value="<?php echo htmlspecialchars($settings['social_twitter'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://twitter.com/yourhandle">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-green-100 text-green-600 rounded-xl">
                            <i class="bi bi-whatsapp text-xl"></i>
                        </div>
                        <input type="tel" name="social_whatsapp" value="<?php echo htmlspecialchars($settings['social_whatsapp'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="+1234567890">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-gray-800 text-white rounded-xl">
                            <i class="bi bi-tiktok text-xl"></i>
                        </div>
                        <input type="url" name="social_tiktok" value="<?php echo htmlspecialchars($settings['social_tiktok'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://tiktok.com/@yourprofile">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-red-100 text-red-600 rounded-xl">
                            <i class="bi bi-youtube text-xl"></i>
                        </div>
                        <input type="url" name="social_youtube" value="<?php echo htmlspecialchars($settings['social_youtube'] ?? ''); ?>"
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://youtube.com/c/yourchannel">
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </section>
        
        <!-- Shipping -->
        <section id="shipping" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-truck text-gold-500"></i> Shipping Settings
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="shipping">
                <div class="grid gap-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Shipping Fee (<?php echo CURRENCY; ?>)</label>
                            <input type="number" name="shipping_fee" step="0.01" value="<?php echo htmlspecialchars($settings['shipping_fee'] ?? '0'); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Free Shipping Threshold (<?php echo CURRENCY; ?>)</label>
                            <input type="number" name="free_shipping_threshold" step="0.01" value="<?php echo htmlspecialchars($settings['free_shipping_threshold'] ?? '0'); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="0 = no free shipping">
                            <p class="text-xs text-gray-500 mt-1">Orders above this amount get free shipping. Set to 0 to disable.</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estimated Delivery Time</label>
                        <input type="text" name="delivery_time" value="<?php echo htmlspecialchars($settings['delivery_time'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="3-5 business days">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Shipping Note</label>
                        <textarea name="shipping_note" rows="3"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                  placeholder="Additional shipping information shown to customers..."><?php echo htmlspecialchars($settings['shipping_note'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </section>
        
        <!-- Payment -->
        <section id="payment" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-credit-card text-gold-500"></i> Payment Settings
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="payment">
                <div class="grid gap-4">
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                        <div class="flex gap-3">
                            <i class="bi bi-info-circle text-amber-600 text-lg"></i>
                            <div>
                                <p class="text-sm text-amber-800 font-medium">Bank Transfer Details</p>
                                <p class="text-sm text-amber-700 mt-1">These details will be shown to customers when they choose bank transfer payment.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
                        <input type="text" name="bank_name" value="<?php echo htmlspecialchars($settings['bank_name'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="e.g., First National Bank">
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Account Name</label>
                            <input type="text" name="bank_account_name" value="<?php echo htmlspecialchars($settings['bank_account_name'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="Syre Bijouteries Ltd">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
                            <input type="text" name="bank_account_number" value="<?php echo htmlspecialchars($settings['bank_account_number'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="1234567890">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Instructions</label>
                        <textarea name="payment_instructions" rows="4"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                  placeholder="Additional payment instructions..."><?php echo htmlspecialchars($settings['payment_instructions'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </section>

        <!-- Email -->
        <section id="email" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-envelope text-gold-500"></i> Email Settings
            </h2>
            <form method="POST">
                <input type="hidden" name="action" value="email">
                <div class="grid gap-4">
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                        <div class="flex gap-3">
                            <i class="bi bi-info-circle text-amber-600 text-lg"></i>
                            <div>
                                <p class="text-sm text-amber-800 font-medium">SMTP Delivery Configuration</p>
                                <p class="text-sm text-amber-700 mt-1">Use your provider SMTP credentials (for Gmail, use an App Password).</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SMTP Host</label>
                            <input type="text" name="smtp_host" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? 'smtp.gmail.com'); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="smtp.gmail.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SMTP Port</label>
                            <input type="number" name="smtp_port" value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="587">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Security</label>
                            <select name="smtp_secure" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                                <?php $smtpSecure = strtolower($settings['smtp_secure'] ?? 'tls'); ?>
                                <option value="tls" <?php echo $smtpSecure === 'tls' || $smtpSecure === 'starttls' ? 'selected' : ''; ?>>TLS / STARTTLS</option>
                                <option value="ssl" <?php echo $smtpSecure === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                <option value="none" <?php echo $smtpSecure === 'none' ? 'selected' : ''; ?>>None</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SMTP Username</label>
                            <input type="text" name="smtp_username" value="<?php echo htmlspecialchars($settings['smtp_username'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">SMTP Password</label>
                        <input type="password" name="smtp_password"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Leave blank to keep existing password">
                        <p class="text-xs text-gray-500 mt-1">For security, existing password is not shown.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">From Email</label>
                            <input type="email" name="mail_from_email" value="<?php echo htmlspecialchars($settings['mail_from_email'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="noreply@yourdomain.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">From Name</label>
                            <input type="text" name="mail_from_name" value="<?php echo htmlspecialchars($settings['mail_from_name'] ?? SITE_NAME); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="Syre Bijouteries">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Reply-To Email (Optional)</label>
                            <input type="email" name="mail_reply_to_email" value="<?php echo htmlspecialchars($settings['mail_reply_to_email'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="support@yourdomain.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Reply-To Name (Optional)</label>
                            <input type="text" name="mail_reply_to_name" value="<?php echo htmlspecialchars($settings['mail_reply_to_name'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="Support Team">
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <h3 class="text-md font-semibold text-gray-700 mb-3">Send Test Email</h3>
                <form method="POST" class="flex flex-col md:flex-row gap-3">
                    <input type="hidden" name="action" value="email_test">
                    <input type="email" name="test_email" required
                           class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                           placeholder="recipient@example.com">
                    <button type="submit" class="px-6 py-3 bg-gray-900 text-white rounded-xl hover:bg-black transition">
                        <i class="bi bi-send"></i> Send Test
                    </button>
                </form>
            </div>
        </section>
        
        <!-- Homepage -->
        <section id="homepage" class="settings-section bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-house text-gold-500"></i> Homepage Content
            </h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="homepage">
                
                <!-- Hero Section -->
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b">Hero Section</h3>
                    <div class="grid gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Title</label>
                            <input type="text" name="hero_title" value="<?php echo htmlspecialchars($settings['hero_title'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="Welcome to Syre Bijouteries">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Subtitle</label>
                            <textarea name="hero_subtitle" rows="2"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                      placeholder="Your tagline or welcome message..."><?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Background Image</label>
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-gold-400 transition cursor-pointer"
                                 onclick="document.getElementById('heroImage').click()">
                                <?php if (!empty($settings['hero_image'])): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/site/<?php echo $settings['hero_image']; ?>" 
                                         class="max-h-32 mx-auto mb-2 rounded-lg" id="heroPreview">
                                <?php else: ?>
                                    <div id="heroPreview" class="hidden">
                                        <img class="max-h-32 mx-auto mb-2 rounded-lg">
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <i class="bi bi-cloud-upload text-2xl text-gray-400"></i>
                                    <p class="text-sm text-gray-500 mt-1">Click to upload (Recommended: 1920x1080px)</p>
                                </div>
                                <input type="file" name="hero_image" id="heroImage" accept="image/*" class="hidden" onchange="previewImage(this, 'heroPreview')">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- About Section -->
                <div class="mb-6">
                    <h3 class="text-md font-semibold text-gray-700 mb-3 pb-2 border-b">About Section</h3>
                    <div class="grid gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Title</label>
                            <input type="text" name="about_title" value="<?php echo htmlspecialchars($settings['about_title'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="About Syre Bijouteries">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Text</label>
                            <textarea name="about_text" rows="5"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                      placeholder="Tell your story..."><?php echo htmlspecialchars($settings['about_text'] ?? ''); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Image</label>
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-gold-400 transition cursor-pointer"
                                 onclick="document.getElementById('aboutImage').click()">
                                <?php if (!empty($settings['about_image'])): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/site/<?php echo $settings['about_image']; ?>" 
                                         class="max-h-32 mx-auto mb-2 rounded-lg" id="aboutPreview">
                                <?php else: ?>
                                    <div id="aboutPreview" class="hidden">
                                        <img class="max-h-32 mx-auto mb-2 rounded-lg">
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <i class="bi bi-cloud-upload text-2xl text-gray-400"></i>
                                    <p class="text-sm text-gray-500 mt-1">Click to upload</p>
                                </div>
                                <input type="file" name="about_image" id="aboutImage" accept="image/*" class="hidden" onchange="previewImage(this, 'aboutPreview')">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                </div>
            </form>
        </section>
        
    </div>
</div>

<script>
// Navigation highlighting
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.settings-nav');
    const sections = document.querySelectorAll('.settings-section');
    
    function updateActiveNav() {
        const hash = window.location.hash.slice(1) || 'general';
        navLinks.forEach(link => {
            link.classList.remove('bg-gold-50', 'text-gold-600', 'font-medium');
            if (link.dataset.section === hash) {
                link.classList.add('bg-gold-50', 'text-gold-600', 'font-medium');
            }
        });
    }
    
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(updateActiveNav, 50);
        });
    });
    
    updateActiveNav();
});

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.classList.remove('hidden');
                preview.querySelector('img').src = e.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

