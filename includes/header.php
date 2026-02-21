<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$homeTabPages = ['index'];
$productsTabPages = ['products', 'product-detail', 'search'];
$cartTabPages = ['cart', 'checkout', 'payment'];
$profileTabPages = ['login', 'register', 'forgot-password', 'reset-password', 'verify-email', 'dashboard', 'profile', 'orders', 'order-detail', 'notifications', 'addresses', 'change-password', 'update-profile', 'cancel-order', 'delete-account'];

$isHomeTabActive = in_array($currentPage, $homeTabPages, true);
$isProductsTabActive = in_array($currentPage, $productsTabPages, true);
$isCartTabActive = in_array($currentPage, $cartTabPages, true);
$isProfileTabActive = in_array($currentPage, $profileTabPages, true);

$profileTabHref = isLoggedIn() ? SITE_URL . '/user/dashboard.php' : SITE_URL . '/login.php';

$siteName = getSiteDisplayName(SITE_NAME);
[$siteNamePrimary, $siteNameSecondary] = getSiteNameParts(SITE_NAME);
$siteEmail = getSetting('site_email', ADMIN_EMAIL);
$sitePhone = getSetting('site_phone', '+2348000000000');
$sitePhoneHref = formatPhoneLink($sitePhone);
$siteDescription = getSetting('site_description', 'Premium jewelry store for watches, rings, earrings, glasses, and chains.');
$shippingThreshold = (float) getSetting('free_shipping_threshold', '0');
$shippingAnnouncement = $shippingThreshold > 0
    ? 'Free Shipping on Orders Over ' . formatPrice($shippingThreshold)
    : 'Fast Nationwide Shipping';
$whatsAppNumber = getSetting('social_whatsapp', $sitePhone);
$whatsAppLink = formatWhatsAppLink($whatsAppNumber);
$isLocalEnvironment =
    stripos(SITE_URL, 'localhost') !== false ||
    stripos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false ||
    ($_SERVER['HTTP_HOST'] ?? '') === '127.0.0.1';
$requestCacheVersion = $isLocalEnvironment ? (string) time() : null;
$globalHeroImagePath = __DIR__ . '/../uploads/hero image.jpg';
$globalHeroImageVersion = file_exists($globalHeroImagePath)
    ? ($requestCacheVersion ?? (string) filemtime($globalHeroImagePath))
    : ($requestCacheVersion ?? date('YmdHis'));
$globalHeroImageUrl = file_exists($globalHeroImagePath)
    ? SITE_URL . '/uploads/' . rawurlencode('hero image.jpg') . '?v=' . $globalHeroImageVersion
    : 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=1800&q=80';
$mainCssPath = __DIR__ . '/../assets/css/style.css';
$mainCssUrl = 'assets/css/style.css';
if (file_exists($mainCssPath)) {
    $mainCssUrl .= '?v=' . ($requestCacheVersion ?? (string) filemtime($mainCssPath));
}

if ($isLocalEnvironment) {
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

$categoryIconMap = getStoreCategoryIconMap();

$navCategories = [];
$allowedNavCategories = getStoreCategoryOptions();
$navCategoriesResult = @$conn->query("SELECT DISTINCT category FROM products WHERE status = 'active' AND category IS NOT NULL AND category != '' ORDER BY category ASC LIMIT 6");
if ($navCategoriesResult instanceof mysqli_result) {
    while ($row = $navCategoriesResult->fetch_assoc()) {
        if (in_array($row['category'], $allowedNavCategories, true)) {
            $navCategories[] = $row['category'];
        }
    }
}

if (empty($navCategories)) {
    $navCategories = $allowedNavCategories;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . $siteName : $siteName; ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#FFD700',
                            400: '#FFD700',
                            500: '#D4AF37',
                            600: '#B4941F',
                            700: '#92741B',
                            800: '#785E17',
                            900: '#5c4813'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        playfair: ['Playfair Display', 'serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'blob': 'blob 7s infinite',
                        'shimmer': 'shimmer 2s infinite',
                        'pulse-gold': 'pulse-gold 2s infinite',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'slide-down': 'slideDown 0.6s ease-out',
                        'fade-in': 'fadeIn 0.8s ease-out',
                        'bounce-slow': 'bounce 3s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(5deg)' }
                        },
                        blob: {
                            '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                            '25%': { transform: 'translate(20px, -50px) scale(1.1)' },
                            '50%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '75%': { transform: 'translate(50px, 50px) scale(1.05)' }
                        },
                        shimmer: {
                            '0%, 100%': { opacity: 1 },
                            '50%': { opacity: 0.5 }
                        },
                        'pulse-gold': {
                            '0%, 100%': { boxShadow: '0 0 0 0 rgba(212, 175, 55, 0.4)' },
                            '50%': { boxShadow: '0 0 0 20px rgba(212, 175, 55, 0)' }
                        },
                        slideUp: {
                            from: { opacity: 0, transform: 'translateY(30px)' },
                            to: { opacity: 1, transform: 'translateY(0)' }
                        },
                        slideDown: {
                            from: { opacity: 0, transform: 'translateY(-30px)' },
                            to: { opacity: 1, transform: 'translateY(0)' }
                        },
                        fadeIn: {
                            from: { opacity: 0 },
                            to: { opacity: 1 }
                        }
                    }
                }
            }
        }
    </script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars($mainCssUrl, ENT_QUOTES); ?>">

    <style>
        :root {
            --site-hero-image: url('<?php echo htmlspecialchars($globalHeroImageUrl, ENT_QUOTES); ?>');
        }

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-playfair { font-family: 'Playfair Display', serif; }

        .site-hero-bg {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background: transparent !important;
        }

        .site-hero-bg::before {
            content: '';
            position: absolute;
            inset: -14px;
            background-image: var(--site-hero-image);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(4px);
            transform: scale(1.06);
            z-index: -2;
        }

        .site-hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(5, 10, 25, 0.3), rgba(10, 15, 30, 0.18));
            z-index: -1;
        }

        /* Smooth Scrolling */
        html { scroll-behavior: smooth; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #D4AF37; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #B4941F; }

        /* Navigation Underline Animation */
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #D4AF37, #FFD700);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }

        /* Glass Morphism Effect */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #D4AF37, #FFD700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Button Glow */
        .btn-glow {
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.5);
            transform: translateY(-2px);
        }

        /* Card Hover Effect */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(212, 175, 55, 0.15);
        }

        /* Image Zoom */
        .img-zoom { overflow: hidden; }
        .img-zoom img { transition: transform 0.5s ease; }
        .img-zoom:hover img { transform: scale(1.1); }

        /* Floating Animation */
        .floating { animation: float 6s ease-in-out infinite; }
        .floating-delay-1 { animation-delay: 1s; }
        .floating-delay-2 { animation-delay: 2s; }
        .floating-delay-3 { animation-delay: 3s; }

        /* Dropdown Menu */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Mobile Menu Bottom Sheet */
        .mobile-menu {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .mobile-menu.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .mobile-menu-sheet {
            transform: translateY(102%);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .mobile-menu.active .mobile-menu-sheet {
            transform: translateY(0);
        }

        /* Page Transition */
        .page-enter { animation: fadeIn 0.5s ease-out; }

        .ios-tabbar-shell { display: none; }

        @media (max-width: 1023px) {
            body {
                padding-bottom: calc(92px + env(safe-area-inset-bottom));
            }

            .glass {
                background: rgba(255, 255, 255, 0.86);
                backdrop-filter: blur(16px) saturate(150%);
                -webkit-backdrop-filter: blur(16px) saturate(150%);
                border-bottom: 1px solid rgba(148, 163, 184, 0.24);
                box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            }

            .ios-mobile-topbar {
                height: 66px;
                position: relative;
            }

            .ios-mobile-title {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                color: #0f172a;
                font-size: 0.9rem;
                font-weight: 700;
                letter-spacing: 0.01em;
                pointer-events: none;
                white-space: nowrap;
            }

            .ios-mobile-brand {
                width: 2.15rem;
                height: 2.15rem;
                border-radius: 999px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #d4af37, #ffd700);
                color: #ffffff;
                font-family: 'Playfair Display', serif;
                font-size: 1rem;
                font-weight: 700;
                box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
            }

            .ios-mobile-btn {
                width: 2.15rem;
                height: 2.15rem;
                border-radius: 999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(255, 255, 255, 0.9);
                border: 1px solid rgba(148, 163, 184, 0.35);
                color: #334155;
                transition: all 0.2s ease;
            }

            .ios-mobile-btn:hover {
                color: #b4941f;
                border-color: rgba(212, 175, 55, 0.45);
            }

            #search-overlay {
                padding: 0.9rem 0.9rem 1rem;
                border-top: 1px solid rgba(148, 163, 184, 0.24);
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }

            #search-overlay form input {
                border-width: 1px;
                border-color: #cbd5e1;
                border-radius: 14px;
                font-size: 0.95rem;
                padding: 0.78rem 2.7rem 0.78rem 0.9rem;
            }

            #search-overlay form button {
                right: 0.45rem;
                width: 2rem;
                height: 2rem;
                padding: 0;
                border-radius: 999px;
            }

            #search-overlay .mt-4 {
                margin-top: 0.65rem;
            }

            .mobile-menu {
                background: rgba(15, 23, 42, 0.32);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
            }

            .mobile-menu-sheet {
                width: 100%;
                max-height: min(84vh, 760px);
                border-radius: 1.6rem 1.6rem 0 0;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(14px) saturate(150%);
                -webkit-backdrop-filter: blur(14px) saturate(150%);
                border-top: 1px solid rgba(148, 163, 184, 0.25);
                box-shadow: 0 -14px 42px rgba(15, 23, 42, 0.2);
            }

            .mobile-sheet-handle {
                width: 46px;
                height: 4px;
                border-radius: 999px;
                background: #cbd5e1;
                margin: 0 auto;
            }

            .ios-tabbar-shell {
                display: block;
                position: fixed;
                left: 0;
                right: 0;
                bottom: calc(8px + env(safe-area-inset-bottom));
                z-index: 65;
                pointer-events: none;
            }

            .ios-tabbar {
                pointer-events: auto;
                margin: 0 auto;
                width: calc(100% - 1.25rem);
                max-width: 460px;
                border-radius: 26px;
                padding: 0.45rem 0.55rem;
                background: rgba(255, 255, 255, 0.88);
                backdrop-filter: blur(14px) saturate(150%);
                -webkit-backdrop-filter: blur(14px) saturate(150%);
                border: 1px solid rgba(148, 163, 184, 0.35);
                box-shadow: 0 18px 40px rgba(15, 23, 42, 0.22);
            }

            .ios-tab-link {
                min-width: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.15rem;
                border-radius: 18px;
                padding: 0.45rem 0.2rem;
                color: #475569;
                font-size: 0.66rem;
                font-weight: 600;
                transition: all 0.2s ease;
                text-align: center;
            }

            .ios-tab-link i {
                font-size: 1.15rem;
                line-height: 1;
            }

            .ios-tab-link.active {
                color: #111827;
                background: linear-gradient(135deg, rgba(212, 175, 55, 0.26), rgba(255, 255, 255, 0.95));
                box-shadow: inset 0 0 0 1px rgba(212, 175, 55, 0.3);
            }

            .ios-tab-link:not(.active):hover {
                color: #1f2937;
            }

            .ios-tab-badge {
                position: absolute;
                top: 0.1rem;
                right: calc(50% - 1.15rem);
                min-width: 1rem;
                height: 1rem;
                padding: 0 0.25rem;
                border-radius: 999px;
                background: #ef4444;
                color: #ffffff;
                font-size: 0.62rem;
                line-height: 1rem;
                text-align: center;
            }

            #mobile-menu.active ~ .ios-tabbar-shell {
                opacity: 0;
                visibility: hidden;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-white text-gray-800">

<!-- Announcement Bar -->
<div class="hidden lg:block fixed top-0 left-0 right-0 z-[60] bg-gradient-to-r from-gray-900 via-black to-gray-900 text-white py-2 text-sm">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1">
                    <i class="bi bi-envelope-fill text-gold-400"></i>
                    <a href="mailto:<?php echo htmlspecialchars($siteEmail); ?>" class="hover:text-gold-400 transition"><?php echo htmlspecialchars($siteEmail); ?></a>
                </span>
                <span class="hidden md:flex items-center gap-1">
                    <i class="bi bi-telephone-fill text-gold-400"></i>
                    <a href="tel:<?php echo htmlspecialchars($sitePhoneHref); ?>" class="hover:text-gold-400 transition"><?php echo htmlspecialchars($sitePhone); ?></a>
                </span>
            </div>
            <div class="flex items-center gap-1 text-gold-300">
                <i class="bi bi-truck animate-pulse"></i>
                <span><?php echo htmlspecialchars($shippingAnnouncement); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<header class="glass fixed top-0 lg:top-[40px] left-0 right-0 z-50 shadow-lg border-b border-gray-100">
    <nav class="container mx-auto px-4">
        <div class="hidden lg:flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>/index.php" class="flex items-center gap-3 group">
                <div class="w-12 h-12 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                    <span class="text-white font-playfair font-bold text-xl"><?php echo strtoupper(substr($siteNamePrimary, 0, 1)); ?></span>
                </div>
                <div class="hidden sm:block">
                    <span class="text-2xl font-playfair font-bold text-gray-900"><?php echo htmlspecialchars($siteNamePrimary); ?></span>
                    <?php if ($siteNameSecondary !== ''): ?>
                        <span class="text-2xl font-playfair font-bold gradient-text"><?php echo htmlspecialchars(' ' . $siteNameSecondary); ?></span>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="<?php echo SITE_URL; ?>/index.php" class="nav-link text-gray-700 hover:text-gold-500 font-medium transition <?php echo $currentPage === 'index' ? 'active text-gold-500' : ''; ?>">
                    Home
                </a>

                <div class="dropdown relative">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="nav-link text-gray-700 hover:text-gold-500 font-medium transition flex items-center gap-1 <?php echo $currentPage === 'products' ? 'active text-gold-500' : ''; ?>">
                        Shop <i class="bi bi-chevron-down text-xs"></i>
                    </a>
                    <div class="dropdown-menu absolute top-full left-0 bg-white rounded-xl shadow-2xl border border-gray-100 py-3 w-56 mt-2">
                        <a href="<?php echo SITE_URL; ?>/products.php" class="flex items-center gap-3 px-4 py-2 hover:bg-gold-50 transition">
                            <i class="bi bi-grid text-gold-500"></i> All Products
                        </a>
                        <?php foreach ($navCategories as $navCategory): ?>
                            <?php
                            $categoryKey = strtolower(trim((string) $navCategory));
                            $categoryIcon = $categoryIconMap[$categoryKey] ?? $categoryIconMap['default'];
                            ?>
                            <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo urlencode($navCategory); ?>" class="flex items-center gap-3 px-4 py-2 hover:bg-gold-50 transition">
                                <i class="bi <?php echo $categoryIcon; ?> text-gold-500"></i> <?php echo htmlspecialchars($navCategory); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?php echo SITE_URL; ?>/testimonial.php" class="nav-link text-gray-700 hover:text-gold-500 font-medium transition <?php echo $currentPage === 'testimonial' ? 'active text-gold-500' : ''; ?>">
                    Reviews
                </a>
                <a href="<?php echo SITE_URL; ?>/about.php" class="nav-link text-gray-700 hover:text-gold-500 font-medium transition <?php echo $currentPage === 'about' ? 'active text-gold-500' : ''; ?>">
                    About
                </a>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="nav-link text-gray-700 hover:text-gold-500 font-medium transition <?php echo $currentPage === 'contact' ? 'active text-gold-500' : ''; ?>">
                    Contact
                </a>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-3">
                <button onclick="toggleSearch()" class="p-2 text-gray-600 hover:text-gold-500 hover:bg-gold-50 rounded-full transition">
                    <i class="bi bi-search text-xl"></i>
                </button>

                <a href="wishlist.php" class="relative p-2 text-gray-600 hover:text-gold-500 hover:bg-gold-50 rounded-full transition hidden md:flex">
                    <i class="bi bi-heart text-xl"></i>
                    <span id="wishlist-count" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center hidden">0</span>
                </a>

                <a href="<?php echo SITE_URL; ?>/cart.php" class="relative p-2 text-gray-600 hover:text-gold-500 hover:bg-gold-50 rounded-full transition group">
                    <i class="bi bi-bag text-xl group-hover:animate-bounce"></i>
                    <span data-cart-count class="absolute -top-1 -right-1 w-5 h-5 bg-gold-500 text-white text-xs rounded-full flex items-center justify-center animate-pulse <?php echo $cartCount > 0 ? '' : 'hidden'; ?>">
                        <?php echo $cartCount > 0 ? $cartCount : '0'; ?>
                    </span>
                </a>

                <?php if(isLoggedIn()): ?>
                    <div class="dropdown relative hidden md:block">
                        <button class="flex items-center gap-2 p-2 text-gray-600 hover:text-gold-500 rounded-full transition">
                            <i class="bi bi-person-circle text-xl"></i>
                        </button>
                        <div class="dropdown-menu absolute right-0 top-full bg-white rounded-xl shadow-2xl border border-gray-100 py-3 w-48 mt-2">
                            <div class="px-4 py-2 border-b border-gray-100 mb-2">
                                <p class="font-medium text-gray-900"><?php echo $_SESSION['user_name'] ?? 'User'; ?></p>
                                <p class="text-sm text-gray-500"><?php echo $_SESSION['user_email'] ?? ''; ?></p>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="flex items-center gap-2 px-4 py-2 hover:bg-gold-50 transition">
                                <i class="bi bi-speedometer2 text-gold-500"></i> Dashboard
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/orders.php" class="flex items-center gap-2 px-4 py-2 hover:bg-gold-50 transition">
                                <i class="bi bi-box-seam text-gold-500"></i> My Orders
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/profile.php" class="flex items-center gap-2 px-4 py-2 hover:bg-gold-50 transition">
                                <i class="bi bi-person text-gold-500"></i> Profile
                            </a>
                            <hr class="my-2 border-gray-100">
                            <a href="<?php echo SITE_URL; ?>/logout.php" class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hidden md:flex items-center gap-2">
                        <a href="<?php echo SITE_URL; ?>/login.php" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-gold-600 font-medium transition">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a href="<?php echo SITE_URL; ?>/register.php" class="flex items-center gap-2 px-5 py-2 bg-gradient-to-r from-gold-500 to-gold-400 text-white rounded-full font-medium hover:shadow-lg hover:shadow-gold-500/30 transition btn-glow">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mobile iOS-style Top Bar -->
        <div class="lg:hidden ios-mobile-topbar flex items-center justify-between">
            <a href="<?php echo SITE_URL; ?>/index.php" class="z-10" aria-label="Go to home">
                <span class="ios-mobile-brand"><?php echo strtoupper(substr($siteNamePrimary, 0, 1)); ?></span>
            </a>

            <p class="ios-mobile-title font-playfair"><?php echo htmlspecialchars($siteName); ?></p>

            <div class="flex items-center gap-2 z-10">
                <button onclick="toggleSearch()" class="ios-mobile-btn" aria-label="Open search">
                    <i class="bi bi-search"></i>
                </button>
                <button onclick="toggleMobileMenu()" class="ios-mobile-btn" aria-label="Open menu">
                    <i class="bi bi-list text-xl" id="menu-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Search Overlay -->
    <div id="search-overlay" class="hidden absolute top-full left-0 right-0 bg-white shadow-2xl border-t border-gray-100 p-6">
        <div class="container mx-auto max-w-2xl">
            <form action="<?php echo SITE_URL; ?>/search.php" method="GET" class="relative">
                <input type="text" name="q" placeholder="Search for watches, rings, earrings, glasses, chains..."
                       class="w-full px-6 py-4 pr-14 text-lg border-2 border-gold-200 rounded-full focus:border-gold-500 focus:outline-none transition">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 p-2 bg-gold-500 text-white rounded-full hover:bg-gold-600 transition">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="text-sm text-gray-500">Popular:</span>
                <a href="<?php echo SITE_URL; ?>/products.php?search=men+classic+watches" class="text-sm px-3 py-1 bg-gold-50 text-gold-600 rounded-full hover:bg-gold-100 transition">Men Classic Watches</a>
                <a href="<?php echo SITE_URL; ?>/products.php?search=earrings" class="text-sm px-3 py-1 bg-gold-50 text-gold-600 rounded-full hover:bg-gold-100 transition">Earrings</a>
                <a href="<?php echo SITE_URL; ?>/products.php?search=rings" class="text-sm px-3 py-1 bg-gold-50 text-gold-600 rounded-full hover:bg-gold-100 transition">Rings</a>
                <a href="<?php echo SITE_URL; ?>/products.php?search=chains" class="text-sm px-3 py-1 bg-gold-50 text-gold-600 rounded-full hover:bg-gold-100 transition">Chains</a>
            </div>
        </div>
    </div>
</header>

<!-- Fixed header spacer -->
<div aria-hidden="true" class="h-[66px] lg:h-[120px]"></div>

<!-- Mobile Menu -->
<div id="mobile-menu" class="mobile-menu fixed inset-0 z-[60] lg:hidden">
    <div class="mobile-menu-sheet absolute bottom-0 left-0 right-0 overflow-y-auto">
        <div class="sticky top-0 bg-white/95 backdrop-blur-sm border-b border-slate-200 px-4 pt-3 pb-3 z-10">
            <div class="mobile-sheet-handle"></div>
            <div class="mt-3 flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-900">Quick Menu</p>
                <button onclick="toggleMobileMenu()" class="ios-mobile-btn" aria-label="Close menu">
                    <i class="bi bi-x-lg text-base"></i>
                </button>
            </div>
        </div>

        <?php if(isLoggedIn()): ?>
            <div class="mx-4 mt-4 p-4 rounded-2xl bg-gold-50 border border-gold-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold">
                        <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div>
                        <p class="font-medium text-slate-900"><?php echo $_SESSION['user_name'] ?? 'User'; ?></p>
                        <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="text-sm text-gold-700">View dashboard</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <nav class="px-4 py-4 space-y-2">
            <a href="<?php echo SITE_URL; ?>/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'index' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-house text-lg"></i> Home
            </a>
            <a href="<?php echo SITE_URL; ?>/products.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'products' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-grid text-lg"></i> Products
            </a>

            <a href="<?php echo SITE_URL; ?>/cart.php" class="flex items-center justify-between px-4 py-3 rounded-xl <?php echo $currentPage === 'cart' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <span class="flex items-center gap-3">
                    <i class="bi bi-bag text-lg"></i> Shopping Cart
                </span>
                <span data-cart-count class="w-6 h-6 bg-gold-500 text-white text-xs rounded-full flex items-center justify-center <?php echo $cartCount > 0 ? '' : 'hidden'; ?>">
                    <?php echo $cartCount > 0 ? $cartCount : '0'; ?>
                </span>
            </a>

            <a href="<?php echo SITE_URL; ?>/wishlist.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'wishlist' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-heart text-lg"></i> Wishlist
            </a>

            <a href="<?php echo SITE_URL; ?>/testimonial.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'testimonial' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-star text-lg"></i> Reviews
            </a>
            <a href="<?php echo SITE_URL; ?>/about.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'about' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-info-circle text-lg"></i> About Us
            </a>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $currentPage === 'contact' ? 'bg-gold-50 text-gold-700 border border-gold-200' : 'bg-slate-50 text-slate-700 hover:bg-slate-100'; ?> transition">
                <i class="bi bi-envelope text-lg"></i> Contact
            </a>
        </nav>

        <div class="px-4 pb-6 pt-2 border-t border-slate-200 space-y-3">
            <?php if(!isLoggedIn()): ?>
                <a href="<?php echo SITE_URL; ?>/login.php" class="flex items-center justify-center gap-2 w-full py-3 border border-gold-400 text-gold-700 rounded-xl font-medium hover:bg-gold-50 transition">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <a href="<?php echo SITE_URL; ?>/register.php" class="flex items-center justify-center gap-2 w-full py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-slate-900 rounded-xl font-semibold hover:shadow-lg transition">
                    <i class="bi bi-person-plus"></i> Create Account
                </a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="flex items-center justify-center gap-2 w-full py-3 bg-red-500 text-white rounded-xl font-medium hover:bg-red-600 transition">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- iOS-style Mobile Bottom Navigation -->
<div class="ios-tabbar-shell lg:hidden">
    <nav class="ios-tabbar" aria-label="Mobile primary navigation">
        <div class="grid grid-cols-4 gap-1">
            <a href="<?php echo SITE_URL; ?>/index.php" class="ios-tab-link <?php echo $isHomeTabActive ? 'active' : ''; ?>">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>
            <a href="<?php echo SITE_URL; ?>/products.php" class="ios-tab-link <?php echo $isProductsTabActive ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i>
                <span>Products</span>
            </a>
            <a href="<?php echo SITE_URL; ?>/cart.php" class="ios-tab-link <?php echo $isCartTabActive ? 'active' : ''; ?>">
                <span class="relative inline-flex">
                    <i class="bi bi-bag"></i>
                    <span data-cart-count class="ios-tab-badge <?php echo $cartCount > 0 ? '' : 'hidden'; ?>">
                        <?php echo $cartCount > 0 ? $cartCount : '0'; ?>
                    </span>
                </span>
                <span>Cart</span>
            </a>
            <a href="<?php echo $profileTabHref; ?>" class="ios-tab-link <?php echo $isProfileTabActive ? 'active' : ''; ?>">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
        </div>
    </nav>
</div>

<!-- Flash Messages -->
<div class="container mx-auto px-4 mt-4">
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4 animate-slide-down flex items-center gap-3" role="alert">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
            <button onclick="this.parentElement.remove()" class="ml-auto hover:text-green-900"><i class="bi bi-x-lg"></i></button>
        </div>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4 animate-slide-down flex items-center gap-3" role="alert">
            <i class="bi bi-exclamation-circle-fill text-xl"></i>
            <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
            <button onclick="this.parentElement.remove()" class="ml-auto hover:text-red-900"><i class="bi bi-x-lg"></i></button>
        </div>
    <?php endif; ?>
</div>

<main class="flex-grow page-enter">

<script>
    // Toggle Search Overlay
    function toggleSearch() {
        document.getElementById('search-overlay').classList.toggle('hidden');
    }

    // Toggle Mobile Menu
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');
        const isActive = menu.classList.toggle('active');
        icon.classList.toggle('bi-list', !isActive);
        icon.classList.toggle('bi-x-lg', isActive);
        document.body.classList.toggle('overflow-hidden', isActive);
    }

    // Close mobile menu when clicking outside
    document.getElementById('mobile-menu').addEventListener('click', function(e) {
        if (e.target === this) {
            toggleMobileMenu();
        }
    });

    // Close mobile menu when selecting an item
    document.querySelectorAll('#mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('active')) {
                toggleMobileMenu();
            }
        });
    });

    // Update wishlist count
    function updateWishlistCount() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        const countEl = document.getElementById('wishlist-count');
        if (wishlist.length > 0) {
            countEl.textContent = wishlist.length;
            countEl.classList.remove('hidden');
        } else {
            countEl.classList.add('hidden');
        }
    }
    updateWishlistCount();
</script>
