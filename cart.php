<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Product placeholder images by category
$productImages = [
    'smart watches' => [
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=400&q=80',
        'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=400&q=80',
        'https://images.unsplash.com/photo-1617043786394-f977fa12eddf?w=400&q=80',
        'https://images.unsplash.com/photo-1434494878577-86c23bcb06b9?w=400&q=80'
    ],
    'luxury watches' => [
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80',
        'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=400&q=80',
        'https://images.unsplash.com/photo-1548171915-e79a380a2a4b?w=400&q=80',
        'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?w=400&q=80'
    ],
    'classic watches' => [
        'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&q=80',
        'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=400&q=80',
        'https://images.unsplash.com/photo-1509048191080-d2984bad6ae5?w=400&q=80'
    ],
    'sports watches' => [
        'https://images.unsplash.com/photo-1539874754764-5a96559165b0?w=400&q=80',
        'https://images.unsplash.com/photo-1594576722512-582bcd46fba3?w=400&q=80',
        'https://images.unsplash.com/photo-1606744824163-985d376605aa?w=400&q=80'
    ],
    'women watches' => [
        'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&q=80',
        'https://images.unsplash.com/photo-1548169874-53e85f753f1e?w=400&q=80',
        'https://images.unsplash.com/photo-1549972574-8e3e1ed6a347?w=400&q=80'
    ],
    'accessories' => [
        'https://images.unsplash.com/photo-1608042314453-ae338d80c427?w=400&q=80',
        'https://images.unsplash.com/photo-1628526876786-e3043e39db67?w=400&q=80',
        'https://images.unsplash.com/photo-1606760227091-3dd870d97f1d?w=400&q=80'
    ],
    'default' => [
        'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80',
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=400&q=80'
    ]
];

// Helper function to get product image
function getProductImage($product, $productImages) {
    // First check if the product has a main_image set
    if (!empty($product['main_image'])) {
        // Check if it's a URL or a local file
        if (filter_var($product['main_image'], FILTER_VALIDATE_URL)) {
            return $product['main_image'];
        } else {
            return SITE_URL . '/uploads/products/' . $product['main_image'];
        }
    }
    
    // Fallback to placeholder images
    $category = strtolower($product['category'] ?? 'default');
    $images = $productImages[$category] ?? $productImages['default'];
    $index = $product['id'] % count($images);
    return $images[$index];
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update') {
        $productId = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity > 0 && $quantity <= 10) {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
            $_SESSION['success'] = 'Cart updated successfully!';
        } elseif ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
            $_SESSION['success'] = 'Item removed from cart!';
        }
    }
    
    if ($action === 'remove') {
        $productId = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$productId]);
        $_SESSION['success'] = 'Item removed from cart!';
    }
    
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        $_SESSION['success'] = 'Cart cleared!';
    }
    
    header('Location: cart.php');
    exit;
}

// Get cart items with product details
$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $types = str_repeat('i', count($productIds));
    
    $query = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$productIds);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']]['quantity'];
        $unitPrice = (!empty($product['sale_price']) && $product['sale_price'] < $product['price'])
            ? (float) $product['sale_price']
            : (float) $product['price'];
        $itemTotal = $unitPrice * $quantity;
        $subtotal += $itemTotal;
        
        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'total' => $itemTotal,
            'unit_price' => $unitPrice
        ];
    }
}

$shippingFeeSetting = (float) getSetting('shipping_fee', '5000');
$freeShippingThreshold = (float) getSetting('free_shipping_threshold', '100000');
$shipping = max(0, $shippingFeeSetting);
if ($freeShippingThreshold > 0 && $subtotal >= $freeShippingThreshold) {
    $shipping = 0;
}
$total = $subtotal + $shipping;

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-black to-gray-800 py-16 overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center" data-aos="fade-up">
            <nav class="flex justify-center items-center gap-2 text-sm mb-6 text-gray-400">
                <a href="index.php" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Shopping Cart</span>
            </nav>
            
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-4">
                Your <span class="gradient-text">Cart</span>
            </h1>
            <p class="text-gray-400">
                <?php echo count($cartItems); ?> item(s) in your cart
            </p>
        </div>
    </div>
</section>

<!-- Cart Content -->
<section class="py-12 bg-gray-50 min-h-[60vh]">
    <div class="container mx-auto px-4">
        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart -->
            <div class="max-w-lg mx-auto text-center py-16" data-aos="fade-up">
                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="bi bi-cart-x text-6xl text-gray-300"></i>
                </div>
                <h2 class="text-2xl font-playfair font-bold text-gray-800 mb-4">Your Cart is Empty</h2>
                <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet. Start shopping and discover our amazing products!</p>
                <a href="products.php" class="inline-flex items-center gap-2 px-8 py-4 bg-gold-500 text-white rounded-full font-semibold hover:bg-gold-600 transition btn-glow">
                    <i class="bi bi-shop"></i> Start Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="flex-1" data-aos="fade-right">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                            <h2 class="text-xl font-playfair font-bold">Shopping Cart</h2>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" onclick="return confirm('Are you sure you want to clear your cart?')" 
                                        class="text-sm text-red-500 hover:text-red-600 flex items-center gap-1">
                                    <i class="bi bi-trash"></i> Clear All
                                </button>
                            </form>
                        </div>
                        
                        <!-- Cart Items List -->
                        <div class="divide-y divide-gray-100">
                            <?php foreach ($cartItems as $item): ?>
                            <div class="p-4 sm:p-6 hover:bg-gray-50 transition">
                                <!-- Mobile Layout -->
                                <div class="flex gap-4">
                                    <!-- Product Image -->
                                    <div class="w-20 h-20 sm:w-32 sm:h-32 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0 img-zoom">
                                        <img src="<?php echo getProductImage($item['product'], $productImages); ?>" 
                                             alt="<?php echo htmlspecialchars($item['product']['name']); ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-start gap-2">
                                            <div class="min-w-0">
                                                <span class="text-xs text-gold-500 font-semibold uppercase tracking-wider">
                                                    <?php echo $item['product']['category'] ?? 'Watch'; ?>
                                                </span>
                                                <h3 class="font-playfair font-semibold text-sm sm:text-lg text-gray-900 mt-1 truncate">
                                                    <a href="product-detail.php?<?php echo !empty($item['product']['slug']) ? 'slug=' . urlencode($item['product']['slug']) : 'id=' . (int) $item['product']['id']; ?>" 
                                                       class="hover:text-gold-500 transition">
                                                        <?php echo htmlspecialchars($item['product']['name']); ?>
                                                    </a>
                                                </h3>
                                                <p class="text-gold-500 font-bold text-sm sm:text-base mt-1">
                                                    <?php echo formatPrice($item['unit_price']); ?>
                                                </p>
                                            </div>
                                            
                                            <!-- Remove Button -->
                                            <form method="POST" class="flex-shrink-0">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                                <button type="submit" class="text-gray-400 hover:text-red-500 transition p-1">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                        
                                        <!-- Quantity & Total - Mobile Optimized -->
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-3">
                                            <form method="POST" class="flex items-center">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                                
                                                <div class="flex items-center border-2 border-gray-200 rounded-full overflow-hidden">
                                                    <button type="submit" name="quantity" value="<?php echo max(0, $item['quantity'] - 1); ?>"
                                                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center hover:bg-gray-100 transition text-sm">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                           min="1" max="10" 
                                                           class="w-10 sm:w-12 text-center border-x-2 border-gray-200 focus:outline-none text-sm h-8 sm:h-10"
                                                           onchange="this.form.submit()">
                                                    <button type="submit" name="quantity" value="<?php echo min(10, $item['quantity'] + 1); ?>"
                                                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center hover:bg-gray-100 transition text-sm">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                            
                                            <p class="text-base sm:text-lg font-bold text-gray-900">
                                                Total: <?php echo formatPrice($item['total']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Continue Shopping -->
                    <div class="mt-6">
                        <a href="products.php" class="inline-flex items-center gap-2 text-gold-500 hover:text-gold-600 font-medium transition">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:w-96 w-full" data-aos="fade-left">
                    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 sticky top-24">
                        <h2 class="text-lg sm:text-xl font-playfair font-bold mb-4 sm:mb-6">Order Summary</h2>
                        
                        <!-- Summary Details -->
                        <div class="space-y-3 sm:space-y-4 mb-4 sm:mb-6">
                            <div class="flex justify-between text-sm sm:text-base text-gray-600">
                                <span>Subtotal (<?php echo count($cartItems); ?> items)</span>
                                <span class="font-medium text-gray-900"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            
                            <div class="flex justify-between text-sm sm:text-base text-gray-600">
                                <span>Shipping</span>
                                <?php if ($shipping === 0): ?>
                                    <span class="font-medium text-green-500">FREE</span>
                                <?php else: ?>
                                    <span class="font-medium text-gray-900"><?php echo formatPrice($shipping); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($freeShippingThreshold > 0 && $subtotal < $freeShippingThreshold): ?>
                            <div class="p-3 sm:p-4 bg-gold-50 rounded-xl">
                                <p class="text-xs sm:text-sm text-gold-700">
                                    <i class="bi bi-info-circle mr-1"></i>
                                    Add <?php echo formatPrice($freeShippingThreshold - $subtotal); ?> more for <strong>FREE shipping!</strong>
                                </p>
                                <!-- Progress bar -->
                                <div class="mt-2 bg-gold-200 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gold-500 h-full transition-all" style="width: <?php echo min(100, ($subtotal / $freeShippingThreshold) * 100); ?>%"></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <hr class="border-gray-200">
                            
                            <div class="flex justify-between text-base sm:text-lg font-bold">
                                <span>Total</span>
                                <span class="text-gold-500"><?php echo formatPrice($total); ?></span>
                            </div>
                        </div>
                        
                        <!-- Coupon Code -->
                        <div class="mb-4 sm:mb-6">
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Coupon Code</label>
                            <div class="flex gap-2">
                                <input type="text" placeholder="Enter code" 
                                       class="flex-1 px-3 sm:px-4 py-2 sm:py-3 text-sm border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition">
                                <button class="px-3 sm:px-4 py-2 sm:py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition text-sm">
                                    Apply
                                </button>
                            </div>
                        </div>
                        
                        <!-- Checkout Button -->
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="w-full flex items-center justify-center gap-2 py-3 sm:py-4 bg-gold-500 text-white rounded-full font-semibold hover:bg-gold-600 transition btn-glow text-sm sm:text-base">
                            <i class="bi bi-lock-fill"></i> Proceed to Checkout
                        </a>
                        
                        <!-- Trust Badges -->
                        <div class="mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-100">
                            <div class="flex justify-center gap-3 sm:gap-4 text-gray-400 text-xs sm:text-sm">
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-shield-check text-green-500"></i> Secure
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="bi bi-credit-card text-blue-500"></i> Multiple Payment
                                </span>
                            </div>
                        </div>
                        
                        <!-- Accepted Payment Methods -->
                        <div class="mt-3 sm:mt-4 flex justify-center gap-3">
                            <i class="bi bi-credit-card-2-front text-xl sm:text-2xl text-gray-400"></i>
                            <i class="bi bi-bank text-xl sm:text-2xl text-gray-400"></i>
                            <i class="bi bi-phone text-xl sm:text-2xl text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Recently Viewed / Related Products -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-playfair font-bold text-gray-900">You May Also <span class="gradient-text">Like</span></h2>
            <p class="text-gray-500 mt-2">Complete your look with these popular items</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php
            $relatedProducts = $conn->query("SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY RAND() LIMIT 4")->fetch_all(MYSQLI_ASSOC);
            foreach ($relatedProducts as $index => $product):
                $relatedPrice = (!empty($product['sale_price']) && $product['sale_price'] < $product['price'])
                    ? $product['sale_price']
                    : $product['price'];
            ?>
            <div class="product-card bg-white rounded-2xl overflow-hidden border border-gray-100" 
                 data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="product-image relative aspect-square bg-gray-100">
                    <img src="<?php echo getProductImage($product, $productImages); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="w-full h-full object-cover">
                    
                    <div class="product-actions">
                        <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $relatedPrice; ?>, '<?php echo getProductImage($product, $productImages); ?>')" 
                                class="action-btn" title="Add to Cart">
                            <i class="bi bi-bag-plus"></i>
                        </button>
                    </div>
                </div>
                
                <div class="p-4">
                    <h3 class="font-playfair font-semibold text-gray-900 line-clamp-1">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>
                    <p class="text-gold-500 font-bold mt-1"><?php echo formatPrice($relatedPrice); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>



