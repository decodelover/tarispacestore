<?php
/**
 * Syre Bijouteries - Search Results Page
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

$search_query = sanitize($_GET['q'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$min_price = (int)($_GET['min_price'] ?? 0);
$max_price = (int)($_GET['max_price'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Build search query
$where_clauses = ["status = 'active'"];
$params = [];

if (!empty($search_query)) {
    $search_term = '%' . $search_query . '%';
    $where_clauses[] = "(name LIKE '$search_term' OR description LIKE '$search_term' OR category LIKE '$search_term')";
}

if (!empty($category)) {
    $where_clauses[] = "category = '$category'";
}

if ($min_price > 0) {
    $where_clauses[] = "price >= $min_price";
}

if ($max_price > 0) {
    $where_clauses[] = "price <= $max_price";
}

$where_sql = implode(' AND ', $where_clauses);

// Sort options
$order_sql = match($sort) {
    'price_low' => 'price ASC',
    'price_high' => 'price DESC',
    'name_az' => 'name ASC',
    'name_za' => 'name DESC',
    'popular' => 'views DESC',
    default => 'created_at DESC'
};

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM products WHERE $where_sql";
$count_result = $conn->query($count_sql);
$total_products = $count_result->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "SELECT * FROM products WHERE $where_sql ORDER BY $order_sql LIMIT $per_page OFFSET $offset";
$result = $conn->query($sql);

// Get categories for filter
$categories_sql = "SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category";
$categories_result = $conn->query($categories_sql);

$pageTitle = $search_query ? "Search: $search_query" : 'Search Products';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Search Hero -->
<section class="relative bg-gradient-to-br from-gray-900 via-black to-gray-900 py-16 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-10 right-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="flex items-center justify-center gap-2 text-sm text-gray-400 mb-6" data-aos="fade-down">
                <a href="<?php echo SITE_URL; ?>" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Search</span>
            </nav>
            
            <h1 class="text-3xl md:text-5xl font-playfair font-bold text-white text-center mb-8" data-aos="fade-up">
                <?php if (!empty($search_query)): ?>
                    Results for "<span class="text-gold-400"><?php echo htmlspecialchars($search_query); ?></span>"
                <?php else: ?>
                    Search <span class="text-gold-400">Products</span>
                <?php endif; ?>
            </h1>
            
            <!-- Search Bar -->
            <form action="" method="GET" class="relative" data-aos="fade-up" data-aos-delay="100">
                <div class="relative">
                    <i class="bi bi-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></i>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>"
                        class="w-full pl-14 pr-32 py-5 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:bg-white/20 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all outline-none text-lg"
                        placeholder="Search for smartwatches, luxury watches, accessories...">
                    <button type="submit" 
                        class="absolute right-2 top-1/2 -translate-y-1/2 px-6 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-black font-semibold rounded-xl hover:shadow-lg transition-all">
                        Search
                    </button>
                </div>
                
                <!-- Popular Searches -->
                <div class="flex flex-wrap items-center justify-center gap-2 mt-4">
                    <span class="text-gray-500 text-sm">Popular:</span>
                    <a href="?q=smartwatch" class="px-3 py-1 bg-white/10 text-gray-300 rounded-full text-sm hover:bg-gold-500/20 hover:text-gold-400 transition">Smartwatch</a>
                    <a href="?q=luxury" class="px-3 py-1 bg-white/10 text-gray-300 rounded-full text-sm hover:bg-gold-500/20 hover:text-gold-400 transition">Luxury</a>
                    <a href="?q=automatic" class="px-3 py-1 bg-white/10 text-gray-300 rounded-full text-sm hover:bg-gold-500/20 hover:text-gold-400 transition">Automatic</a>
                    <a href="?q=sports" class="px-3 py-1 bg-white/10 text-gray-300 rounded-full text-sm hover:bg-gold-500/20 hover:text-gold-400 transition">Sports</a>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Search Results -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:w-72 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24" data-aos="fade-right">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                        <a href="?q=<?php echo urlencode($search_query); ?>" class="text-sm text-gold-600 hover:text-gold-700 transition">Clear All</a>
                    </div>
                    
                    <form action="" method="GET" id="filter-form">
                        <input type="hidden" name="q" value="<?php echo htmlspecialchars($search_query); ?>">
                        
                        <!-- Categories -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">Categories</h4>
                            <div class="space-y-2">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="category" value="" <?php echo empty($category) ? 'checked' : ''; ?> class="w-4 h-4 text-gold-500 focus:ring-gold-500">
                                    <span class="text-gray-600 group-hover:text-gray-900 transition">All Categories</span>
                                </label>
                                <?php while ($cat = $categories_result->fetch_assoc()): ?>
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="category" value="<?php echo htmlspecialchars($cat['category']); ?>" <?php echo $category === $cat['category'] ? 'checked' : ''; ?> class="w-4 h-4 text-gold-500 focus:ring-gold-500">
                                        <span class="text-gray-600 group-hover:text-gray-900 transition"><?php echo htmlspecialchars($cat['category']); ?></span>
                                    </label>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">Price Range</h4>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <input type="number" name="min_price" value="<?php echo $min_price > 0 ? $min_price : ''; ?>"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 outline-none text-sm"
                                        placeholder="Min">
                                </div>
                                <div>
                                    <input type="number" name="max_price" value="<?php echo $max_price > 0 ? $max_price : ''; ?>"
                                        class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 outline-none text-sm"
                                        placeholder="Max">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sort -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">Sort By</h4>
                            <select name="sort" class="w-full px-3 py-2 rounded-lg border border-gray-200 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 outline-none">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name_az" <?php echo $sort === 'name_az' ? 'selected' : ''; ?>>Name: A-Z</option>
                            </select>
                        </div>
                        
                        <button type="submit" 
                            class="w-full py-3 px-4 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <i class="bi bi-funnel"></i>
                            Apply Filters
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Results Grid -->
            <div class="flex-1">
                <!-- Results Header -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6" data-aos="fade-up">
                    <div class="text-gray-600">
                        Showing <span class="font-semibold text-gray-900"><?php echo min($offset + 1, $total_products); ?>-<?php echo min($offset + $per_page, $total_products); ?></span> of <span class="font-semibold text-gray-900"><?php echo $total_products; ?></span> results
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="p-2 rounded-lg border border-gray-200 hover:border-gold-500 transition" id="grid-view">
                            <i class="bi bi-grid-3x3-gap-fill text-gray-600"></i>
                        </button>
                        <button class="p-2 rounded-lg border border-gray-200 hover:border-gold-500 transition" id="list-view">
                            <i class="bi bi-list-ul text-gray-600"></i>
                        </button>
                    </div>
                </div>

                <?php if ($total_products === 0): ?>
                    <!-- No Results -->
                    <div class="text-center py-16 bg-white rounded-2xl border border-gray-100" data-aos="fade-up">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="bi bi-search text-gray-400 text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">No results found</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">
                            We couldn't find any products matching "<?php echo htmlspecialchars($search_query); ?>". 
                            Try different keywords or browse our categories.
                        </p>
                        <div class="flex flex-wrap justify-center gap-3">
                            <a href="<?php echo SITE_URL; ?>/products.php" class="px-6 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg transition">
                                View All Products
                            </a>
                            <a href="<?php echo SITE_URL; ?>/products.php?category=Smart%20Watches" class="px-6 py-3 border border-gray-200 text-gray-700 rounded-xl hover:border-gold-500 hover:text-gold-600 transition">
                                Browse Smart Watches
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="products-grid">
                        <?php while ($product = $result->fetch_assoc()): ?>
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300" data-aos="fade-up">
                                <!-- Product Image -->
                                <div class="relative aspect-square overflow-hidden bg-gray-100">
                                    <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $product['id']; ?>">
                                        <img src="<?php echo getProductImage($product, $productImages); ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    </a>
                                    
                                    <!-- Category Badge -->
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-black/70 backdrop-blur text-white text-xs rounded-full">
                                        <?php echo htmlspecialchars($product['category']); ?>
                                    </span>
                                    
                                    <!-- Quick Actions -->
                                    <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button onclick="addToWishlist(<?php echo $product['id']; ?>)"
                                            class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-gray-600 hover:text-pink-500 hover:bg-white transition shadow-lg">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                        <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $product['id']; ?>"
                                            class="w-10 h-10 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-gray-600 hover:text-gold-500 hover:bg-white transition shadow-lg">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- Add to Cart Overlay -->
                                    <div class="absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform">
                                        <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')"
                                            class="w-full py-3 bg-gold-500 text-white font-semibold rounded-xl hover:bg-gold-600 transition flex items-center justify-center gap-2">
                                            <i class="bi bi-cart-plus"></i>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Product Info -->
                                <div class="p-5">
                                    <a href="<?php echo SITE_URL; ?>/product-detail.php?id=<?php echo $product['id']; ?>" 
                                       class="block text-lg font-semibold text-gray-900 hover:text-gold-600 transition mb-2 truncate">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                    
                                    <!-- Rating -->
                                    <div class="flex items-center gap-1 mb-3">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <i class="bi bi-star-fill text-gold-400 text-sm"></i>
                                        <?php endfor; ?>
                                        <span class="text-gray-500 text-sm ml-1">(<?php echo rand(15, 120); ?>)</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <span class="text-2xl font-bold text-gold-600">
                                            <?php echo formatPrice($product['price']); ?>
                                        </span>
                                        <?php if ($product['stock'] > 0): ?>
                                            <span class="text-green-600 text-sm flex items-center gap-1">
                                                <i class="bi bi-check-circle-fill"></i> In Stock
                                            </span>
                                        <?php else: ?>
                                            <span class="text-red-500 text-sm">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="flex items-center justify-center gap-2 mt-12" data-aos="fade-up">
                            <?php if ($page > 1): ?>
                                <a href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>&page=<?php echo $page - 1; ?>" 
                                   class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:border-gold-500 hover:text-gold-600 transition">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <a href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>&page=<?php echo $i; ?>" 
                                   class="w-10 h-10 rounded-lg flex items-center justify-center font-medium transition <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 text-gray-600 hover:border-gold-500 hover:text-gold-600'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?q=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($category); ?>&sort=<?php echo $sort; ?>&page=<?php echo $page + 1; ?>" 
                                   class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:border-gold-500 hover:text-gold-600 transition">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
function addToCart(id, name) {
    fetch('<?php echo SITE_URL; ?>/ajax/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: id, quantity: 1 })
    })
    .then(response => response.json())
    .then(data => {
        showNotification(data.message, data.success ? 'success' : 'error');
        if (data.success && data.cart_count) {
            const cartBadge = document.querySelector('.cart-count');
            if (cartBadge) cartBadge.textContent = data.cart_count;
        }
    });
}

function addToWishlist(id, name, price, image, category) {
    fetch('<?php echo SITE_URL; ?>/ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: id, name: name, price: price, image: image, category: category })
    })
    .then(response => response.json())
    .then(data => {
        showNotification(data.message, data.success ? 'success' : 'error');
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
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

