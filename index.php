<?php
$pageTitle = 'Premium Jewelry Store | Watches, Rings & Accessories';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Product collections
$featuredQuery = "SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 12";
$featuredResult = $conn->query($featuredQuery);
$featuredProducts = $featuredResult ? $featuredResult->fetch_all(MYSQLI_ASSOC) : [];

$latestQuery = "SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 12";
$latestResult = $conn->query($latestQuery);
$latestProducts = $latestResult ? $latestResult->fetch_all(MYSQLI_ASSOC) : [];

$dealsQuery = "SELECT * FROM products WHERE status = 'active' AND sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price ORDER BY created_at DESC LIMIT 12";
$dealsResult = $conn->query($dealsQuery);
$priceDeals = $dealsResult ? $dealsResult->fetch_all(MYSQLI_ASSOC) : [];

// Categories with counts
$categoriesQuery = "SELECT category, COUNT(*) AS count FROM products WHERE category IS NOT NULL AND category != '' AND status = 'active' GROUP BY category ORDER BY count DESC";
$categoriesResult = $conn->query($categoriesQuery);
$categories = $categoriesResult ? $categoriesResult->fetch_all(MYSQLI_ASSOC) : [];

$productImages = getStoreProductPlaceholderImages();

function getProductImage($product, $productImages) {
    return getStoreProductImage($product, $productImages);
}

function formatPriceAmount($amount) {
    return '&#8358;' . number_format((float) $amount);
}

function getProductUrl($product) {
    if (!empty($product['slug'])) {
        return 'product-detail.php?slug=' . urlencode($product['slug']);
    }
    return 'product-detail.php?id=' . (int)($product['id'] ?? 0);
}

$storeCategoryShowcase = [
    [
        'label' => 'Watches',
        'query' => 'Watches',
        'icon' => 'bi-watch',
        'subtext' => 'Men, Women, Unisex - Classic, Luxury, Smart',
        'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=1200&q=80'
    ],
    [
        'label' => 'Rings',
        'query' => 'Rings',
        'icon' => 'bi-gem',
        'subtext' => 'Men, Women, Unisex - Classic, Luxury, Smart',
        'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=1200&q=80'
    ],
    [
        'label' => 'Earrings',
        'query' => 'Earrings',
        'icon' => 'bi-stars',
        'subtext' => 'Statement, everyday, and occasion pairs',
        'image' => 'https://images.unsplash.com/photo-1627293509201-cd0f7d4ea2a4?w=1200&q=80'
    ],
    [
        'label' => 'Glasses',
        'query' => 'Glasses',
        'icon' => 'bi-eyeglasses',
        'subtext' => 'Men, Women, Unisex - Classic, Luxury, Smart',
        'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=1200&q=80'
    ],
    [
        'label' => 'Chains',
        'query' => 'Chains',
        'icon' => 'bi-link-45deg',
        'subtext' => 'Men, Women, Unisex - Classic, Luxury, Smart',
        'image' => 'https://images.unsplash.com/photo-1617038220319-276d3cfab638?w=1200&q=80'
    ]
];

$categoryCountMap = [];
foreach ($categories as $categoryRow) {
    $key = strtolower(trim((string)($categoryRow['category'] ?? '')));
    if ($key !== '') {
        $categoryCountMap[$key] = (int)($categoryRow['count'] ?? 0);
    }
}

foreach ($storeCategoryShowcase as &$categoryCard) {
    $countKey = strtolower(trim((string)$categoryCard['query']));
    $categoryCard['count'] = $categoryCountMap[$countKey] ?? 0;
}
unset($categoryCard);

$totalProductsResult = $conn->query("SELECT COUNT(*) AS total FROM products WHERE status = 'active'");
$totalActiveProducts = ($totalProductsResult && $totalProductsResult->num_rows > 0)
    ? (int) ($totalProductsResult->fetch_assoc()['total'] ?? 0)
    : 0;

$priceDealsGrid = !empty($priceDeals) ? array_slice($priceDeals, 0, 8) : array_slice($featuredProducts, 0, 8);
$trendingGrid = !empty($latestProducts) ? array_slice($latestProducts, 0, 8) : array_slice($featuredProducts, 0, 8);

$siteDisplayName = getSiteDisplayName(SITE_NAME);
$homeHeroTitle = 'Welcome to ' . $siteDisplayName;
$homeHeroSubtitle = getSetting(
    'hero_subtitle',
    'Shop watches, rings, earrings, glasses, and chains in one trusted store. Fast delivery, secure checkout, and premium products.'
);
require_once 'includes/header.php';
?>

<style>
    html,
    body {
        overflow-x: hidden;
        max-width: 100vw;
    }

    .store-home-hero {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .store-home-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(5, 10, 25, 0.08), rgba(10, 15, 30, 0.05), rgba(5, 10, 25, 0.1));
    }

    .store-home-category-card {
        border: 1px solid #e2e8f0;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        background: #ffffff;
    }

    .store-home-category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.1);
        border-color: #d4af37;
    }

    .store-home-category-image {
        transition: transform 0.55s ease;
    }

    .store-home-category-card:hover .store-home-category-image {
        transform: scale(1.06);
    }

    .store-product-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .store-product-card:hover {
        transform: translateY(-6px);
        border-color: #d4af37;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.09);
    }

    .store-product-image {
        transition: transform 0.5s ease;
    }

    .store-product-card:hover .store-product-image {
        transform: scale(1.06);
    }

    .store-section-title {
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 767px) {
        .store-mobile-simple-hide {
            display: none;
        }

        .store-home-hero-overlay {
            background: linear-gradient(135deg, rgba(5, 10, 25, 0.06), rgba(10, 15, 30, 0.03), rgba(5, 10, 25, 0.08));
        }

        .store-home-hero .store-mobile-hero-wrap {
            min-height: 62vh;
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
            justify-content: center;
            text-align: center;
        }

        .store-home-hero .store-mobile-hero-wrap .max-w-3xl {
            margin-left: auto;
            margin-right: auto;
        }
    }
</style>

<!-- Hero -->
<section class="site-hero-bg store-home-hero relative overflow-hidden">
    <div class="store-home-hero-overlay"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="store-mobile-hero-wrap min-h-[68vh] md:min-h-[72vh] flex items-center">
            <div class="max-w-3xl text-white md:mx-auto md:text-center" data-aos="fade-up">
                <p class="store-mobile-simple-hide text-gold-300 text-xs sm:text-sm font-semibold tracking-[0.2em] uppercase mb-4">
                    Premium Lifestyle Store
                </p>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-playfair font-bold leading-tight">
                    <?php echo htmlspecialchars($homeHeroTitle); ?>
                </h1>
                <p class="text-slate-200 text-sm sm:text-base md:text-lg mt-5 max-w-2xl leading-relaxed md:mx-auto">
                    <?php echo htmlspecialchars($homeHeroSubtitle); ?>
                </p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3 md:justify-center">
                    <a href="products.php"
                       class="inline-flex items-center justify-center gap-2 px-9 py-3.5 md:px-11 md:py-4 md:min-w-[220px] bg-gradient-to-r from-gold-500 to-gold-400 text-slate-900 font-semibold rounded-full hover:shadow-lg hover:shadow-gold-500/30 transition">
                        <i class="bi bi-bag-check"></i>
                        Shop Now
                    </a>
                </div>

                <div class="store-mobile-simple-hide mt-7 inline-flex items-center gap-3 rounded-full border border-white/20 bg-white/10 px-5 py-2.5 md:mx-auto">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    <span class="text-sm text-slate-200"><?php echo $totalActiveProducts; ?>+ active products ready to order</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section id="store-categories" class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-10" data-aos="fade-up">
            <p class="store-section-title text-gold-600 text-xs font-semibold mb-3">Shop Categories</p>
            <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Everything In One Store</h2>
            <p class="text-slate-600 mt-3">From jewelry to fashion accessories, browse categories in a clean, conversion-focused storefront pattern.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <?php foreach ($storeCategoryShowcase as $index => $categoryCard): ?>
                <a href="products.php?category=<?php echo urlencode($categoryCard['query']); ?>"
                   class="store-home-category-card rounded-3xl overflow-hidden block"
                   data-aos="fade-up"
                   data-aos-delay="<?php echo ($index % 4) * 70; ?>">
                    <div class="relative h-40 sm:h-48">
                        <img src="<?php echo htmlspecialchars($categoryCard['image']); ?>"
                             alt="<?php echo htmlspecialchars($categoryCard['label']); ?>"
                             class="store-home-category-image w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/15 to-transparent"></div>
                        <div class="absolute top-3 left-3 w-9 h-9 rounded-full bg-white/90 text-slate-800 flex items-center justify-center">
                            <i class="bi <?php echo htmlspecialchars($categoryCard['icon']); ?>"></i>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-slate-900 font-semibold"><?php echo htmlspecialchars($categoryCard['label']); ?></h3>
                        <p class="text-slate-600 text-sm mt-1">
                            <?php echo $categoryCard['count'] > 0 ? (int)$categoryCard['count'] . ' products' : 'Explore collection'; ?>
                        </p>
                        <?php if (!empty($categoryCard['subtext'])): ?>
                            <p class="text-slate-500 text-xs mt-1"><?php echo htmlspecialchars($categoryCard['subtext']); ?></p>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Price Deals -->
<section class="py-12 md:py-14 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div data-aos="fade-right">
                <p class="store-section-title text-gold-600 text-xs font-semibold mb-3">Price Deals</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Best Value Picks</h2>
            </div>
            <a href="products.php"
               class="inline-flex items-center gap-2 text-gold-700 font-semibold hover:text-gold-800 transition">
                See All Price Deals
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php if (!empty($priceDealsGrid)): ?>
                <?php foreach ($priceDealsGrid as $index => $product): ?>
                    <?php
                    $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                    $discount = $hasSale ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;
                    $productUrl = getProductUrl($product);
                    ?>
                    <article class="store-product-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 70; ?>">
                        <div class="relative h-52 overflow-hidden">
                            <a href="<?php echo $productUrl; ?>">
                                <img src="<?php echo getProductImage($product, $productImages); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="store-product-image w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80'">
                            </a>
                            <?php if ($hasSale): ?>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-rose-500 text-white text-xs font-semibold">
                                    Sale <?php echo $discount; ?>%
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500 mb-2"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                            <h3 class="text-slate-900 font-semibold line-clamp-2 min-h-[44px]">
                                <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                            </h3>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="text-lg font-bold text-slate-900"><?php echo formatPriceAmount($displayPrice); ?></span>
                                <?php if ($hasSale): ?>
                                    <span class="text-sm text-slate-400 line-through"><?php echo formatPriceAmount($product['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <button onclick="homeAddToCart(<?php echo (int)$product['id']; ?>)"
                                    class="mt-4 w-full py-2.5 rounded-xl bg-slate-900 text-white font-medium hover:bg-slate-800 transition">
                                Add to cart
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white text-center text-slate-600 p-8">
                    Price deals will appear here once products are added.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Trending Products -->
<section class="py-12 md:py-14 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div data-aos="fade-right">
                <p class="store-section-title text-gold-600 text-xs font-semibold mb-3">Trending Products</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Hot Right Now</h2>
            </div>
            <a href="products.php?sort=newest"
               class="inline-flex items-center gap-2 text-gold-700 font-semibold hover:text-gold-800 transition">
                See All Trending Products
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php if (!empty($trendingGrid)): ?>
                <?php foreach ($trendingGrid as $index => $product): ?>
                    <?php
                    $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                    $productUrl = getProductUrl($product);
                    ?>
                    <article class="store-product-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 70; ?>">
                        <div class="relative h-52 overflow-hidden">
                            <a href="<?php echo $productUrl; ?>">
                                <img src="<?php echo getProductImage($product, $productImages); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="store-product-image w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&q=80'">
                            </a>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-emerald-500 text-white text-xs font-semibold">
                                New
                            </span>
                        </div>

                        <div class="p-4">
                            <p class="text-xs uppercase tracking-wide text-slate-500 mb-2"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                            <h3 class="text-slate-900 font-semibold line-clamp-2 min-h-[44px]">
                                <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                            </h3>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="text-lg font-bold text-slate-900"><?php echo formatPriceAmount($displayPrice); ?></span>
                                <?php if ($hasSale): ?>
                                    <span class="text-sm text-slate-400 line-through"><?php echo formatPriceAmount($product['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-4 flex gap-2">
                                <button onclick="homeAddToCart(<?php echo (int)$product['id']; ?>)"
                                        class="flex-1 py-2.5 rounded-xl bg-gold-500 text-slate-900 font-semibold hover:bg-gold-400 transition">
                                    Add to cart
                                </button>
                                <button onclick="homeAddToWishlist(<?php echo (int)$product['id']; ?>)"
                                        class="w-11 rounded-xl border border-slate-300 hover:border-gold-400 hover:text-gold-600 transition">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full rounded-2xl border border-slate-200 bg-slate-50 text-center text-slate-600 p-8">
                    Trending products will appear here once products are added.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Strip -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-slate-800 p-7 md:p-10 text-white relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-gold-500/20 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <p class="text-gold-300 text-sm uppercase tracking-[0.12em] font-semibold mb-2">Store Experience</p>
                    <h2 class="text-2xl md:text-3xl font-playfair font-bold">From browsing to doorstep delivery - fast, secure, and stress-free shopping.</h2>
                </div>
                <a href="products.php"
                   class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-white text-slate-900 font-semibold hover:bg-gold-100 transition">
                    <i class="bi bi-bag"></i>
                    Shop Now
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function homeAddToCart(productId) {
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

function homeAddToWishlist(productId) {
    fetch('ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            product_id: Number(productId)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (typeof showNotification === 'function') {
            if (data.success) {
                showNotification('Product added to wishlist', 'success');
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
