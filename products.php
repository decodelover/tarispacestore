<?php
$pageTitle = 'Shop Jewelry & Accessories';
require_once 'includes/config.php';
require_once 'includes/functions.php';

$productImages = getStoreProductPlaceholderImages();
$categoryOptions = getStoreCategoryOptions();
$audienceOptions = getStoreAudienceOptions();
$styleOptions = getStoreStyleOptions();

function getProductImage($product, $productImages) {
    return getStoreProductImage($product, $productImages);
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
$audience = isset($_GET['audience']) ? sanitize($_GET['audience']) : '';
$style = isset($_GET['style']) ? sanitize($_GET['style']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = PRODUCTS_PER_PAGE;
$featured = isset($_GET['featured']) ? (int)$_GET['featured'] : 0;

if ($category !== '' && !in_array($category, $categoryOptions, true)) {
    $category = '';
}
if ($audience !== '' && !in_array($audience, $audienceOptions, true)) {
    $audience = '';
}
if ($style !== '' && !in_array($style, $styleOptions, true)) {
    $style = '';
}

$where = "WHERE status = 'active'";
$params = [];
$types = '';

if ($category !== '') {
    $where .= ' AND category = ?';
    $params[] = $category;
    $types .= 's';
}

if ($audience !== '') {
    $where .= ' AND brand = ?';
    $params[] = $audience;
    $types .= 's';
}

if ($style !== '') {
    $where .= ' AND movement_type = ?';
    $params[] = $style;
    $types .= 's';
}

if ($search !== '') {
    $where .= ' AND (name LIKE ? OR description LIKE ? OR category LIKE ? OR brand LIKE ? OR movement_type LIKE ?)';
    $searchTerm = '%' . $search . '%';
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'sssss';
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
$categories = array_values(array_filter($categories, function ($categoryRow) use ($categoryOptions) {
    return in_array($categoryRow['category'] ?? '', $categoryOptions, true);
}));
$categoryIconMap = getStoreCategoryIconMap();
$categoryCountMap = [];
foreach ($categories as $categoryRow) {
    $categoryName = (string)($categoryRow['category'] ?? '');
    if ($categoryName !== '') {
        $categoryCountMap[$categoryName] = (int)($categoryRow['count'] ?? 0);
    }
}
$catalogCategoryTotal = array_sum($categoryCountMap);
$categoryDescriptions = [
    'Watches' => 'Men, Women, Unisex',
    'Rings' => 'Classic, Luxury, Smart',
    'Earrings' => 'Daily and occasion picks',
    'Glasses' => 'Classic, Luxury, Smart',
    'Chains' => 'Classic, Luxury, Smart'
];

$audienceQuery = "SELECT brand AS audience, COUNT(*) as count FROM products WHERE status = 'active' AND brand IS NOT NULL AND brand != '' GROUP BY brand ORDER BY brand";
$audienceResult = $conn->query($audienceQuery);
$audienceCounts = [];
if ($audienceResult) {
    while ($row = $audienceResult->fetch_assoc()) {
        $audienceCounts[$row['audience']] = (int)($row['count'] ?? 0);
    }
}

$styleQuery = "SELECT movement_type AS style_name, COUNT(*) as count FROM products WHERE status = 'active' AND movement_type IS NOT NULL AND movement_type != '' GROUP BY movement_type ORDER BY movement_type";
$styleResult = $conn->query($styleQuery);
$styleCounts = [];
if ($styleResult) {
    while ($row = $styleResult->fetch_assoc()) {
        $styleCounts[$row['style_name']] = (int)($row['count'] ?? 0);
    }
}

$activeFilterCount = 0;
if ($category !== '') {
    $activeFilterCount++;
}
if ($audience !== '') {
    $activeFilterCount++;
}
if ($style !== '') {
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
    'audience' => $audience,
    'style' => $style,
    'search' => $search,
    'sort' => $sort,
    'featured' => $featured === 1 ? 1 : 0,
    'page' => $page
];

require_once 'includes/header.php';
?>

<style>
    .shop-toolbar {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.05);
    }

    .category-tile {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        min-height: 136px;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .category-tile:hover {
        transform: translateY(-4px);
        border-color: #d4af37;
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
    }

    .category-tile-active {
        border-color: #d4af37;
        background: #fff8e1;
    }

    .filter-chip {
        border: 1px solid #d1d5db;
        color: #334155;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .filter-chip:hover {
        border-color: #d4af37;
        color: #a16207;
        background: #fffaf0;
    }

    .filter-chip-active {
        border-color: #d4af37;
        color: #a16207;
        background: #fff8e1;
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
        transform: scale(1.05);
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }

    @media (min-width: 768px) {
        .category-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (min-width: 1280px) {
        .category-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .shop-toolbar-mobile-strip {
            display: none;
        }
    }
</style>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="mb-6" data-aos="fade-up" data-aos-delay="50">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-xl md:text-2xl font-playfair font-bold text-slate-900">Shop by Category</h2>
                    <p class="text-sm text-slate-600">Pick a category first, then refine by audience and style.</p>
                </div>
                <p class="text-sm text-slate-600">
                    <span class="font-semibold text-slate-900"><?php echo $totalProducts; ?></span> product<?php echo $totalProducts === 1 ? '' : 's'; ?> in this view
                </p>
            </div>

            <div class="category-grid">
                <a href="<?php echo buildProductsUrl($baseParams, ['category' => '', 'page' => 1]); ?>"
                   class="category-tile <?php echo $category === '' ? 'category-tile-active' : ''; ?> rounded-2xl p-3 block">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center mb-2">
                        <i class="bi bi-grid-3x2-gap text-lg"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-900">All Products</p>
                    <p class="text-xs text-slate-500 mt-1"><?php echo $catalogCategoryTotal; ?> items</p>
                </a>

                <?php foreach ($categoryOptions as $categoryOption): ?>
                    <?php
                    $categoryKey = strtolower($categoryOption);
                    $categoryIcon = $categoryIconMap[$categoryKey] ?? ($categoryIconMap['default'] ?? 'bi-grid');
                    $categoryCount = $categoryCountMap[$categoryOption] ?? 0;
                    $categoryDescription = $categoryDescriptions[$categoryOption] ?? 'Explore collection';
                    ?>
                    <a href="<?php echo buildProductsUrl($baseParams, ['category' => $categoryOption, 'page' => 1]); ?>"
                       class="category-tile <?php echo $category === $categoryOption ? 'category-tile-active' : ''; ?> rounded-2xl p-3 block">
                        <div class="w-11 h-11 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center mb-2">
                            <i class="bi <?php echo htmlspecialchars($categoryIcon); ?> text-lg"></i>
                        </div>
                        <p class="text-sm font-semibold text-slate-900"><?php echo htmlspecialchars($categoryOption); ?></p>
                        <p class="text-xs text-slate-500 mt-1"><?php echo $categoryCount; ?> item<?php echo $categoryCount === 1 ? '' : 's'; ?></p>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2"><?php echo htmlspecialchars($categoryDescription); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="shop-toolbar rounded-3xl p-4 md:p-5 mb-6" data-aos="fade-up">
            <form action="products.php" method="GET" class="shop-toolbar-mobile-strip flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <?php endif; ?>
                <?php if ($audience !== ''): ?>
                    <input type="hidden" name="audience" value="<?php echo htmlspecialchars($audience); ?>">
                <?php endif; ?>
                <?php if ($style !== ''): ?>
                    <input type="hidden" name="style" value="<?php echo htmlspecialchars($style); ?>">
                <?php endif; ?>
                <?php if ($featured === 1): ?>
                    <input type="hidden" name="featured" value="1">
                <?php endif; ?>
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <?php endif; ?>

                <div class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <i class="bi bi-sliders2-vertical text-gold-700"></i>
                    Sort products
                </div>

                <select name="sort"
                        onchange="this.form.submit()"
                        class="rounded-2xl border border-slate-300 focus:border-gold-500 focus:ring-0 px-4 py-3 text-sm bg-white min-w-[170px]">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest first</option>
                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price low to high</option>
                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price high to low</option>
                    <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most popular</option>
                </select>
            </form>

            <div class="shop-toolbar-mobile-strip mt-4 flex flex-wrap gap-2">
                <a href="<?php echo buildProductsUrl($baseParams, ['featured' => $featured === 1 ? 0 : 1, 'page' => 1]); ?>"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm font-medium transition <?php echo $featured === 1 ? 'bg-gold-500 text-slate-900' : 'filter-chip'; ?>">
                    <i class="bi bi-star-fill text-xs"></i>
                    Best sellers
                </a>
                <a href="products.php"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-sm filter-chip">
                    <i class="bi bi-arrow-counterclockwise text-xs"></i>
                    Reset all
                </a>
            </div>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Audience</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo buildProductsUrl($baseParams, ['audience' => '', 'page' => 1]); ?>"
                           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm <?php echo $audience === '' ? 'filter-chip-active' : 'filter-chip'; ?>">
                            All
                        </a>
                        <?php foreach ($audienceOptions as $audienceOption): ?>
                            <a href="<?php echo buildProductsUrl($baseParams, ['audience' => $audienceOption, 'page' => 1]); ?>"
                               class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm <?php echo $audience === $audienceOption ? 'filter-chip-active' : 'filter-chip'; ?>">
                                <?php echo htmlspecialchars($audienceOption); ?>
                                <span class="text-xs text-slate-500"><?php echo $audienceCounts[$audienceOption] ?? 0; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Style</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo buildProductsUrl($baseParams, ['style' => '', 'page' => 1]); ?>"
                           class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm <?php echo $style === '' ? 'filter-chip-active' : 'filter-chip'; ?>">
                            All
                        </a>
                        <?php foreach ($styleOptions as $styleOption): ?>
                            <a href="<?php echo buildProductsUrl($baseParams, ['style' => $styleOption, 'page' => 1]); ?>"
                               class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm <?php echo $style === $styleOption ? 'filter-chip-active' : 'filter-chip'; ?>">
                                <?php echo htmlspecialchars($styleOption); ?>
                                <span class="text-xs text-slate-500"><?php echo $styleCounts[$styleOption] ?? 0; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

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
                            <?php if ($category !== ''): ?>
                                <span class="px-3 py-1 rounded-full bg-white border border-slate-200"><?php echo htmlspecialchars($category); ?></span>
                            <?php endif; ?>
                            <?php if ($audience !== ''): ?>
                                <span class="px-3 py-1 rounded-full bg-white border border-slate-200"><?php echo htmlspecialchars($audience); ?></span>
                            <?php endif; ?>
                            <?php if ($style !== ''): ?>
                                <span class="px-3 py-1 rounded-full bg-white border border-slate-200"><?php echo htmlspecialchars($style); ?></span>
                            <?php endif; ?>
                            <?php if ($featured === 1): ?>
                                <span class="px-3 py-1 rounded-full bg-gold-50 border border-gold-200 text-gold-700">Best sellers</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-4 md:gap-5" id="catalogGrid">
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
                            $excerpt = $excerptSource !== '' ? $excerptSource : 'Premium quality product designed for modern style and reliable performance.';
                            if (strlen($excerpt) > 96) {
                                $excerpt = substr($excerpt, 0, 96) . '...';
                            }
                            ?>
                            <article class="catalog-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 60; ?>">
                                <div class="relative h-44 md:h-52 overflow-hidden bg-slate-100">
                                    <a href="<?php echo $productUrl; ?>">
                                        <img src="<?php echo getProductImage($product, $productImages); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="catalog-image w-full h-full object-cover"
                                             onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=700&q=80'">
                                    </a>

                                    <div class="absolute top-2.5 left-2.5 flex flex-col gap-1.5">
                                        <?php if ((int)$product['featured'] === 1): ?>
                                            <span class="px-2.5 py-1 rounded-full bg-gold-500 text-slate-900 text-[10px] font-semibold">Featured</span>
                                        <?php endif; ?>
                                        <?php if ($hasSale): ?>
                                            <span class="px-2.5 py-1 rounded-full bg-rose-500 text-white text-[10px] font-semibold"><?php echo $discount; ?>% OFF</span>
                                        <?php endif; ?>
                                    </div>

                                    <button onclick="catalogAddToWishlist(<?php echo (int)$product['id']; ?>)"
                                            class="absolute top-2.5 right-2.5 w-8 h-8 bg-white/95 rounded-full text-slate-700 hover:text-gold-600 transition flex items-center justify-center"
                                            title="Add to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>

                                <div class="p-3.5 md:p-4">
                                    <p class="text-[10px] uppercase tracking-wide text-slate-500 mb-1.5 line-clamp-2">
                                        <?php
                                        $metaParts = array_filter([
                                            $product['category'] ?? '',
                                            $product['brand'] ?? '',
                                            $product['movement_type'] ?? ''
                                        ]);
                                        echo htmlspecialchars(!empty($metaParts) ? implode(' / ', $metaParts) : 'Collection');
                                        ?>
                                    </p>
                                    <h3 class="font-semibold text-slate-900 leading-snug min-h-[44px] text-sm md:text-base">
                                        <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                                    </h3>
                                    <p class="hidden md:block text-sm text-slate-600 mt-2 line-clamp-2"><?php echo htmlspecialchars($excerpt); ?></p>

                                    <div class="mt-3 flex items-center gap-2">
                                        <span class="text-base md:text-lg font-bold text-slate-900"><?php echo formatPriceAmount($displayPrice); ?></span>
                                        <?php if ($hasSale): ?>
                                            <span class="text-xs md:text-sm text-slate-400 line-through"><?php echo formatPriceAmount($product['price']); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mt-3 grid grid-cols-[1fr_auto] gap-2">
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
