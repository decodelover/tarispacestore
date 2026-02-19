<?php
/**
 * Syre Bijouteries - Wishlist Page
 * Modern Tailwind CSS Design
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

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

// Initialize wishlist if not exists
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Handle remove from wishlist
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    if (isset($_SESSION['wishlist'][$product_id])) {
        unset($_SESSION['wishlist'][$product_id]);
        setMessage('success', 'Item removed from wishlist');
    }
    redirect(SITE_URL . '/wishlist.php');
}

// Handle add to cart from wishlist
if (isset($_GET['add_to_cart'])) {
    $product_id = (int)$_GET['add_to_cart'];
    if (isset($_SESSION['wishlist'][$product_id])) {
        $item = $_SESSION['wishlist'][$product_id];
        
        // Add to cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id' => $product_id,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => 1
            ];
        }
        
        // Remove from wishlist
        unset($_SESSION['wishlist'][$product_id]);
        
        setMessage('success', 'Item moved to cart!');
    }
    redirect(SITE_URL . '/wishlist.php');
}

$wishlist_items = $_SESSION['wishlist'] ?? [];
$pageTitle = 'My Wishlist';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Wishlist Hero -->
<section class="relative bg-gradient-to-br from-gray-900 via-black to-gray-900 py-20 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-10 right-10 w-72 h-72 bg-pink-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute top-1/4 left-10 hidden lg:block animate-float opacity-20">
        <i class="bi bi-heart-fill text-pink-400 text-6xl"></i>
    </div>
    <div class="absolute bottom-1/4 right-10 hidden lg:block animate-float opacity-20" style="animation-delay: 2s;">
        <i class="bi bi-stars text-gold-400 text-5xl"></i>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <!-- Breadcrumb -->
            <nav class="flex items-center justify-center gap-2 text-sm text-gray-400 mb-4" data-aos="fade-down">
                <a href="<?php echo SITE_URL; ?>" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Wishlist</span>
            </nav>
            
            <h1 class="text-4xl md:text-6xl font-playfair font-bold text-white mb-4" data-aos="fade-up">
                My <span class="text-pink-400">Wishlist</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Items you've saved for later. Add them to cart when you're ready!
            </p>
            
            <!-- Stats -->
            <div class="flex items-center justify-center gap-8 mt-8" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div class="text-3xl font-bold text-white"><?php echo count($wishlist_items); ?></div>
                    <div class="text-gray-400 text-sm">Saved Items</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wishlist Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <?php if (empty($wishlist_items)): ?>
            <!-- Empty Wishlist -->
            <div class="max-w-xl mx-auto text-center py-16" data-aos="fade-up">
                <div class="w-32 h-32 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="bi bi-heart text-pink-400 text-6xl"></i>
                </div>
                <h2 class="text-3xl font-playfair font-bold text-gray-900 mb-4">Your Wishlist is Empty</h2>
                <p class="text-gray-600 mb-8">
                    Start adding items you love! Browse our collection and click the heart icon to save products for later.
                </p>
                <a href="<?php echo SITE_URL; ?>/products.php" 
                   class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300">
                    <i class="bi bi-shop"></i>
                    Browse Products
                </a>
            </div>
        <?php else: ?>
            <!-- Wishlist Actions -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8" data-aos="fade-up">
                <div class="text-gray-600">
                    <span class="font-semibold text-gray-900"><?php echo count($wishlist_items); ?></span> items in your wishlist
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo SITE_URL; ?>/products.php" 
                       class="px-4 py-2 border border-gray-200 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        Add More
                    </a>
                </div>
            </div>

            <!-- Wishlist Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($wishlist_items as $id => $item): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300" data-aos="fade-up">
                        <!-- Product Image -->
                        <div class="relative aspect-square overflow-hidden bg-gray-100">
                            <img src="<?php echo htmlspecialchars($item['image'] ?? 'assets/images/placeholder.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            
                            <!-- Remove Button -->
                            <a href="?remove=<?php echo $id; ?>" 
                               class="absolute top-3 right-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-pink-500 hover:bg-pink-500 hover:text-white transition-all shadow-lg"
                               title="Remove from wishlist">
                                <i class="bi bi-heart-fill"></i>
                            </a>
                            
                            <!-- Quick Actions -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $id; ?>" 
                                   class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-800 hover:bg-gold-500 hover:text-white transition transform hover:scale-110"
                                   title="View Product">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="?add_to_cart=<?php echo $id; ?>" 
                                   class="w-12 h-12 bg-gold-500 rounded-full flex items-center justify-center text-white hover:bg-gold-600 transition transform hover:scale-110"
                                   title="Add to Cart">
                                    <i class="bi bi-cart-plus"></i>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-5">
                            <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $id; ?>" 
                               class="block text-lg font-semibold text-gray-900 hover:text-gold-600 transition mb-2 truncate">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </a>
                            
                            <?php if (!empty($item['category'])): ?>
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full mb-3">
                                    <?php echo htmlspecialchars($item['category']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <div class="flex items-center justify-between mt-3">
                                <span class="text-2xl font-bold text-gold-600">
                                    <?php echo formatPrice($item['price']); ?>
                                </span>
                            </div>
                            
                            <!-- Add to Cart Button -->
                            <a href="?add_to_cart=<?php echo $id; ?>" 
                               class="mt-4 w-full py-3 px-4 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-gold-500/30 transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="bi bi-cart-plus"></i>
                                Add to Cart
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center" data-aos="fade-up">
                <div class="w-16 h-16 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-bell text-gold-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Price Drop Alerts</h3>
                <p class="text-gray-600">Get notified when items in your wishlist go on sale</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-share text-gold-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Share Your Wishlist</h3>
                <p class="text-gray-600">Share your wishlist with friends and family</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-clock-history text-gold-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Save for Later</h3>
                <p class="text-gray-600">Your wishlist is saved even if you leave the site</p>
            </div>
        </div>
    </div>
</section>

<!-- Recommended Products -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-playfair font-bold text-gray-900 mb-4">You May Also Like</h2>
            <p class="text-gray-600">Based on your wishlist items</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            // Get random featured products
            $featured_sql = "SELECT * FROM products WHERE status = 'active' ORDER BY RAND() LIMIT 4";
            $featured_result = $conn->query($featured_sql);
            
            if ($featured_result && $featured_result->num_rows > 0):
                while ($product = $featured_result->fetch_assoc()):
            ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300" data-aos="fade-up">
                    <div class="relative aspect-square overflow-hidden bg-gray-100">
                        <img src="<?php echo getProductImage($product, $productImages); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        
                        <!-- Wishlist Button -->
                        <button onclick="addToWishlist(<?php echo $product['id']; ?>)" 
                                class="absolute top-3 right-3 w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-gray-400 hover:text-pink-500 transition-all shadow-lg">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>
                    
                    <div class="p-5">
                        <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $product['id']; ?>" 
                           class="block text-lg font-semibold text-gray-900 hover:text-gold-600 transition mb-2 truncate">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                        <span class="text-xl font-bold text-gold-600">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                    </div>
                </div>
            <?php 
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>

<script>
function addToWishlist(id, name, price, image, category) {
    fetch('<?php echo SITE_URL; ?>/ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: id, name: name, price: price, image: image, category: category })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to wishlist', 'error');
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-24 right-4 z-50 px-6 py-4 rounded-xl shadow-lg transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white`;
    notification.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle' : 'x-circle'} mr-2"></i>${message}`;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

