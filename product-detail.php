<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Product placeholder images by category
$productImages = [
    'smart watches' => [
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600&q=80',
        'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=600&q=80',
        'https://images.unsplash.com/photo-1617043786394-f977fa12eddf?w=600&q=80',
        'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=600&q=80'
    ],
    'luxury watches' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80',
        'https://images.unsplash.com/photo-1548169874-53e85f753f1e?w=600&q=80',
        'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=600&q=80',
        'https://images.unsplash.com/photo-1526045431048-f857369baa09?w=600&q=80'
    ],
    'classic watches' => [
        'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?w=600&q=80',
        'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600&q=80',
        'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=600&q=80'
    ],
    'sports watches' => [
        'https://images.unsplash.com/photo-1557438159-51eec7a6c9e8?w=600&q=80',
        'https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?w=600&q=80',
        'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?w=600&q=80'
    ],
    'women watches' => [
        'https://images.unsplash.com/photo-1518131672697-613becd4fab5?w=600&q=80',
        'https://images.unsplash.com/photo-1537217547330-68c66b54d2e5?w=600&q=80',
        'https://images.unsplash.com/photo-1549924231-f129b911e442?w=600&q=80'
    ],
    'accessories' => [
        'https://images.unsplash.com/photo-1590736969955-71cc94901144?w=600&q=80',
        'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?w=600&q=80',
        'https://images.unsplash.com/photo-1585123334904-845d60e97b29?w=600&q=80'
    ],
    'default' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80',
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600&q=80'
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

// Get product by ID or slug
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$productSlug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (!$productId && $productSlug === '') {
    header('Location: products.php');
    exit;
}

// Get product details
$product = null;

if ($productId > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
    $stmt->bind_param("i", $productId);
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE slug = ? AND status = 'active'");
    $stmt->bind_param("s", $productSlug);
}

$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

$productId = (int) $product['id'];

$pageTitle = $product['name'];

// Increment view count
$incrementViewsStmt = $conn->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
$incrementViewsStmt->bind_param("i", $productId);
$incrementViewsStmt->execute();

// Get related products
$category = $product['category'] ?? '';
$relatedQuery = "SELECT * FROM products WHERE category = ? AND id != ? AND status = 'active' ORDER BY RAND() LIMIT 4";
$relatedStmt = $conn->prepare($relatedQuery);
$relatedStmt->bind_param("si", $category, $productId);
$relatedStmt->execute();
$relatedProducts = $relatedStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$hasSalePrice = !empty($product['sale_price']) && (float) $product['sale_price'] < (float) $product['price'];
$displayPrice = $hasSalePrice ? (float) $product['sale_price'] : (float) $product['price'];
$stockCount = (int) ($product['stock_quantity'] ?? 0);
$isInStock = $stockCount > 0 && ($product['status'] ?? 'active') === 'active';
$maxOrderQuantity = max(1, min(10, $stockCount > 0 ? $stockCount : 1));
$freeShippingThreshold = (float) getSetting('free_shipping_threshold', '0');

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)($_POST['quantity'] ?? 1);
    $quantity = max(1, min($maxOrderQuantity, $quantity));

    if (!$isInStock) {
        $_SESSION['error'] = 'This product is currently out of stock.';
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'product_id' => $productId,
            'product_name' => $product['name'],
            'price' => $product['sale_price'] ?? $product['price'],
            'quantity' => $quantity,
            'image' => $product['main_image'] ?? ''
        ];
    }
    
    $_SESSION['success'] = 'Product added to cart!';
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<section class="bg-gray-50 py-4 border-b border-gray-100">
    <div class="container mx-auto px-4">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a href="index.php" class="hover:text-gold-500 transition">Home</a>
            <i class="bi bi-chevron-right text-xs"></i>
            <a href="products.php" class="hover:text-gold-500 transition">Shop</a>
            <?php if ($product['category']): ?>
                <i class="bi bi-chevron-right text-xs"></i>
                <a href="products.php?category=<?php echo urlencode($product['category']); ?>" class="hover:text-gold-500 transition capitalize">
                    <?php echo $product['category']; ?>
                </a>
            <?php endif; ?>
            <i class="bi bi-chevron-right text-xs"></i>
            <span class="text-gold-500"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>
    </div>
</section>

<!-- Product Details -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div class="space-y-4" data-aos="fade-right">
                <!-- Main Image -->
                <div class="relative rounded-2xl overflow-hidden bg-gray-100 aspect-square shadow-xl" id="main-image-container">
                    <img src="<?php echo getProductImage($product, $productImages); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         id="main-image"
                         class="w-full h-full object-cover">
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 space-y-2">
                        <?php if ($product['featured']): ?>
                            <span class="block px-4 py-2 bg-gradient-to-r from-gold-500 to-gold-400 text-black text-sm font-bold rounded-full">
                                <i class="bi bi-star-fill mr-1"></i> BEST SELLER
                            </span>
                        <?php endif; ?>
                        <?php if ($hasSalePrice): ?>
                            <span class="block px-4 py-2 bg-red-500 text-white text-sm font-bold rounded-full">
                                SAVE <?php echo round((($product['price'] - $product['sale_price']) / $product['price']) * 100); ?>%
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Zoom Button -->
                    <button onclick="openZoom()" class="absolute bottom-4 right-4 w-12 h-12 bg-white/90 backdrop-blur rounded-full flex items-center justify-center shadow-lg hover:bg-gold-500 hover:text-white transition">
                        <i class="bi bi-zoom-in text-xl"></i>
                    </button>
                </div>
                
                <!-- Thumbnail Images (if you have multiple images) -->
                <div class="flex gap-3">
                    <button class="w-20 h-20 rounded-lg overflow-hidden border-2 border-gold-500">
                        <img src="<?php echo getProductImage($product, $productImages); ?>" 
                             alt="Thumbnail" class="w-full h-full object-cover">
                    </button>
                </div>
            </div>
            
            <!-- Product Info -->
            <div data-aos="fade-left">
                <!-- Category -->
                <?php if ($product['category']): ?>
                    <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">
                        <?php echo $product['category']; ?>
                    </span>
                <?php endif; ?>
                
                <!-- Title -->
                <h1 class="text-3xl md:text-4xl font-playfair font-bold text-gray-900 mt-2 mb-4">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                
                <!-- Rating -->
                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center gap-1">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i <= 4 ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="text-gray-500">(24 Reviews)</span>
                    <span class="<?php echo $isInStock ? 'text-green-500' : 'text-red-500'; ?> flex items-center gap-1">
                        <i class="bi <?php echo $isInStock ? 'bi-check-circle-fill' : 'bi-x-circle-fill'; ?>"></i>
                        <?php echo $isInStock ? 'In Stock' : 'Out of Stock'; ?>
                    </span>
                </div>
                
                                <!-- Price -->
                <div class="flex items-baseline gap-4 mb-6">
                    <span class="text-4xl font-bold text-gold-500">
                        <?php echo formatPrice($displayPrice); ?>
                    </span>
                    <?php if ($hasSalePrice): ?>
                        <span class="text-xl text-gray-400 line-through">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <span class="px-3 py-1 bg-red-100 text-red-600 text-sm font-semibold rounded-full">
                            Save <?php echo formatPrice($product['price'] - $product['sale_price']); ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Description -->
                <div class="prose prose-gray mb-8">
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                </div>
                
                <!-- Product Features -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                        <span class="text-sm text-gray-600">Authentic Timepiece</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                        <span class="text-sm text-gray-600">Water Resistant</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                        <span class="text-sm text-gray-600">Precision Movement</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <i class="bi bi-check-circle-fill text-green-500 text-xl"></i>
                        <span class="text-sm text-gray-600">Premium Warranty</span>
                    </div>
                </div>
                
                <!-- Add to Cart Form -->
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="add_to_cart" value="1">
                    
                    <!-- Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                                <button type="button" onclick="decreaseQty()" class="w-12 h-12 flex items-center justify-center hover:bg-gray-100 transition" <?php echo $isInStock ? '' : 'disabled'; ?>>
                                    <i class="bi bi-dash text-xl"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $maxOrderQuantity; ?>" 
                                       class="w-16 text-center border-x-2 border-gray-200 h-12 focus:outline-none text-lg font-semibold">
                                <button type="button" onclick="increaseQty()" class="w-12 h-12 flex items-center justify-center hover:bg-gray-100 transition" <?php echo $isInStock ? '' : 'disabled'; ?>>
                                    <i class="bi bi-plus text-xl"></i>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500">
                                <i class="bi bi-info-circle"></i> Maximum <?php echo $maxOrderQuantity; ?> per order
                            </p>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" <?php echo $isInStock ? '' : 'disabled'; ?>
                                class="flex-1 flex items-center justify-center gap-3 py-4 bg-gold-500 text-white rounded-full font-semibold hover:bg-gold-600 transition btn-glow disabled:opacity-60 disabled:cursor-not-allowed">
                            <i class="bi bi-bag-plus text-xl"></i>
                            <?php echo $isInStock ? 'Add to Cart' : 'Out of Stock'; ?>
                        </button>
                        <button type="button" onclick="addToWishlist(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>')" 
                                class="w-14 h-14 border-2 border-gray-200 rounded-full flex items-center justify-center hover:border-red-500 hover:text-red-500 transition">
                            <i class="bi bi-heart text-xl"></i>
                        </button>
                        <button type="button" onclick="shareProduct()" 
                                class="w-14 h-14 border-2 border-gray-200 rounded-full flex items-center justify-center hover:border-gold-500 hover:text-gold-500 transition">
                            <i class="bi bi-share text-xl"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Delivery Info -->
                <div class="mt-8 space-y-4 p-6 bg-gray-50 rounded-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-truck text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Free Delivery</p>
                            <p class="text-sm text-gray-500">
                                <?php echo $freeShippingThreshold > 0 ? 'On orders over ' . formatPrice($freeShippingThreshold) : 'Fast nationwide delivery available'; ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-arrow-repeat text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Easy Returns</p>
                            <p class="text-sm text-gray-500">30-day return policy</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center">
                            <i class="bi bi-shield-check text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Secure Payment</p>
                            <p class="text-sm text-gray-500">100% secure checkout</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Tabs -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Tab Navigation -->
            <div class="flex border-b border-gray-200">
                <button onclick="showTab('description')" id="tab-description" 
                        class="tab-btn flex-1 py-4 px-6 text-center font-semibold border-b-2 border-gold-500 text-gold-500">
                    Description
                </button>
                <button onclick="showTab('details')" id="tab-details" 
                        class="tab-btn flex-1 py-4 px-6 text-center font-semibold border-b-2 border-transparent text-gray-500 hover:text-gold-500">
                    Product Details
                </button>
                <button onclick="showTab('reviews')" id="tab-reviews" 
                        class="tab-btn flex-1 py-4 px-6 text-center font-semibold border-b-2 border-transparent text-gray-500 hover:text-gold-500">
                    Reviews (24)
                </button>
            </div>
            
            <!-- Tab Content -->
            <div class="p-8">
                <!-- Description Tab -->
                <div id="content-description" class="tab-content">
                    <h3 class="text-2xl font-playfair font-bold text-gray-900 mb-4">Product Description</h3>
                    <div class="prose prose-gray max-w-none">
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        
                        <h4 class="text-xl font-semibold mt-6 mb-3">Why Choose This Timepiece?</h4>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check-circle-fill text-gold-500 mt-1"></i>
                                <span>100% authentic with certificate of authenticity</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check-circle-fill text-gold-500 mt-1"></i>
                                <span>Premium craftsmanship with precision movement</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check-circle-fill text-gold-500 mt-1"></i>
                                <span>Scratch-resistant sapphire crystal glass</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check-circle-fill text-gold-500 mt-1"></i>
                                <span>Water resistant with manufacturer warranty included</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Details Tab -->
                <div id="content-details" class="tab-content hidden">
                    <h3 class="text-2xl font-playfair font-bold text-gray-900 mb-4">Product Specifications</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Material</span>
                                <span class="font-medium">Premium Stainless Steel</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Movement</span>
                                <span class="font-medium">Automatic/Quartz</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Crystal</span>
                                <span class="font-medium">Sapphire Glass</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Category</span>
                                <span class="font-medium capitalize"><?php echo $product['category'] ?? 'Watch'; ?></span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Water Resistance</span>
                                <span class="font-medium text-green-500">Yes (50m)</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Shock Resistant</span>
                                <span class="font-medium text-green-500">Yes</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Warranty</span>
                                <span class="font-medium">2 Years</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500">Origin</span>
                                <span class="font-medium">Swiss/Japanese</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviews Tab -->
                <div id="content-reviews" class="tab-content hidden">
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Reviews Summary -->
                        <div class="lg:w-72 flex-shrink-0">
                            <div class="text-center p-6 bg-gray-50 rounded-2xl">
                                <p class="text-5xl font-bold text-gray-900 mb-2">4.8</p>
                                <div class="flex justify-center gap-1 mb-2">
                                    <?php for($i = 0; $i < 5; $i++): ?>
                                        <i class="bi bi-star-fill text-yellow-400"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="text-gray-500">Based on 24 reviews</p>
                            </div>
                            
                            <div class="mt-6 space-y-2">
                                <?php for($stars = 5; $stars >= 1; $stars--): ?>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm w-8"><?php echo $stars; ?> <i class="bi bi-star-fill text-yellow-400 text-xs"></i></span>
                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                        <div class="bg-yellow-400 rounded-full h-2" style="width: <?php echo rand(10, 90); ?>%"></div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <!-- Reviews List -->
                        <div class="flex-1 space-y-6">
                            <!-- Sample Review -->
                            <div class="p-6 bg-gray-50 rounded-xl">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold">C</div>
                                        <div>
                                            <p class="font-semibold">Chioma A.</p>
                                            <div class="flex gap-1">
                                                <?php for($i = 0; $i < 5; $i++): ?>
                                                    <i class="bi bi-star-fill text-yellow-400 text-sm"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-400">2 days ago</span>
                                </div>
                                <p class="text-gray-600">Amazing quality! The watch is so elegant and looks exactly like the pictures. I've gotten so many compliments. Will definitely order again!</p>
                            </div>
                            
                            <div class="p-6 bg-gray-50 rounded-xl">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold">N</div>
                                        <div>
                                            <p class="font-semibold">Ngozi O.</p>
                                            <div class="flex gap-1">
                                                <?php for($i = 0; $i < 5; $i++): ?>
                                                    <i class="bi bi-star-fill <?php echo $i < 4 ? 'text-yellow-400' : 'text-gray-300'; ?> text-sm"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-sm text-gray-400">1 week ago</span>
                                </div>
                                <p class="text-gray-600">Great product, fast shipping. The customer service was very helpful when I had questions about installation.</p>
                            </div>
                            
                            <a href="testimonial.php" class="inline-flex items-center gap-2 text-gold-500 font-medium hover:text-gold-600 transition">
                                View All Reviews <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-10">
            <div>
                <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Similar Items</span>
                <h2 class="text-3xl font-playfair font-bold text-gray-900 mt-2">Related Products</h2>
            </div>
            <a href="products.php?category=<?php echo urlencode($category); ?>" class="text-gold-500 font-medium hover:text-gold-600 transition flex items-center gap-2">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($relatedProducts as $index => $related): ?>
            <?php
            $relatedPrice = (!empty($related['sale_price']) && $related['sale_price'] < $related['price'])
                ? $related['sale_price']
                : $related['price'];
            ?>
            <div class="product-card bg-white rounded-2xl overflow-hidden border border-gray-100" 
                 data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="product-image relative aspect-square bg-gray-100">
                    <img src="<?php echo getProductImage($related, $productImages); ?>" 
                         alt="<?php echo htmlspecialchars($related['name']); ?>"
                         class="w-full h-full object-cover">
                    
                    <div class="product-actions">
                        <button onclick="addToCart(<?php echo $related['id']; ?>, '<?php echo htmlspecialchars($related['name']); ?>', <?php echo $relatedPrice; ?>, '<?php echo getProductImage($related, $productImages); ?>')" 
                                class="action-btn" title="Add to Cart">
                            <i class="bi bi-bag-plus"></i>
                        </button>
                    </div>
                </div>
                
                <div class="p-4">
                    <h3 class="font-playfair font-semibold text-gray-900 line-clamp-1 hover:text-gold-500 transition">
                        <a href="product-detail.php?<?php echo !empty($related['slug']) ? 'slug=' . urlencode($related['slug']) : 'id=' . (int) $related['id']; ?>">
                            <?php echo htmlspecialchars($related['name']); ?>
                        </a>
                    </h3>
                    <p class="text-gold-500 font-bold mt-1"><?php echo formatPrice($relatedPrice); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Image Zoom Modal -->
<div id="zoom-modal" class="fixed inset-0 z-[100] bg-black/95 hidden items-center justify-center p-4">
    <button onclick="closeZoom()" class="absolute top-6 right-6 text-white text-3xl hover:text-gold-400 transition">
        <i class="bi bi-x-lg"></i>
    </button>
    <img id="zoom-image" src="" alt="" class="max-w-full max-h-[90vh] object-contain">
</div>

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const maxQty = parseInt(input.max || '10', 10);
    if (parseInt(input.value, 10) < maxQty) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function showTab(tabName) {
    // Hide all content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active state from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-gold-500', 'text-gold-500');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Add active state to selected button
    const activeBtn = document.getElementById('tab-' + tabName);
    activeBtn.classList.add('border-gold-500', 'text-gold-500');
    activeBtn.classList.remove('border-transparent', 'text-gray-500');
}

function openZoom() {
    const modal = document.getElementById('zoom-modal');
    const mainImage = document.getElementById('main-image');
    const zoomImage = document.getElementById('zoom-image');
    
    zoomImage.src = mainImage.src;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeZoom() {
    const modal = document.getElementById('zoom-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function shareProduct() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($product['name']); ?>',
            text: 'Check out this product from Syre Bijouteries!',
            url: window.location.href
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(window.location.href);
        showNotification('Link copied to clipboard!', 'success');
    }
}

// Close zoom on click outside
document.getElementById('zoom-modal').addEventListener('click', (e) => {
    if (e.target === document.getElementById('zoom-modal')) {
        closeZoom();
    }
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !document.getElementById('zoom-modal').classList.contains('hidden')) {
        closeZoom();
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>




