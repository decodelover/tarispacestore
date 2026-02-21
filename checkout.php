<?php
/**
 * Syre Bijouteries - Checkout Page
 * Modern Tailwind CSS Design with Multi-Step Checkout
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
requireLogin();

$session_cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$redirectFromRecentCheckout = function() {
    $recentOrderId = (int)($_SESSION['checkout_last_order_id'] ?? 0);
    $recentPaymentMethod = (string)($_SESSION['checkout_last_payment_method'] ?? '');
    $recentCompletedAt = (int)($_SESSION['checkout_completed_at'] ?? 0);

    $isRecentCheckout = $recentOrderId > 0 && $recentCompletedAt > 0 && (time() - $recentCompletedAt) <= 120;

    if (!$isRecentCheckout) {
        unset($_SESSION['checkout_just_completed'], $_SESSION['checkout_last_order_id'], $_SESSION['checkout_last_payment_method'], $_SESSION['checkout_completed_at']);
        return false;
    }

    unset($_SESSION['checkout_just_completed'], $_SESSION['checkout_last_order_id'], $_SESSION['checkout_last_payment_method'], $_SESSION['checkout_completed_at']);

    if ($recentPaymentMethod === 'bank_transfer') {
        redirect(SITE_URL . '/payment.php?order_id=' . $recentOrderId);
    }

    redirect(SITE_URL . '/user/order-detail.php?id=' . $recentOrderId);
    return true;
};

if (empty($session_cart)) {
    if (!empty($_SESSION['checkout_just_completed'])) {
        $redirectFromRecentCheckout();
    }

    setMessage('error', 'Your cart is empty');
    redirect(SITE_URL . '/products.php');
}

// Build cart items with product details from database
$cart_items = [];
$subtotal = 0;

foreach ($session_cart as $product_id => $cart_data) {
    $product = getProductById($product_id);
    if ($product) {
        $quantity = is_array($cart_data) ? ($cart_data['quantity'] ?? 1) : $cart_data;
        $price = $product['sale_price'] ?? $product['price'];
        $item_total = $price * $quantity;
        $image = $product['main_image'] ?? '';
        if (!empty($image) && !filter_var($image, FILTER_VALIDATE_URL)) {
            $image = SITE_URL . '/uploads/products/' . $image;
        }
        if (empty($image)) {
            $image = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80';
        }
        $subtotal += $item_total;
        
        $cart_items[] = [
            'product_id' => $product_id,
            'product_name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'image' => $image,
            'total' => $item_total
        ];
    }
}

if (empty($cart_items)) {
    if (!empty($_SESSION['checkout_just_completed'])) {
        $redirectFromRecentCheckout();
    }

    setMessage('error', 'Your cart is empty');
    redirect(SITE_URL . '/products.php');
}

// Calculate totals
$defaultShippingFee = (float) getSetting('shipping_fee', '5000');
$freeShippingThreshold = (float) getSetting('free_shipping_threshold', '100000');
$deliveryTime = getSetting('delivery_time', '2-5 business days');
$shippingNote = getSetting('shipping_note', '');
$shipping_fee = max(0, $defaultShippingFee);

if ($freeShippingThreshold > 0 && $subtotal >= $freeShippingThreshold) {
    $shipping_fee = 0;
}

$total = $subtotal + $shipping_fee;

// Get user data
$user = getUserById($_SESSION['user_id']);

// Handle checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    $shipping_city = sanitize($_POST['shipping_city'] ?? '');
    $shipping_state = sanitize($_POST['shipping_state'] ?? '');
    $shipping_phone = sanitize($_POST['shipping_phone'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? 'bank_transfer');

    if (empty($shipping_address) || empty($shipping_city) || empty($shipping_state) || empty($shipping_phone)) {
        setMessage('error', 'Please fill in all required shipping information');
    } else {
        // Create order
        $order_id = createOrder(
            $_SESSION['user_id'],
            $cart_items,
            $shipping_address,
            $shipping_city,
            $shipping_state,
            $shipping_phone,
            $notes,
            $payment_method
        );

        if ($order_id) {
            // Clear cart
            $_SESSION['cart'] = [];
            $_SESSION['checkout_just_completed'] = true;
            $_SESSION['checkout_last_order_id'] = (int)$order_id;
            $_SESSION['checkout_last_payment_method'] = $payment_method;
            $_SESSION['checkout_completed_at'] = time();
            
            // Redirect based on payment method
            if ($payment_method === 'bank_transfer') {
                setMessage('success', 'Order placed! Please complete your payment.');
                redirect(SITE_URL . '/payment.php?order_id=' . $order_id);
            } else {
                // Pay on delivery
                setMessage('success', 'Order placed successfully! You will pay on delivery.');
                redirect(SITE_URL . '/user/order-detail.php?id=' . $order_id);
            }
        } else {
            setMessage('error', 'Error creating order. Please try again.');
        }
    }

    redirect(SITE_URL . '/checkout.php');
}

$pageTitle = 'Checkout';

// Nigerian states
$states = ['Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT', 'Gombe', 'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara'];
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Checkout Hero -->
<section class="site-hero-bg relative bg-gradient-to-br from-gray-900 via-black to-gray-900 py-16 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-10 right-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <!-- Breadcrumb -->
            <nav class="flex items-center justify-center gap-2 text-sm text-gray-400 mb-4" data-aos="fade-down">
                <a href="<?php echo SITE_URL; ?>" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <a href="<?php echo SITE_URL; ?>/cart.php" class="hover:text-gold-400 transition">Cart</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Checkout</span>
            </nav>
            
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-4" data-aos="fade-up">
                Secure <span class="text-gold-400">Checkout</span>
            </h1>
            <p class="text-gray-400 text-lg" data-aos="fade-up" data-aos-delay="100">Complete your order in just a few steps</p>
        </div>
    </div>
</section>

<!-- Progress Steps -->
<section class="bg-white border-b py-6 sticky top-16 z-40">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-center gap-4 md:gap-8">
            <div class="flex items-center gap-2 text-gold-500">
                <div class="w-8 h-8 rounded-full bg-gold-500 text-white flex items-center justify-center text-sm font-bold">
                    <i class="bi bi-check"></i>
                </div>
                <span class="text-sm font-medium hidden sm:block">Cart</span>
            </div>
            <div class="w-12 md:w-20 h-0.5 bg-gold-500"></div>
            <div class="flex items-center gap-2 text-gold-500">
                <div class="w-8 h-8 rounded-full bg-gold-500 text-white flex items-center justify-center text-sm font-bold">2</div>
                <span class="text-sm font-medium hidden sm:block">Shipping</span>
            </div>
            <div class="w-12 md:w-20 h-0.5 bg-gray-200"></div>
            <div class="flex items-center gap-2 text-gray-400">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-bold">3</div>
                <span class="text-sm font-medium hidden sm:block">Payment</span>
            </div>
        </div>
    </div>
</section>

<!-- Main Checkout Content -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <form method="POST" id="checkout-form">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Contact Information -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8" data-aos="fade-up">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gold-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-person text-gold-600 text-xl"></i>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-900">Contact Information</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed" disabled>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gold-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-truck text-gold-600 text-xl"></i>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-900">Shipping Address</h2>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">+234</span>
                                    <input type="tel" name="shipping_phone" required
                                        value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                        class="w-full pl-16 pr-4 py-3 rounded-xl border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none"
                                        placeholder="8012345678">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Street Address <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="shipping_address" required
                                    value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none"
                                    placeholder="Enter your street address">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        City <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="shipping_city" required
                                        value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none"
                                        placeholder="City">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        State <span class="text-red-500">*</span>
                                    </label>
                                    <select name="shipping_state" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none appearance-none bg-white">
                                        <option value="">Select State</option>
                                        <?php foreach ($states as $state): ?>
                                            <option value="<?php echo $state; ?>" <?php echo (($user['state'] ?? '') === $state) ? 'selected' : ''; ?>>
                                                <?php echo $state; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8" data-aos="fade-up" data-aos-delay="150">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gold-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-chat-left-text text-gold-600 text-xl"></i>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-900">Order Notes <span class="text-sm font-normal text-gray-400">(Optional)</span></h2>
                        </div>
                        
                        <textarea name="notes" rows="3"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none resize-none"
                            placeholder="Any special instructions for delivery or product requests..."></textarea>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gold-100 rounded-xl flex items-center justify-center">
                                <i class="bi bi-credit-card text-gold-600 text-xl"></i>
                            </div>
                            <h2 class="text-xl font-semibold text-gray-900">Payment Method</h2>
                        </div>
                        
                        <div class="space-y-3">
                            <label class="flex items-center gap-4 p-4 border-2 border-gold-500 rounded-xl bg-gold-50/50 cursor-pointer">
                                <input type="radio" name="payment_method" value="bank_transfer" checked class="w-5 h-5 text-gold-500 focus:ring-gold-500">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <i class="bi bi-bank text-gold-600"></i>
                                        <span class="font-medium text-gray-900">Bank Transfer</span>
                                        <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">Recommended</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Transfer to our bank account and upload proof of payment</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center gap-4 p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition">
                                <input type="radio" name="payment_method" value="pay_on_delivery" class="w-5 h-5 text-gold-500 focus:ring-gold-500">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <i class="bi bi-cash-coin text-gray-600"></i>
                                        <span class="font-medium text-gray-900">Pay on Delivery</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Pay when you receive your order (Lagos only)</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl" data-aos="fade-up" data-aos-delay="250">
                        <input type="checkbox" required id="terms" class="w-5 h-5 mt-0.5 rounded border-gray-300 text-gold-500 focus:ring-gold-500">
                        <label for="terms" class="text-sm text-gray-700 cursor-pointer">
                            I have read and agree to the 
                            <a href="<?php echo SITE_URL; ?>/terms.php" class="text-gold-600 hover:text-gold-700 font-medium">Terms of Use</a>, 
                            <a href="<?php echo SITE_URL; ?>/privacy.php" class="text-gold-600 hover:text-gold-700 font-medium">Privacy Policy</a>, and 
                            <a href="<?php echo SITE_URL; ?>/refund.php" class="text-gold-600 hover:text-gold-700 font-medium">Return Policy</a>
                        </label>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-36" data-aos="fade-left">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center gap-2">
                            <i class="bi bi-receipt text-gold-500"></i>
                            Order Summary
                        </h2>

                        <!-- Cart Items -->
                        <div class="space-y-4 mb-6 max-h-64 overflow-y-auto custom-scrollbar">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="flex gap-3 pb-4 border-b border-gray-100">
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                        <img src="<?php echo htmlspecialchars($item['image'] ?? 'assets/images/placeholder.jpg'); ?>" 
                                            alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-medium text-gray-900 text-sm truncate"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                        <p class="text-gray-500 text-xs">Qty: <?php echo $item['quantity']; ?></p>
                                        <p class="text-gold-600 font-semibold text-sm mt-1"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Totals -->
                        <div class="space-y-3 border-t border-gray-100 pt-4">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-medium"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span class="font-medium <?php echo $shipping_fee === 0 ? 'text-green-600' : ''; ?>">
                                    <?php echo $shipping_fee === 0 ? 'FREE' : formatPrice($shipping_fee); ?>
                                </span>
                            </div>
                            <?php if ($freeShippingThreshold > 0 && $subtotal < $freeShippingThreshold): ?>
                                <div class="bg-amber-50 text-amber-700 text-xs p-3 rounded-lg">
                                    <i class="bi bi-info-circle mr-1"></i>
                                    Add <?php echo formatPrice($freeShippingThreshold - $subtotal); ?> more for FREE shipping!
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($shippingNote)): ?>
                                <div class="bg-slate-50 text-slate-600 text-xs p-3 rounded-lg">
                                    <i class="bi bi-truck mr-1"></i>
                                    <?php echo htmlspecialchars($shippingNote); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($deliveryTime)): ?>
                                <div class="text-xs text-gray-500">
                                    Estimated delivery: <span class="font-medium text-gray-700"><?php echo htmlspecialchars($deliveryTime); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-gold-600"><?php echo formatPrice($total); ?></span>
                        </div>

                        <!-- Place Order Button -->
                        <button type="submit" 
                            class="w-full mt-6 py-4 px-6 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="bi bi-shield-check text-lg"></i>
                            Place Order
                        </button>

                        <!-- Security Badge -->
                        <div class="flex items-center justify-center gap-2 mt-4 text-gray-500 text-sm">
                            <i class="bi bi-lock-fill text-green-600"></i>
                            <span>Secure checkout - SSL encrypted</span>
                        </div>

                        <!-- Trust Badges -->
                        <div class="flex items-center justify-center gap-4 mt-6 pt-4 border-t border-gray-100">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" class="h-6 opacity-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa" class="h-6 opacity-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" class="h-6 opacity-50">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Reassurance Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center" data-aos="fade-up">
                <div class="w-14 h-14 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-shield-check text-gold-600 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-1">Secure Payment</h4>
                <p class="text-gray-500 text-sm">100% secure checkout</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-14 h-14 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-truck text-gold-600 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-1">Fast Delivery</h4>
                <p class="text-gray-500 text-sm"><?php echo htmlspecialchars($deliveryTime); ?></p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="150">
                <div class="w-14 h-14 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-arrow-counterclockwise text-gold-600 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-1">Easy Returns</h4>
                <p class="text-gray-500 text-sm">7-day return policy</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-14 h-14 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-headset text-gold-600 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-1">24/7 Support</h4>
                <p class="text-gray-500 text-sm">We're here to help</p>
            </div>
        </div>
    </div>
</section>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #D4AF37;
    border-radius: 10px;
}
</style>

<script>
const checkoutForm = document.getElementById('checkout-form');
if (checkoutForm) {
    checkoutForm.addEventListener('submit', function() {
        const submitButton = this.querySelector('button[type="submit"]');
        if (!submitButton || submitButton.disabled) {
            return;
        }

        submitButton.disabled = true;
        submitButton.classList.add('opacity-70', 'cursor-not-allowed');
        submitButton.innerHTML = '<i class="bi bi-hourglass-split text-lg"></i> Processing Order...';
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

