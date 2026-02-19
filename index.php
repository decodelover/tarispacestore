<?php
$pageTitle = 'Premium Luxury Watches & Smartwatches';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Featured and latest products
$featuredQuery = "SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 8";
$featuredResult = $conn->query($featuredQuery);
$featuredProducts = $featuredResult ? $featuredResult->fetch_all(MYSQLI_ASSOC) : [];

$latestQuery = "SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 8";
$latestResult = $conn->query($latestQuery);
$latestProducts = $latestResult ? $latestResult->fetch_all(MYSQLI_ASSOC) : [];

$catalogQuery = "SELECT * FROM products WHERE status = 'active' ORDER BY featured DESC, created_at DESC LIMIT 12";
$catalogResult = $conn->query($catalogQuery);
$catalogProducts = $catalogResult ? $catalogResult->fetch_all(MYSQLI_ASSOC) : [];

// Categories with product counts
$categoriesQuery = "SELECT category, COUNT(*) as count FROM products WHERE category IS NOT NULL AND category != '' AND status = 'active' GROUP BY category ORDER BY count DESC LIMIT 8";
$categoriesResult = $conn->query($categoriesQuery);
$categories = $categoriesResult ? $categoriesResult->fetch_all(MYSQLI_ASSOC) : [];

// Home testimonials preview
$testimonialsQuery = "SELECT * FROM testimonials WHERE status = 'approved' ORDER BY featured DESC, created_at DESC LIMIT 3";
$testimonialsResult = $conn->query($testimonialsQuery);
$testimonials = $testimonialsResult ? $testimonialsResult->fetch_all(MYSQLI_ASSOC) : [];

// Store-level counters for hero stats
$totalProductsResult = $conn->query("SELECT COUNT(*) AS total FROM products WHERE status = 'active'");
$totalActiveProducts = ($totalProductsResult && $totalProductsResult->num_rows > 0)
    ? (int) ($totalProductsResult->fetch_assoc()['total'] ?? 0)
    : 0;
$totalCategories = count($categories);
$totalFeatured = count($featuredProducts);

$categoryIcons = [
    'smart watches' => 'bi-smartwatch',
    'luxury watches' => 'bi-gem',
    'classic watches' => 'bi-watch',
    'sports watches' => 'bi-stopwatch',
    'women watches' => 'bi-heart',
    'accessories' => 'bi-bag-heart',
    'default' => 'bi-grid-3x3-gap'
];

// Product placeholder images by category
$productImages = [
    'smart watches' => [
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&q=80',
        'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=1000&q=80',
        'https://images.unsplash.com/photo-1617043786394-f977fa12eddf?w=1000&q=80'
    ],
    'luxury watches' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=1000&q=80',
        'https://images.unsplash.com/photo-1548169874-53e85f753f1e?w=1000&q=80',
        'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=1000&q=80'
    ],
    'classic watches' => [
        'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?w=1000&q=80',
        'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=1000&q=80',
        'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=1000&q=80'
    ],
    'sports watches' => [
        'https://images.unsplash.com/photo-1557438159-51eec7a6c9e8?w=1000&q=80',
        'https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?w=1000&q=80',
        'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?w=1000&q=80'
    ],
    'women watches' => [
        'https://images.unsplash.com/photo-1518131672697-613becd4fab5?w=1000&q=80',
        'https://images.unsplash.com/photo-1537217547330-68c66b54d2e5?w=1000&q=80',
        'https://images.unsplash.com/photo-1549924231-f129b911e442?w=1000&q=80'
    ],
    'accessories' => [
        'https://images.unsplash.com/photo-1590736969955-71cc94901144?w=1000&q=80',
        'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?w=1000&q=80',
        'https://images.unsplash.com/photo-1585123334904-845d60e97b29?w=1000&q=80'
    ],
    'default' => [
        'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=1000&q=80',
        'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1000&q=80'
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
    return '&#8358;' . number_format((float) $amount);
}

function getProductUrl($product) {
    if (!empty($product['slug'])) {
        return 'product-detail.php?slug=' . urlencode($product['slug']);
    }

    return 'product-detail.php?id=' . (int)($product['id'] ?? 0);
}

$heroProducts = !empty($catalogProducts) ? array_slice($catalogProducts, 0, 3) : array_slice($latestProducts, 0, 3);
$featuredGrid = !empty($featuredProducts) ? array_slice($featuredProducts, 0, 8) : array_slice($catalogProducts, 0, 8);
$latestGrid = !empty($latestProducts) ? array_slice($latestProducts, 0, 8) : array_slice($catalogProducts, 0, 8);
$catalogGrid = !empty($catalogProducts) ? array_slice($catalogProducts, 0, 12) : array_slice($latestProducts, 0, 12);

$homeHeroTitle = getSetting('hero_title', 'A Modern Watch Store');
$homeHeroTagline = getSetting('site_tagline', 'Built for Everyday Luxury');
$homeHeroSubtitle = getSetting('hero_subtitle', 'Discover premium smart, classic, and luxury watches with professional support, fast delivery, and a trusted product catalog designed to help you choose quickly.');

if (empty($categories)) {
    $categories = [
        ['category' => 'Smart Watches', 'count' => 0],
        ['category' => 'Luxury Watches', 'count' => 0],
        ['category' => 'Classic Watches', 'count' => 0],
        ['category' => 'Sports Watches', 'count' => 0],
        ['category' => 'Women Watches', 'count' => 0],
        ['category' => 'Accessories', 'count' => 0]
    ];
}

require_once 'includes/header.php';
?>

<style>
    html,
    body {
        overflow-x: hidden;
        max-width: 100vw;
    }

    .home-hero {
        background: linear-gradient(140deg, #090f1c 0%, #111827 48%, #1f2937 100%);
    }

    .home-hero-grid {
        min-height: 58vh;
    }

    .hero-orb {
        position: absolute;
        border-radius: 999px;
        filter: blur(70px);
        pointer-events: none;
    }

    .hero-orb--one {
        width: 280px;
        height: 280px;
        top: 2rem;
        right: 10%;
        background: rgba(212, 175, 55, 0.22);
    }

    .hero-orb--two {
        width: 360px;
        height: 360px;
        bottom: -80px;
        left: -40px;
        background: rgba(148, 163, 184, 0.18);
    }

    .hero-glass {
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .hero-kicker {
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .hero-stat-card {
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(15, 23, 42, 0.45);
    }

    .section-eyebrow {
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .home-card {
        border: 1px solid #e2e8f0;
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }

    .home-card:hover {
        transform: translateY(-8px);
        border-color: #d4af37;
        box-shadow: 0 24px 45px rgba(15, 23, 42, 0.1);
    }

    .home-product-image {
        transition: transform 0.6s ease;
    }

    .home-card:hover .home-product-image {
        transform: scale(1.06);
    }

    .dark-card {
        border: 1px solid rgba(148, 163, 184, 0.28);
        background: rgba(15, 23, 42, 0.46);
        transition: transform 0.35s ease, border-color 0.35s ease;
    }

    .dark-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212, 175, 55, 0.58);
    }

    .category-card {
        border: 1px solid #e2e8f0;
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .category-card:hover {
        transform: translateY(-5px);
        border-color: #d4af37;
    }

    .catalog-item {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .catalog-item:hover {
        transform: translateY(-4px);
        border-color: #d4af37;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 1024px) {
        .home-hero-grid {
            min-height: auto;
        }
    }

    @media (max-width: 640px) {
        .hero-chip-shift-mobile {
            margin-left: 0.55rem;
        }
    }
</style>

<!-- Hero -->
<section class="home-hero relative overflow-hidden">
    <div class="hero-orb hero-orb--one"></div>
    <div class="hero-orb hero-orb--two"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="home-hero-grid grid lg:grid-cols-[1.12fr_0.88fr] gap-10 items-center py-10 md:py-12">
            <div data-aos="fade-right">
                <p class="hero-kicker text-gold-300 text-xs sm:text-sm font-semibold mb-5">Curated Since 2017</p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-playfair font-bold text-white leading-tight">
                    <?php echo htmlspecialchars($homeHeroTitle); ?>
                    <span class="gradient-text block mt-1"><?php echo htmlspecialchars($homeHeroTagline); ?></span>
                </h1>
                <p class="text-slate-300 text-base md:text-lg mt-6 max-w-2xl leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($homeHeroSubtitle)); ?>
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="products.php"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 bg-gradient-to-r from-gold-500 to-gold-400 text-slate-900 font-semibold rounded-full hover:shadow-lg hover:shadow-gold-500/30 transition">
                        <i class="bi bi-bag-fill"></i>
                        Shop Collection
                    </a>
                    <a href="#new-arrivals"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 border border-gold-400 text-gold-200 rounded-full font-medium hover:bg-gold-500 hover:text-slate-900 transition">
                        <i class="bi bi-stars"></i>
                        View New Arrivals
                    </a>
                </div>

                <div class="hidden md:grid md:grid-cols-3 gap-3 mt-8">
                    <div class="hero-stat-card rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white"><?php echo max($totalActiveProducts, 0); ?>+</p>
                        <p class="text-slate-300 text-sm mt-1">Active products</p>
                    </div>
                    <div class="hero-stat-card rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white"><?php echo max($totalCategories, 0); ?></p>
                        <p class="text-slate-300 text-sm mt-1">Product categories</p>
                    </div>
                    <div class="hero-stat-card rounded-2xl p-4">
                        <p class="text-2xl font-bold text-white"><?php echo max($totalFeatured, 0); ?></p>
                        <p class="text-slate-300 text-sm mt-1">Featured picks</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
                        <?php
                        $chipName = strtolower(trim((string)($cat['category'] ?? '')));
                        $shiftChip = in_array($chipName, ['luxury watches', 'classic watches'], true);
                        ?>
                        <a href="products.php?category=<?php echo urlencode($cat['category']); ?>"
                           class="hero-glass px-4 py-2 rounded-full text-sm text-slate-100 hover:text-gold-300 transition <?php echo $shiftChip ? 'hero-chip-shift-mobile' : ''; ?>">
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div data-aos="fade-left" class="space-y-4">
                <div class="hero-glass rounded-3xl p-5 md:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-white font-semibold">Top picks this week</p>
                            <p class="text-slate-300 text-sm">Ready to ship selections</p>
                        </div>
                        <a href="products.php?featured=1" class="text-gold-300 text-sm font-medium hover:text-gold-200 transition">See all</a>
                    </div>

                    <div class="space-y-3">
                        <?php if (!empty($heroProducts)): ?>
                            <?php foreach ($heroProducts as $heroItem): ?>
                                <?php
                                $heroPrice = ($heroItem['sale_price'] && $heroItem['sale_price'] < $heroItem['price'])
                                    ? $heroItem['sale_price']
                                    : $heroItem['price'];
                                $heroUrl = getProductUrl($heroItem);
                                ?>
                                <a href="<?php echo $heroUrl; ?>" class="block rounded-2xl border border-white/10 bg-slate-900/45 p-3 hover:border-gold-400/70 transition">
                                    <div class="flex items-center gap-3">
                                        <img src="<?php echo getProductImage($heroItem, $productImages); ?>"
                                             alt="<?php echo htmlspecialchars($heroItem['name']); ?>"
                                             class="w-16 h-16 rounded-xl object-cover"
                                             onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80'">
                                        <div class="min-w-0">
                                            <p class="text-slate-200 text-xs uppercase tracking-wide"><?php echo htmlspecialchars($heroItem['category'] ?? 'Collection'); ?></p>
                                            <h3 class="text-white font-semibold truncate"><?php echo htmlspecialchars($heroItem['name']); ?></h3>
                                            <p class="text-gold-300 text-sm mt-1"><?php echo formatPriceAmount($heroPrice); ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-slate-300 text-sm">Products will appear here once your catalog is populated.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="hero-glass rounded-2xl p-4">
                        <p class="text-slate-300 text-xs uppercase tracking-wide">Delivery</p>
                        <p class="text-white font-semibold mt-1">Fast Nationwide Shipping</p>
                    </div>
                    <div class="hero-glass rounded-2xl p-4">
                        <p class="text-slate-300 text-xs uppercase tracking-wide">Warranty</p>
                        <p class="text-white font-semibold mt-1">Verified Product Support</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Signals -->
<section class="bg-white border-b border-slate-100">
    <div class="container mx-auto px-4 py-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Authentic Products</h3>
                    <p class="text-sm text-slate-600 mt-1">Only vetted and quality-checked inventory.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-truck"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Fast Delivery</h3>
                    <p class="text-sm text-slate-600 mt-1">Reliable dispatch and tracking for every order.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">Secure Checkout</h3>
                    <p class="text-sm text-slate-600 mt-1">Safe payment flow with clear order history.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-headset"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900">After-Sales Care</h3>
                    <p class="text-sm text-slate-600 mt-1">Responsive support for product and order needs.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="featured-collection" class="py-10 md:py-12 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div data-aos="fade-right">
                <p class="section-eyebrow text-gold-600 text-xs font-semibold mb-3">Editor Selection</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Featured Products</h2>
                <p class="text-slate-600 mt-2">High-demand pieces selected for style, performance, and value.</p>
            </div>
            <a href="products.php?featured=1" class="inline-flex items-center gap-2 text-gold-700 font-semibold hover:text-gold-800 transition">
                Browse featured catalog
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php if (!empty($featuredGrid)): ?>
                <?php foreach ($featuredGrid as $index => $product): ?>
                    <?php
                    $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                    $discount = $hasSale ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;
                    $productUrl = getProductUrl($product);
                    ?>
                    <article class="home-card rounded-3xl overflow-hidden bg-white" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 70; ?>">
                        <div class="relative h-64 overflow-hidden">
                            <a href="<?php echo $productUrl; ?>">
                                <img src="<?php echo getProductImage($product, $productImages); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="home-product-image w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80'">
                            </a>
                            <?php if ($hasSale): ?>
                                <span class="absolute top-3 left-3 px-3 py-1 bg-rose-500 text-white text-xs font-semibold rounded-full">
                                    <?php echo $discount; ?>% OFF
                                </span>
                            <?php endif; ?>
                            <button onclick="homeAddToWishlist(<?php echo (int)$product['id']; ?>)"
                                    class="absolute top-3 right-3 w-9 h-9 bg-white/95 rounded-full flex items-center justify-center text-slate-700 hover:text-gold-600 transition">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-wide text-slate-500 mb-2"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                            <h3 class="text-slate-900 font-semibold leading-snug min-h-[48px]">
                                <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h3>
                            <div class="mt-4 flex items-center gap-2">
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
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <article class="home-card rounded-3xl overflow-hidden bg-white">
                        <div class="h-64 bg-slate-100 flex items-center justify-center text-slate-400">
                            <i class="bi bi-image text-4xl"></i>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-wide text-slate-500 mb-2">Collection</p>
                            <h3 class="text-slate-900 font-semibold">Featured product will appear here</h3>
                        </div>
                    </article>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categories -->
<section id="categories" class="py-10 md:py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div data-aos="fade-right">
                <p class="section-eyebrow text-gold-600 text-xs font-semibold mb-3">Shop By Category</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Find What Fits Your Style</h2>
                <p class="text-slate-600 mt-2">Navigate quickly through curated watch categories and accessories.</p>
            </div>
            <a href="products.php" class="inline-flex items-center gap-2 text-gold-700 font-semibold hover:text-gold-800 transition">
                View all products
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach (array_slice($categories, 0, 8) as $index => $cat): ?>
                <?php $icon = $categoryIcons[strtolower($cat['category'])] ?? $categoryIcons['default']; ?>
                <a href="products.php?category=<?php echo urlencode($cat['category']); ?>"
                   class="category-card rounded-2xl p-5 block"
                   data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 80; ?>">
                    <div class="w-12 h-12 rounded-xl bg-gold-100 text-gold-600 flex items-center justify-center mb-4">
                        <i class="<?php echo $icon; ?> text-xl"></i>
                    </div>
                    <h3 class="text-slate-900 font-semibold text-lg"><?php echo htmlspecialchars($cat['category']); ?></h3>
                    <p class="text-sm text-slate-600 mt-1"><?php echo (int)$cat['count']; ?> products</p>
                    <div class="mt-4 text-gold-700 text-sm font-medium inline-flex items-center gap-1">
                        Browse
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section id="new-arrivals" class="py-10 md:py-12 bg-slate-950 text-white relative overflow-hidden">
    <div class="absolute -top-20 right-0 w-72 h-72 rounded-full bg-gold-500/20 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-28 left-0 w-80 h-80 rounded-full bg-sky-500/10 blur-3xl pointer-events-none"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div data-aos="fade-right">
                <p class="section-eyebrow text-gold-300 text-xs font-semibold mb-3">Just Added</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold">New Arrivals</h2>
                <p class="text-slate-300 mt-2">Fresh inventory and modern releases now available in-store.</p>
            </div>
            <a href="products.php?sort=newest" class="inline-flex items-center gap-2 text-gold-300 font-semibold hover:text-gold-200 transition">
                Explore new arrivals
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php if (!empty($latestGrid)): ?>
                <?php foreach ($latestGrid as $index => $product): ?>
                    <?php
                    $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                    $productUrl = getProductUrl($product);
                    ?>
                    <article class="dark-card rounded-3xl overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 70; ?>">
                        <div class="relative h-60 overflow-hidden">
                            <a href="<?php echo $productUrl; ?>">
                                <img src="<?php echo getProductImage($product, $productImages); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="home-product-image w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&q=80'">
                            </a>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500 text-white">New</span>
                        </div>
                        <div class="p-5">
                            <p class="text-xs uppercase tracking-wide text-slate-400 mb-2"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                            <h3 class="font-semibold text-slate-100 leading-snug min-h-[48px]">
                                <a href="<?php echo $productUrl; ?>" class="hover:text-gold-300 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                            </h3>
                            <div class="mt-4 flex items-center gap-2">
                                <span class="text-lg font-bold text-white"><?php echo formatPriceAmount($displayPrice); ?></span>
                                <?php if ($hasSale): ?>
                                    <span class="text-sm text-slate-500 line-through"><?php echo formatPriceAmount($product['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-4 flex gap-2">
                                <button onclick="homeAddToCart(<?php echo (int)$product['id']; ?>)"
                                        class="flex-1 py-2.5 rounded-xl bg-gold-500 text-slate-900 font-semibold hover:bg-gold-400 transition">
                                    Add to cart
                                </button>
                                <button onclick="homeAddToWishlist(<?php echo (int)$product['id']; ?>)"
                                        class="w-11 rounded-xl border border-slate-500 hover:border-gold-400 hover:text-gold-300 transition">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-slate-300 border border-white/10 rounded-2xl p-8">
                    New arrivals will appear once products are added.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Catalog Preview (More Products) -->
<section id="catalog-preview" class="py-10 md:py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div data-aos="fade-right">
                <p class="section-eyebrow text-gold-600 text-xs font-semibold mb-3">More Products</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Browse More From The Store</h2>
                <p class="text-slate-600 mt-2">A broader product snapshot so customers can see more options immediately.</p>
            </div>
            <a href="products.php" class="inline-flex items-center gap-2 text-gold-700 font-semibold hover:text-gold-800 transition">
                Open full catalog
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <?php if (!empty($catalogGrid)): ?>
                <?php foreach ($catalogGrid as $index => $product): ?>
                    <?php
                    $hasSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    $displayPrice = $hasSale ? $product['sale_price'] : $product['price'];
                    $productUrl = getProductUrl($product);
                    ?>
                    <article class="catalog-item rounded-2xl p-3" data-aos="fade-up" data-aos-delay="<?php echo ($index % 4) * 60; ?>">
                        <div class="flex gap-3">
                            <a href="<?php echo $productUrl; ?>" class="block w-24 h-24 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="<?php echo getProductImage($product, $productImages); ?>"
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&q=80'">
                            </a>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs uppercase tracking-wide text-slate-500"><?php echo htmlspecialchars($product['category'] ?? 'Collection'); ?></p>
                                <h3 class="text-slate-900 font-semibold text-sm mt-1 line-clamp-2">
                                    <a href="<?php echo $productUrl; ?>" class="hover:text-gold-700 transition"><?php echo htmlspecialchars($product['name']); ?></a>
                                </h3>
                                <p class="text-slate-900 font-bold text-sm mt-2"><?php echo formatPriceAmount($displayPrice); ?></p>
                                <?php if ($hasSale): ?>
                                    <p class="text-xs text-slate-400 line-through"><?php echo formatPriceAmount($product['price']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-slate-500 border border-slate-200 rounded-2xl p-8">
                    Product previews will appear when catalog items are available.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="py-10 md:py-12 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <p class="section-eyebrow text-gold-600 text-xs font-semibold mb-3">Customer Feedback</p>
            <h2 class="text-3xl md:text-4xl font-playfair font-bold text-slate-900">Trusted By Returning Customers</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <?php foreach ($testimonials as $index => $testimonial): ?>
                <article class="rounded-3xl border border-slate-200 bg-white p-6" data-aos="fade-up" data-aos-delay="<?php echo $index * 90; ?>">
                    <div class="flex items-center gap-1 text-gold-500 mb-4">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i <= (int)$testimonial['rating'] ? 'text-gold-500' : 'text-slate-300'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-slate-700 leading-relaxed">"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
                    <div class="mt-5 flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-gold-500 text-white font-semibold flex items-center justify-center">
                            <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900"><?php echo htmlspecialchars($testimonial['name']); ?></p>
                            <p class="text-xs text-slate-500">Verified customer</p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Final CTA -->
<section class="py-10 md:py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl p-7 md:p-9 bg-gradient-to-r from-slate-950 via-slate-900 to-slate-800 text-white relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-gold-500/20 blur-3xl pointer-events-none"></div>
            <div class="max-w-3xl relative z-10">
                <p class="section-eyebrow text-gold-300 text-xs font-semibold mb-3">Ready To Shop</p>
                <h2 class="text-3xl md:text-4xl font-playfair font-bold">Upgrade Your Wristwear With A Better Product Selection</h2>
                <p class="text-slate-300 mt-3 max-w-2xl">
                    Explore the full catalog, compare styles, and place your order in minutes with secure checkout.
                </p>
                <div class="mt-7 flex flex-col sm:flex-row gap-3">
                    <a href="products.php"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-gold-500 text-slate-900 font-semibold hover:bg-gold-400 transition">
                        <i class="bi bi-bag-check"></i>
                        Start Shopping
                    </a>
                    <a href="contact.php"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full border border-slate-300/50 hover:border-gold-300 hover:text-gold-200 transition">
                        <i class="bi bi-chat-dots"></i>
                        Talk to support
                    </a>
                </div>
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
