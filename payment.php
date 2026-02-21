<?php
/**
 * Syre Bijouteries - Payment Page
 * Bank Transfer / Mobile Payment Gateway
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
requireLogin();

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id) {
    setMessage('error', 'Invalid order');
    redirect(SITE_URL . '/user/orders.php');
}

// Get order details
$order = getOrderDetails($order_id);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    setMessage('error', 'Order not found');
    redirect(SITE_URL . '/user/orders.php');
}

// Check if already paid
if ($order['payment_status'] === 'confirmed') {
    setMessage('info', 'This order has already been paid');
    redirect(SITE_URL . '/user/order-detail.php?id=' . $order_id);
}

// Handle payment proof upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_proof'])) {
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['payment_proof'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowed_types)) {
            setMessage('error', 'Invalid file type. Please upload an image (JPG, PNG, GIF) or PDF');
        } elseif ($file['size'] > $max_size) {
            setMessage('error', 'File too large. Maximum size is 5MB');
        } else {
            // Create upload directory if not exists
            $upload_dir = __DIR__ . '/uploads/payment-proofs/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'payment_' . $order['order_number'] . '_' . time() . '.' . $extension;
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Update order with payment proof
                $conn->query("UPDATE orders SET payment_proof = '$filename', payment_status = 'pending', updated_at = NOW() WHERE id = $order_id");
                
                // Create notification for user
                $notif_title = "Payment Proof Uploaded";
                $notif_message = "Your payment proof for Order #{$order['order_number']} has been uploaded and is awaiting verification.";
                $conn->query("INSERT INTO user_notifications (user_id, type, title, message, link) VALUES ({$_SESSION['user_id']}, 'order', '$notif_title', '$notif_message', 'user/order-detail.php?id=$order_id')");
                
                setMessage('success', 'Payment proof uploaded successfully! We will verify your payment within 24 hours.');
                redirect(SITE_URL . '/user/order-detail.php?id=' . $order_id);
            } else {
                setMessage('error', 'Failed to upload file. Please try again.');
            }
        }
    } else {
        setMessage('error', 'Please select a file to upload');
    }
    
    redirect(SITE_URL . '/payment.php?order_id=' . $order_id);
}

$siteName = getSiteDisplayName(SITE_NAME);
$sitePhone = getSetting('site_phone', '+2348000000000');
$sitePhoneHref = formatPhoneLink($sitePhone);
$supportWhatsApp = getSetting('social_whatsapp', $sitePhone);
$supportWhatsAppLink = formatWhatsAppLink($supportWhatsApp);
$paymentInstructions = getSetting('payment_instructions', '');

// Bank details from admin settings
$bank_accounts = [];
$bankName = trim((string) getSetting('bank_name', ''));
$accountName = trim((string) getSetting('bank_account_name', ''));
$accountNumber = trim((string) getSetting('bank_account_number', ''));

if ($bankName !== '' && $accountName !== '' && $accountNumber !== '') {
    $bank_accounts[] = [
        'bank_name' => $bankName,
        'account_name' => $accountName,
        'account_number' => $accountNumber
    ];
}

if (empty($bank_accounts)) {
    $bank_accounts[] = [
        'bank_name' => 'First Bank',
        'account_name' => $siteName . ' Ltd',
        'account_number' => '1234567890'
    ];
}

$pageTitle = 'Complete Payment - Order #' . $order['order_number'];
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Payment Hero -->
<section class="site-hero-bg relative bg-gradient-to-br from-gray-900 via-black to-gray-900 py-12 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-10 right-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gold-500/20 rounded-full text-gold-400 text-sm mb-4" data-aos="fade-down">
                <i class="bi bi-shield-lock"></i>
                <span>Secure Payment</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-playfair font-bold text-white mb-2" data-aos="fade-up">
                Complete Your <span class="text-gold-400">Payment</span>
            </h1>
            <p class="text-gray-400" data-aos="fade-up" data-aos-delay="100">
                Order #<?php echo htmlspecialchars($order['order_number']); ?>
            </p>
        </div>
    </div>
</section>

<!-- Progress Steps -->
<section class="bg-white border-b py-4 sticky top-16 z-40">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-center gap-3 md:gap-6">
            <div class="flex items-center gap-2 text-green-500">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">
                    <i class="bi bi-check"></i>
                </div>
                <span class="text-sm font-medium hidden sm:block">Cart</span>
            </div>
            <div class="w-8 md:w-16 h-0.5 bg-green-500"></div>
            <div class="flex items-center gap-2 text-green-500">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">
                    <i class="bi bi-check"></i>
                </div>
                <span class="text-sm font-medium hidden sm:block">Shipping</span>
            </div>
            <div class="w-8 md:w-16 h-0.5 bg-gold-500"></div>
            <div class="flex items-center gap-2 text-gold-500">
                <div class="w-8 h-8 rounded-full bg-gold-500 text-white flex items-center justify-center text-sm font-bold">3</div>
                <span class="text-sm font-medium hidden sm:block">Payment</span>
            </div>
        </div>
    </div>
</section>

<!-- Payment Content -->
<section class="py-8 md:py-12 bg-gray-50 min-h-[60vh]">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
                
                <!-- Payment Instructions - Left Side -->
                <div class="lg:col-span-3 space-y-6">
                    
                    <!-- Amount to Pay -->
                    <div class="bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl p-6 text-white shadow-xl shadow-gold-500/20" data-aos="fade-up">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gold-100">Amount to Pay</span>
                            <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                                <?php echo $order['payment_status'] === 'pending' && $order['payment_proof'] ? 'Awaiting Verification' : 'Pending Payment'; ?>
                            </span>
                        </div>
                        <div class="text-4xl md:text-5xl font-bold mb-2">
                            <?php echo formatPrice($order['grand_total']); ?>
                        </div>
                        <div class="text-gold-100 text-sm">
                            <span>Subtotal: <?php echo formatPrice($order['total_amount']); ?></span>
                            <span class="mx-2">•</span>
                            <span>Shipping: <?php echo $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'FREE'; ?></span>
                        </div>
                    </div>

                    <!-- Payment Instructions -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="bi bi-info-circle text-gold-500"></i>
                                How to Pay
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-gold-600 font-bold">1</span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Choose a Bank Account</h4>
                                        <p class="text-gray-500 text-sm mt-1">Select any of our bank accounts below to make your transfer</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-gold-600 font-bold">2</span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Make the Transfer</h4>
                                        <p class="text-gray-500 text-sm mt-1">Transfer the exact amount of <strong class="text-gold-600"><?php echo formatPrice($order['grand_total']); ?></strong> to the account</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-gold-600 font-bold">3</span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Upload Payment Proof</h4>
                                        <p class="text-gray-500 text-sm mt-1">Take a screenshot of your transfer receipt and upload it below</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="bi bi-check-lg text-green-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Wait for Confirmation</h4>
                                        <p class="text-gray-500 text-sm mt-1">We'll verify your payment within 1-2 hours during business hours</p>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($paymentInstructions)): ?>
                                <div class="mt-5 p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                                    <p class="font-semibold text-slate-900 mb-1">Additional payment instruction</p>
                                    <p><?php echo nl2br(htmlspecialchars($paymentInstructions)); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Bank Account Details -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="150">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="bi bi-bank text-gold-500"></i>
                                Bank Account Details
                            </h2>
                        </div>
                        <div class="p-4 md:p-6">
                            <div class="grid gap-4">
                                <?php foreach ($bank_accounts as $index => $bank): ?>
                                <div class="border-2 border-gray-100 hover:border-gold-200 rounded-xl p-4 transition-all group">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-3">
                                                <div class="w-10 h-10 bg-gradient-to-br from-gold-500 to-gold-400 rounded-lg flex items-center justify-center">
                                                    <i class="bi bi-bank text-white"></i>
                                                </div>
                                                <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($bank['bank_name']); ?></span>
                                            </div>
                                            
                                            <div class="space-y-2">
                                                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-3">
                                                    <div>
                                                        <p class="text-xs text-gray-500 uppercase tracking-wider">Account Number</p>
                                                        <p class="text-lg font-mono font-bold text-gray-900" id="acc-<?php echo $index; ?>"><?php echo htmlspecialchars($bank['account_number']); ?></p>
                                                    </div>
                                                    <button onclick='copyToClipboard(<?php echo json_encode((string) $bank["account_number"]); ?>, this)' 
                                                            class="p-2 hover:bg-gold-100 rounded-lg transition-colors text-gray-400 hover:text-gold-600"
                                                            title="Copy Account Number">
                                                        <i class="bi bi-copy text-lg"></i>
                                                    </button>
                                                </div>
                                                
                                                <div class="bg-gray-50 rounded-lg px-4 py-3">
                                                    <p class="text-xs text-gray-500 uppercase tracking-wider">Account Name</p>
                                                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($bank['account_name']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Important Notice -->
                            <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                <div class="flex gap-3">
                                    <i class="bi bi-exclamation-triangle text-amber-500 text-xl flex-shrink-0"></i>
                                    <div class="text-sm">
                                        <p class="font-semibold text-amber-800 mb-1">Important Notice</p>
                                        <ul class="text-amber-700 space-y-1">
                                            <li>• Transfer the <strong>exact amount</strong> shown above</li>
                                            <li>• Use your order number <strong><?php echo $order['order_number']; ?></strong> as payment reference</li>
                                            <li>• Payment must be made within <strong>24 hours</strong> to avoid order cancellation</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Payment Proof -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="bi bi-cloud-upload text-gold-500"></i>
                                Upload Payment Proof
                            </h2>
                        </div>
                        <div class="p-6">
                            <?php if ($order['payment_proof']): ?>
                                <div class="text-center py-6">
                                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="bi bi-check-circle text-green-500 text-4xl"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Payment Proof Uploaded!</h3>
                                    <p class="text-gray-500 mb-4">Your payment is being verified. We'll notify you once confirmed.</p>
                                    <a href="<?php echo SITE_URL; ?>/uploads/payment-proofs/<?php echo $order['payment_proof']; ?>" 
                                       target="_blank"
                                       class="inline-flex items-center gap-2 text-gold-600 hover:text-gold-700 font-medium">
                                        <i class="bi bi-eye"></i> View Uploaded Proof
                                    </a>
                                </div>
                            <?php else: ?>
                                <form method="POST" enctype="multipart/form-data" id="upload-form">
                                    <input type="hidden" name="upload_proof" value="1">
                                    
                                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-gold-400 transition-colors" 
                                         id="drop-zone">
                                        <div class="w-16 h-16 bg-gold-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="bi bi-cloud-arrow-up text-gold-500 text-3xl"></i>
                                        </div>
                                        <h4 class="font-medium text-gray-900 mb-2">Drop your file here or click to browse</h4>
                                        <p class="text-gray-500 text-sm mb-4">Supports: JPG, PNG, GIF, PDF (Max 5MB)</p>
                                        
                                        <input type="file" name="payment_proof" id="payment-proof" accept="image/*,.pdf" class="hidden" required>
                                        
                                        <label for="payment-proof" 
                                               class="inline-flex items-center gap-2 px-6 py-3 bg-gold-500 text-white rounded-xl font-medium hover:bg-gold-600 transition cursor-pointer">
                                            <i class="bi bi-folder2-open"></i>
                                            Choose File
                                        </label>
                                        
                                        <div id="file-preview" class="mt-4 hidden">
                                            <div class="inline-flex items-center gap-3 bg-gray-50 px-4 py-2 rounded-lg">
                                                <i class="bi bi-file-earmark-image text-gold-500 text-xl"></i>
                                                <span id="file-name" class="text-sm text-gray-700"></span>
                                                <button type="button" onclick="clearFile()" class="text-red-500 hover:text-red-700">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" id="submit-btn"
                                            class="w-full mt-6 py-4 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                            disabled>
                                        <i class="bi bi-upload"></i>
                                        Upload & Confirm Payment
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Order Summary - Right Side -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-36" data-aos="fade-left">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="bi bi-receipt text-gold-500"></i>
                            Order Summary
                        </h3>
                        
                        <!-- Order Info -->
                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Order Number</span>
                                <span class="font-medium text-gray-900"><?php echo $order['order_number']; ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Order Date</span>
                                <span class="font-medium text-gray-900"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Payment Status</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium 
                                    <?php 
                                    if ($order['payment_status'] === 'confirmed') echo 'bg-green-100 text-green-700';
                                    elseif ($order['payment_proof']) echo 'bg-yellow-100 text-yellow-700';
                                    else echo 'bg-red-100 text-red-700';
                                    ?>">
                                    <?php 
                                    if ($order['payment_status'] === 'confirmed') echo 'Paid';
                                    elseif ($order['payment_proof']) echo 'Awaiting Verification';
                                    else echo 'Unpaid';
                                    ?>
                                </span>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="space-y-3 mb-6 pb-6 border-b border-gray-100 max-h-48 overflow-y-auto">
                            <?php 
                            $items = getOrderItems($order_id);
                            foreach ($items as $item): 
                            ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-box text-gray-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate"><?php echo htmlspecialchars($item['product_name']); ?></p>
                                    <p class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
                                </div>
                                <span class="text-sm font-medium text-gray-900"><?php echo formatPrice($item['subtotal']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Totals -->
                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="text-gray-900"><?php echo formatPrice($order['total_amount']); ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Shipping</span>
                                <span class="text-gray-900"><?php echo $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'FREE'; ?></span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-gold-600"><?php echo formatPrice($order['grand_total']); ?></span>
                        </div>

                        <!-- Shipping Info -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <i class="bi bi-truck text-gold-500"></i>
                                Shipping Address
                            </h4>
                            <div class="text-sm text-gray-600">
                                <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                                <p><?php echo htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_state']); ?></p>
                                <p class="mt-1">
                                    <i class="bi bi-telephone text-xs mr-1"></i>
                                    <?php echo htmlspecialchars($order['shipping_phone']); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Need Help -->
                        <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                            <p class="text-sm text-gray-600 mb-2">
                                <i class="bi bi-question-circle text-gold-500 mr-1"></i>
                                Need help with your payment?
                            </p>
                            <div class="flex flex-col gap-2">
                                <a href="<?php echo htmlspecialchars($supportWhatsAppLink . '?text=' . rawurlencode('Hello, I need help with my order ' . $order['order_number'])); ?>" 
                                   target="_blank"
                                   class="flex items-center gap-2 text-sm text-green-600 hover:text-green-700 font-medium">
                                    <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                                </a>
                                <a href="tel:<?php echo htmlspecialchars($sitePhoneHref); ?>" class="flex items-center gap-2 text-sm text-gold-600 hover:text-gold-700 font-medium">
                                    <i class="bi bi-telephone"></i> Call Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Copy to clipboard function
function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(() => {
        const icon = button.querySelector('i');
        icon.classList.remove('bi-copy');
        icon.classList.add('bi-check-lg');
        button.classList.add('text-green-600');
        
        setTimeout(() => {
            icon.classList.remove('bi-check-lg');
            icon.classList.add('bi-copy');
            button.classList.remove('text-green-600');
        }, 2000);
    });
}

// File upload handling
const fileInput = document.getElementById('payment-proof');
const filePreview = document.getElementById('file-preview');
const fileName = document.getElementById('file-name');
const submitBtn = document.getElementById('submit-btn');
const dropZone = document.getElementById('drop-zone');

if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            fileName.textContent = this.files[0].name;
            filePreview.classList.remove('hidden');
            submitBtn.disabled = false;
        }
    });
    
    // Drag and drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropZone.classList.add('border-gold-400', 'bg-gold-50');
    }
    
    function unhighlight() {
        dropZone.classList.remove('border-gold-400', 'bg-gold-50');
    }
    
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        
        if (files && files[0]) {
            fileName.textContent = files[0].name;
            filePreview.classList.remove('hidden');
            submitBtn.disabled = false;
        }
    }
}

function clearFile() {
    fileInput.value = '';
    filePreview.classList.add('hidden');
    submitBtn.disabled = true;
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

