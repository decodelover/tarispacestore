<?php
$pageTitle = 'Shop Our Watches';
require_once 'includes/config.php';
require_once 'includes/functions.php';

$productImages = [
    'smart watches' => [
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800&q=80',
        'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=800&q=80',
        'https://images.unsplash.com/photo-1617043786394-f977fa12eddf?w=800&q=80'
    ],
    'luxury watches' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800&q=80',
        'https://images.unsplash.com/photo-1548169874-53e85f753f1e?w=800&q=80',
        'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=800&q=80'
    ],
    'classic watches' => [
        'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?w=800&q=80',
        'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&q=80',
        'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=800&q=80'
    ],
    'sports watches' => [
        'https://images.unsplash.com/photo-1557438159-51eec7a6c9e8?w=800&q=80',
        'https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?w=800&q=80',
        'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?w=800&q=80'
    ],
    'women watches' => [
        'https://images.unsplash.com/photo-1518131672697-613becd4fab5?w=800&q=80',
        'https://images.unsplash.com/photo-1537217547330-68c66b54d2e5?w=800&q=80',
        'https://images.unsplash.com/photo-1549924231-f129b911e442?w=800&q=80'
    ],
    'accessories' => [
        'https://images.unsplash.com/photo-1590736969955-71cc94901144?w=800&q=80',
        'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?w=800&q=80',
        'https://images.unsplash.com/photo-1585123334904-845d60e97b29?w=800&q=80'
    ],
    'default' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800&q=80',
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800&q=80'
    ]
];

function getProductImage($product, $productImages) {
    if (!empty($product['main_image'])) {
        if (filter_var($product['main_image'], FILTER_VALIDATE_URL)) {
            return $product['main_image'];
        }
        return SITE_URL . '/uploads/products/' . $product['main_image'];
    }

    $category = strtolower($product['category'] ?? 'default');
    $images = $productImages[$category] ?? $productImages['default'];
    $index = ((int)($product['id'] ?? 0)) % count($images);

    return $images[$index];
}

function formatPriceAmount($amount) {
    return '&#8358;' . number_format((float)$amount);
}

function getProductUrl($product) {
    if (!empty($product['slug'])) {
        return 'product-detail.php?slug=' . urlencode($product['slug']);
    }

    return 'product-detail.php?id=' . (int)($product['id'] ?? 0);
}

function buildProductsUrl(array $currentParams, array $overrides = [], array $remove = []) {
    $params = array_merge($currentParams, $overrides);

    foreach ($remove as $key) {
        unset($params[$key]);
    }

    foreach ($params as $key => $value) {
        if ($value === '' || $value === null || $value === 0 || $value === '0') {
            unset($params[$key]);
        }
    }

    return 'products.php' . (!empty($params) ? '?' . http_build_query($params) : '');
}

$rawCategory = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$category = trim(preg_replace('/\s+/', ' ', str_replace(['-', '_'], ' ', $rawCategory)));
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = PRODUCTS_PER_PAGE;
$featured = isset($_GET['featured']) ? (int)$_GET['featured'] : 0;

$where = "WHERE status = 'active'";
$params = [];
$types = '';

if ($category !== '') {
    $where .= ' AND category = ?';
    $params[] = $category;
    $types .= 's';
}

if ($search !== '') {
    $where .= ' AND (name LIKE ? OR description LIKE ?)';
    $searchTerm = '%' . $search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'ss';
}

if ($featured === 1) {
    $where .= ' AND featured = 1';
}

switch ($sort) {
    case 'price_low':
        $orderBy = 'price ASC';
        break;
    case 'price_high':
        $orderBy = 'price DESC';
        break;
    case 'name':
        $orderBy = 'name ASC';
        break;
    case 'popular':
        $orderBy = 'views DESC';
        break;
    default:
        $orderBy = 'created_at DESC';
        $sort = 'newest';
        break;
}

$countQuery = "SELECT COUNT(*) as total FROM products $where";
$countStmt = $conn->prepare($countQuery);
if ($countStmt && $types !== '') {
    $countStmt->bind_param($types, ...$params);
}
if ($countStmt) {
    $countStmt->execute();
    $totalProducts = (int)($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
} else {
    $totalProducts = 0;
}

$totalPages = max(1, (int)ceil($totalProducts / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;
$query = "SELECT * FROM products $where ORDER BY $orderBy LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
if ($stmt && $types !== '') {
    $stmt->bind_param($types, ...$params);
}
if ($stmt) {
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $products = [];
}

$categoriesQuery = "SELECT category, COUNT(*) as count FROM products WHERE status = 'active' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY category";
$categoriesResult = $conn->query($categoriesQuery);
$categories = $categoriesResult ? $categoriesResult->fetch_all(MYSQLI_ASSOC) : [];

$activeFilterCount = 0;
if ($category !== '') {
    $activeFilterCount++;
}
if ($search !== '') {
    $activeFilterCount++;
}
if ($featured === 1) {
    $activeFilterCount++;
}

$baseParams = [
    'category' => $category,
    'search' => $search,
    'sort' => $sort,
    'featured' => $featured === 1 ? 1 : 0,
    'page' => $page
];

$categoryDisplayName = $category !== '' ? ucwords($category) : '';

if ($search !== '') {
    $heroTitle = 'Search Results';
    $heroSubtitle = 'Showing products matching "' . htmlspecialchars($search) . '"';
} elseif ($category !== '') {
    $heroTitle = htmlspecialchars($categoryDisplayName) . ' Collection';
    $heroSubtitle = 'Browse category-specific selections tailored to your style.';
} elseif ($featured === 1) {
    $heroTitle = 'Best Seller Products';
    $heroSubtitle = 'Our featured timepieces selected by customers and our team.';
} else {
    $heroTitle = 'Explore Our Product Catalog';
    $heroSubtitle = 'Modern watches and accessories curated for everyday luxury.';
}

require_once 'includes/header.php';
?>

<style>
    .products-hero {
        background: linear-gradient(140deg, #090f1c 0%, #111827 55%, #1f2937 100%);
    }

    .hero-pulse {
        position: absolute;
        border-radius: 999px;
        filter: blur(70px);
        pointer-events: none;
    }

    .hero-pulse.one {
        width: 220px;
        height: 220px;
        top: -20px;
        right: 10%;
        background: rgba(212, 175, 55, 0.25);
    }

    .hero-pulse.two {
        width: 260px;
        height: 260px;
        bottom: -80px;
        left: -40px;
        background: rgba(148, 163, 184, 0.2);
    }

    .section-label {
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .filter-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
    }

    .catalog-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .catalog-card:hover {
        transform: translateY(-6px);
        border-color: #d4af37;
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.08);
    }

    .catalog-image {
        transition: transform 0.55s ease;
    }

    .catalog-card:hover .catalog-image {
        transform: scale(1.07);
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<section class="products-hero relative overflow-hidden py-8 md:py-10">
    <div class="hero-pulse one"></div>
    <div class="hero-pulse two"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl">
            <nav class="flex items-center flex-wrap gap-2 text-xs text-slate-300 mb-3">
                <a href="index.php" class="hover:text-gold-300 transition">Home</a>
                <i class="bi bi-chevron-right text-[10px]"></i>
                <span class="text-gold-300">Products</span>
                <?php if ($category !== ''): ?>
                    <i class="bi bi-chevron-right text-[10px]"></i>
                    <span class="text-slate-200 capitalize"><?php echo htmlspecialchars($category); ?></span>
                <?php endif; ?>
            </nav>

            <p class="section-label text-gold-300 text-xs font-semibold mb-2">Catalog</p>
            <h1 class="text-3xl md:text-4xl font-playfair font-bold text-white leading-tight"><?php echo $heroTitle; ?></h1>
            <p class="text-slate-300 mt-2 max-w-3xl"><?php echo $heroSubtitle; ?></p>

            <div class="flex flex-wrap gap-3 mt-4 text-sm">
                <span class="px-3 py-1.5 rounded-full bg-white/10 text-slate-100 border border-white/20">
                    <i class="bi bi-box-seam mr-1"></i>
                    <?php echo $totalProducts; ?> products
                </span>
                <?php if ($activeFilterCount > 0): ?>
                    <span class="px-3 py-1.5 rounded-full bg-gold-500/20 text-gold-200 border border-gold-300/30">
                        <?php echo $activeFilterCount; ?> active filter<?php echo $activeFilterCount > 1 ? 's' : ''; ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-[18rem_1fr] gap-6 lg:gap-8 items-start">
            <aside class="filter-card rounded-2xl p-5 lg:sticky lg:top-24" data-aos="fade-right">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Filters</h2>
                    <a href="products.php" class="text-sm text-gold-700 hover:text-gold-800 transition">Reset</a>
                </div>

                <form action="products.php" method="GET" class="space-y-3">
                    <?php if ($category !== ''): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                    <?php endif; ?>
                    <?php if ($sort !== ''): ?>
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                    <?php endif; ?>
                    <?php if ($featured === 1): ?>
                        <input type="hidden" name="featured" value="1">
                    <?php endif; ?>

                    <label class="text-sm font-medium text-slate-700 block" for="searchInput">Search</label>
                    <div class="relative">
                        <input id="searchInput" type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                               placeholder="Search watches..."
                               class="w-full rounded-xl border border-slate-300 focus:border-gold-500 focus:ring-0 px-4 py-2.5 text-sm">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-gold-600">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-5 pt-5 border-t border-slate-200">
                    <label class="text-sm font-medium text-slate-700 block mb-2">Sort</label>
                    <select onchange="updateSort(this.value)"
                            class="w-full rounded-xl border border-slate-300 focus:border-gold-500 focus:ring-0 px-4 py-2.5 text-sm bg-white">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest first</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price low to high</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price high to low</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                        <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most popular</option>
                    </select>
                </div>

                <div class="mt-5 pt-5 border-t border-slate-200">
                    <a href="<?php echo buildProductsUrl($baseParams, ['featured' => $featured === 1 ? 0 : 1, 'page' => 1]); ?>"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-medium transition <?php echo $featured === 1 ? 'bg-gold-500 text-slate-900' : 'bg-slate-100 text-slate-700 hover:bg-gold-50 hover:text-gold-700'; ?>">
                        <i class="bi bi-star-fill"></i>
                        Best sellers only
                    </a>
                </div>

                <div class="mt-5 pt-5 border-t border-slate-200">
                    <p class="text-sm font-medium text-slate-700 mb-2">Categories</p>
                    <div class="space-y-1.5 max-h-72 overflow-auto pr-1">
                        <a href="<?php echo buildProductsUrl($baseParams, ['category' => '', 'page' => 1]); ?>"
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition <?php echo $category === '' ? 'bg-gold-50 text-gold-700' : 'text-slate-700 hover:bg-slate-100'; ?>">
                            <span>All products</span>
                            <i class="bi bi-grid"></i>
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="<?php echo buildProductsUrl($baseParams, ['category' => $cat['category'], 'page' => 1]); ?>"
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition <?php echo $category === $cat['category'] ? 'bg-gold-50 text-gold-700' : 'text-slate-700 hover:bg-slate-100'; ?>">
                                <span class="truncate pr-2"><?php echo htmlspecialchars($cat['category']); ?></span>
                                <span class="text-xs text-slate-500"><?php echo (int)$cat['count']; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

            <div>
                <?php if (empty($products)): ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center" data-aos="fade-up">
                        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                            <i class="bi bi-search text-xl text-slate-500"></i>
                        </div>
                        <h3 class="text-2xl font-playfair font-bold text-slate-900">No products found</h3>
                        <p class="text-slate-600 mt-2">Try a different search or clear your filters to explore the full catalog.</p>
                        <a href="products.php" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 text-white rounded-full mt-5 hover:bg-slate-800 transition">
                            <i class="bi bi-arrow-left"></i>
                            Show all products
                        </a>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5" data-aos="fade-up">
                        <p class="text-sm text-slate-600">
                            Showing <span class="font-semibold text-slate-900"><?php echo count($products); ?></span>
                            of <span class="font-semibold text-slate-900"><?php echo $totalProducts; ?></span> products
                        </p>
                        <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-600">
                            <?php if ($search !== ''): ?>
                                <span class="px-3 py-1 rounded-full bg-white border border-slate-200">Search: <?php echo htmlspecialchars($search); ?></span>
                            <?php endif; ?>
                            <?php if ($category !== ''): ?>
                                <span class="px-3 py-1 rounded-full bg-white border border-slate-200 capitalize"><?php echo htmlspecialchars($category); ?></span>
                            <?php endif; ?>
                            <?php if ($featured === 1): ?>
                                <span class="px-3 py-1 rounded-full bg-gold-50 border border-gold-200 text-gold-700">Best sellers</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5" id="catalogGrid">
                        <?php foreach ($products as $index => $product): ?>
                            <?php
                            $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                            $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                            $discount = $hasSale ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;
                            $productUrl = getProductUrl($product);

                            $excerptSource = trim((string)($product['short_description'] ?? ''));
                            if ($excerptSource === '') {
                                $excerptSource = trim((string)($product['description'] ?? ''));
                            }
                            $excerpt = $excerptSource !== '' ? $excerptSource : 'Premium quality timepiece designed for modern style and reliable performance.';
                            if (strlen($excerpt) > 96) {
                                $excerpt = substr($excerpt, 0, 96) . '...';
                            }
                            ?>
                            <article class="catalog-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 70; ?>">
                                <div class="relative h-56 overflow-hidden bg-slate-100">
                                    <a href="<?php echo $productUrl; ?>">
                                        <img src="<?php echo getProductImage($product, $productImages); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="catalog-image w-full h-full object-cover"
                                             onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=700&q=80'">
                                    </a>

                                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                                        <?php if ((int)$product['featured'] === 1): ?>
                                            <span class="px-2.5 py-1 rounded-full bg-gold-500 text-slate-900 text-[11px] font-semibold">Featured</span>
                                        <?php endif; ?>
                                        <?php if ($hasSale): ?>
                                            <span class="px-2.5 py-1 rounded-full bg-rose-500 text-white text-[11px] font-semibold"><?php echo $discount; ?>% OFF</span>
                                        <?php endif; ?>
                                    </div>

                                    <button onclick="catalogAddToWishlist(<?php echo (int)$product['id']; ?>)"
                                            class="absolute top-3 right-3 w-9 h-9 bg-white/95 rounded-full text-slate-700 hover:text-gold-600 transition flex items-center justify-center"
                                            title="Add to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>

                                <div class="p-4">
                                    <p class="text-[11px] uppercase tracking-wide text-slate-500 mb-2"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                                    <h3 class="font-semibold text-slate-900 leading-snug min-h-[44px]">
                                        <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                                    </h3>
                                    <p class="text-sm text-slate-600 mt-2 line-clamp-2"><?php echo htmlspecialchars($excerpt); ?></p>

                                    <div class="mt-4 flex items-center gap-2">
                                        <span class="text-lg font-bold text-slate-900"><?php echo formatPriceAmount($displayPrice); ?></span>
                                        <?php if ($hasSale): ?>
                                            <span class="text-sm text-slate-400 line-through"><?php echo formatPriceAmount($product['price']); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mt-4 grid grid-cols-[1fr_auto] gap-2">
                                        <button onclick="catalogAddToCart(<?php echo (int)$product['id']; ?>)"
                                                class="py-2.5 px-3 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">
                                            Add to cart
                                        </button>
                                        <a href="<?php echo $productUrl; ?>"
                                           class="inline-flex items-center justify-center w-10 rounded-xl border border-slate-300 text-slate-700 hover:border-gold-500 hover:text-gold-700 transition"
                                           title="View details">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="flex justify-center mt-8" data-aos="fade-up">
                            <nav class="flex items-center gap-2">
                                <?php if ($page > 1): ?>
                                    <a href="<?php echo buildProductsUrl($baseParams, ['page' => $page - 1]); ?>"
                                       class="w-9 h-9 rounded-full border border-slate-300 hover:border-gold-500 hover:text-gold-700 transition flex items-center justify-center">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                    <a href="<?php echo buildProductsUrl($baseParams, ['page' => $i]); ?>"
                                       class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-medium transition <?php echo $i === $page ? 'bg-gold-500 text-slate-900' : 'border border-slate-300 text-slate-700 hover:border-gold-500 hover:text-gold-700'; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <a href="<?php echo buildProductsUrl($baseParams, ['page' => $page + 1]); ?>"
                                       class="w-9 h-9 rounded-full border border-slate-300 hover:border-gold-500 hover:text-gold-700 transition flex items-center justify-center">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </nav>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Fast Delivery</h3>
                    <p class="text-sm text-slate-600 mt-1">Nationwide shipping with tracking updates.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Authentic Stock</h3>
                    <p class="text-sm text-slate-600 mt-1">Verified products and reliable quality checks.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Easy Returns</h3>
                    <p class="text-sm text-slate-600 mt-1">Simple return options if the fit is not right.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-headset"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Support Team</h3>
                    <p class="text-sm text-slate-600 mt-1">Quick help for orders, shipping, and product info.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function updateSort(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', value);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

function catalogAddToCart(productId) {
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            product_id: Number(productId),
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const cartBadges = document.querySelectorAll('[data-cart-count]');
            cartBadges.forEach(badge => {
                if (data.cartCount > 0) {
                    badge.textContent = data.cartCount;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            });

            if (typeof showNotification === 'function') {
                showNotification('Product added to cart', 'success');
            }
        } else if (typeof showNotification === 'function') {
            showNotification(data.message || 'Could not add to cart', 'error');
        }
    })
    .catch(() => {
        if (typeof showNotification === 'function') {
            showNotification('Could not add to cart', 'error');
        }
    });
}

function catalogAddToWishlist(productId) {
    fetch('ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: Number(productId) })
    })
    .then(response => response.json())
    .then(data => {
        if (typeof showNotification === 'function') {
            if (data.success) {
                showNotification('Added to wishlist', 'success');
            } else {
                showNotification(data.message || 'Could not update wishlist', 'error');
            }
        }
    })
    .catch(() => {
        if (typeof showNotification === 'function') {
            showNotification('Could not update wishlist', 'error');
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
