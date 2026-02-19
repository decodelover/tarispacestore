<?php
/**
 * Syre Bijouteries - User Dashboard
 * Professional and mobile-first account dashboard
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'My Dashboard';

$ordersStats = [
    'total' => 0,
    'spent' => 0
];
$ordersStatsResult = $conn->query("SELECT COUNT(*) as total, COALESCE(SUM(COALESCE(grand_total, total_amount)), 0) as spent FROM orders WHERE user_id = $userId");
if ($ordersStatsResult) {
    $ordersStats = $ordersStatsResult->fetch_assoc();
}
$totalOrders = (int)($ordersStats['total'] ?? 0);
$totalSpent = (float)($ordersStats['spent'] ?? 0);

$recentOrdersResult = $conn->query("
    SELECT
        id,
        order_number,
        order_status,
        payment_status,
        created_at,
        COALESCE(grand_total, total_amount) AS display_total
    FROM orders
    WHERE user_id = $userId
    ORDER BY created_at DESC
    LIMIT 6
");
$recentOrdersList = $recentOrdersResult ? $recentOrdersResult->fetch_all(MYSQLI_ASSOC) : [];

$wishlist_count = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;

$statusSummary = [
    'pending' => 0,
    'processing' => 0,
    'shipped' => 0,
    'delivered' => 0,
    'cancelled' => 0
];
$statusResult = $conn->query("SELECT order_status, COUNT(*) as total FROM orders WHERE user_id = $userId GROUP BY order_status");
if ($statusResult) {
    while ($row = $statusResult->fetch_assoc()) {
        $statusKey = strtolower((string)$row['order_status']);
        if (array_key_exists($statusKey, $statusSummary)) {
            $statusSummary[$statusKey] = (int)$row['total'];
        }
    }
}
$activeOrders = $statusSummary['pending'] + $statusSummary['processing'] + $statusSummary['shipped'];

$unreadNotifications = 0;
$notifResult = $conn->query("SELECT COUNT(*) as total FROM user_notifications WHERE user_id = $userId AND is_read = 0");
if ($notifResult) {
    $unreadNotifications = (int)($notifResult->fetch_assoc()['total'] ?? 0);
}

$addressCount = 0;
$addressResult = $conn->query("SELECT COUNT(*) as total FROM user_addresses WHERE user_id = $userId");
if ($addressResult) {
    $addressCount = (int)($addressResult->fetch_assoc()['total'] ?? 0);
}

$fullName = isset($user['first_name']) ? ($user['first_name'] . ' ' . ($user['last_name'] ?? '')) : ($user['name'] ?? 'User');
$fullName = trim($fullName);
$firstName = isset($user['first_name']) ? $user['first_name'] : (explode(' ', $fullName)[0] ?: 'User');
$initials = '';
foreach (explode(' ', $fullName) as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}
$initials = substr($initials, 0, 2);
if ($initials === '') {
    $initials = 'U';
}

$profileFields = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state'];
$completedFields = 0;
foreach ($profileFields as $field) {
    if (!empty($user[$field])) {
        $completedFields++;
    }
}
$profileCompletion = (int)round(($completedFields / count($profileFields)) * 100);
$profileCompletion = max(0, min(100, $profileCompletion));

$memberSince = !empty($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : 'Recent';
$lastOrderDate = !empty($recentOrdersList) ? date('M d, Y', strtotime($recentOrdersList[0]['created_at'])) : 'No orders yet';
$loyaltyPoints = (int)floor($totalSpent / 1000);

$orderStatusClasses = [
    'pending' => 'bg-amber-100 text-amber-700',
    'processing' => 'bg-blue-100 text-blue-700',
    'shipped' => 'bg-violet-100 text-violet-700',
    'delivered' => 'bg-emerald-100 text-emerald-700',
    'cancelled' => 'bg-red-100 text-red-700'
];

$statusMeta = [
    'pending' => ['label' => 'Pending', 'bar' => 'bg-amber-400'],
    'processing' => ['label' => 'Processing', 'bar' => 'bg-blue-500'],
    'shipped' => ['label' => 'Shipped', 'bar' => 'bg-violet-500'],
    'delivered' => ['label' => 'Delivered', 'bar' => 'bg-emerald-500'],
    'cancelled' => ['label' => 'Cancelled', 'bar' => 'bg-red-400']
];
$maxStatusCount = max(1, max($statusSummary));
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
@media (max-width: 1023px) {
    .ios-dashboard-bg {
        background: #f2f2f7;
    }

    .ios-dashboard-card {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(148, 163, 184, 0.25);
        border-radius: 24px;
        backdrop-filter: blur(12px) saturate(145%);
        -webkit-backdrop-filter: blur(12px) saturate(145%);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    }

    .ios-icon-chip {
        width: 2.6rem;
        height: 2.6rem;
        border-radius: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .ios-soft-cell {
        border-radius: 18px;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }
}
</style>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-sky-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[30px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-500 to-gold-400 text-xl font-bold text-white shadow-lg shadow-gold-500/30 sm:h-16 sm:w-16 sm:text-2xl">
                            <?php echo $initials; ?>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.16em] text-gold-300 sm:text-xs">Customer Dashboard</p>
                            <h1 class="mt-1 text-xl font-bold text-white sm:text-3xl">
                                Hi, <span class="text-gold-300"><?php echo htmlspecialchars($firstName); ?></span>
                            </h1>
                        </div>
                    </div>

                    <p class="mt-3 max-w-2xl text-sm text-slate-300 sm:text-base">
                        Your account overview, orders, and actions in one clean space.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-calendar-event text-gold-300"></i> Member since <?php echo htmlspecialchars($memberSince); ?>
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-clock-history text-gold-300"></i> Last order <?php echo htmlspecialchars($lastOrderDate); ?>
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-4 gap-2 sm:hidden">
                        <a href="orders.php" class="ios-soft-cell p-2.5 text-center text-[11px] text-slate-700">
                            <span class="ios-icon-chip mx-auto mb-1 bg-blue-100 text-blue-600"><i class="bi bi-bag"></i></span>
                            Orders
                        </a>
                        <a href="notifications.php" class="ios-soft-cell p-2.5 text-center text-[11px] text-slate-700">
                            <span class="ios-icon-chip mx-auto mb-1 bg-emerald-100 text-emerald-600"><i class="bi bi-bell"></i></span>
                            Alerts
                        </a>
                        <a href="<?php echo SITE_URL; ?>/wishlist.php" class="ios-soft-cell p-2.5 text-center text-[11px] text-slate-700">
                            <span class="ios-icon-chip mx-auto mb-1 bg-pink-100 text-pink-600"><i class="bi bi-heart"></i></span>
                            Wishlist
                        </a>
                        <a href="profile.php" class="ios-soft-cell p-2.5 text-center text-[11px] text-slate-700">
                            <span class="ios-icon-chip mx-auto mb-1 bg-amber-100 text-amber-600"><i class="bi bi-person"></i></span>
                            Profile
                        </a>
                    </div>

                    <div class="mt-5 hidden flex-wrap gap-3 sm:flex">
                        <a href="orders.php" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-lg shadow-gold-500/30 transition hover:-translate-y-0.5">
                            <i class="bi bi-bag-check"></i> View Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/15">
                            <i class="bi bi-shop-window"></i> Shop Products
                        </a>
                    </div>
                </div>

                <div class="hidden rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:block sm:p-5">
                    <p class="text-xs uppercase tracking-[0.14em] text-slate-300">Account Snapshot</p>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Open Orders</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $activeOrders; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Unread Alerts</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $unreadNotifications; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Saved Addresses</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $addressCount; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Loyalty Points</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $loyaltyPoints; ?></p>
                        </div>
                    </div>
                    <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-3">
                        <div class="mb-2 flex items-center justify-between text-xs">
                            <span class="text-slate-300">Profile Completion</span>
                            <span class="font-semibold text-white"><?php echo $profileCompletion; ?>%</span>
                        </div>
                        <div class="h-2 rounded-full bg-white/10">
                            <div class="h-2 rounded-full bg-gradient-to-r from-gold-500 to-gold-300" style="width: <?php echo $profileCompletion; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ios-dashboard-bg bg-slate-50 py-6 md:py-10">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-4 lg:gap-8">
            <div class="hidden lg:block lg:col-span-1">
                <?php include __DIR__ . '/includes/sidebar.php'; ?>
            </div>

            <div class="space-y-4 lg:col-span-3 md:space-y-6">
                <div class="ios-dashboard-card p-4 lg:hidden" data-aos="fade-up">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-slate-900">Quick Snapshot</h2>
                        <a href="profile.php" class="text-xs font-semibold text-gold-700">Edit profile</a>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="ios-soft-cell p-3">
                            <p class="text-[11px] text-slate-500">Orders</p>
                            <p class="mt-1 text-lg font-bold text-slate-900"><?php echo $totalOrders; ?></p>
                        </div>
                        <div class="ios-soft-cell p-3">
                            <p class="text-[11px] text-slate-500">Spend</p>
                            <p class="mt-1 text-lg font-bold text-slate-900"><?php echo formatPrice($totalSpent); ?></p>
                        </div>
                        <div class="ios-soft-cell p-3">
                            <p class="text-[11px] text-slate-500">Alerts</p>
                            <p class="mt-1 text-lg font-bold text-slate-900"><?php echo $unreadNotifications; ?></p>
                        </div>
                        <div class="ios-soft-cell p-3">
                            <p class="text-[11px] text-slate-500">Addresses</p>
                            <p class="mt-1 text-lg font-bold text-slate-900"><?php echo $addressCount; ?></p>
                        </div>
                    </div>
                </div>

                <div class="hidden grid-cols-2 gap-3 md:grid xl:grid-cols-4 xl:gap-4" data-aos="fade-up">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-500">Total Orders</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo $totalOrders; ?></p>
                            </div>
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                <i class="bi bi-bag-check"></i>
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-500">Lifetime Spend</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo formatPrice($totalSpent); ?></p>
                            </div>
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                <i class="bi bi-wallet2"></i>
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-500">Wishlist Items</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo $wishlist_count; ?></p>
                            </div>
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-pink-100 text-pink-600">
                                <i class="bi bi-heart"></i>
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-500">Profile Ready</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900"><?php echo $profileCompletion; ?>%</p>
                            </div>
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gold-100 text-gold-700">
                                <i class="bi bi-person-check"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="hidden grid-cols-1 gap-4 lg:grid xl:grid-cols-2" data-aos="fade-up" data-aos-delay="80">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-slate-900">Order Activity</h2>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600"><?php echo $totalOrders; ?> total</span>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($statusMeta as $statusKey => $meta): ?>
                                <?php
                                    $count = $statusSummary[$statusKey];
                                    $width = (int)round(($count / $maxStatusCount) * 100);
                                ?>
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-sm">
                                        <span class="text-slate-600"><?php echo $meta['label']; ?></span>
                                        <span class="font-semibold text-slate-900"><?php echo $count; ?></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full <?php echo $meta['bar']; ?>" style="width: <?php echo $width; ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-base font-semibold text-slate-900">Account Health</h2>
                        <div class="mt-4 space-y-3">
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><i class="bi bi-bell"></i></span>
                                    <div>
                                        <p class="text-sm font-medium text-slate-900">Notifications</p>
                                        <p class="text-xs text-slate-500">Unread updates</p>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold text-slate-800"><?php echo $unreadNotifications; ?></span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-600"><i class="bi bi-geo-alt"></i></span>
                                    <div>
                                        <p class="text-sm font-medium text-slate-900">Saved Addresses</p>
                                        <p class="text-xs text-slate-500">Checkout speed</p>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold text-slate-800"><?php echo $addressCount; ?></span>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-900">Profile Completion</span>
                                    <span class="font-semibold text-slate-900"><?php echo $profileCompletion; ?>%</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-200">
                                    <div class="h-2 rounded-full bg-gradient-to-r from-gold-500 to-gold-400" style="width: <?php echo $profileCompletion; ?>%"></div>
                                </div>
                                <?php if ($profileCompletion < 100): ?>
                                    <p class="mt-2 text-xs text-slate-500">Complete your profile for smoother delivery and support experience.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up" data-aos-delay="120">
                    <div class="flex items-center justify-between border-b border-slate-100 p-4 sm:p-5">
                        <h2 class="text-base font-semibold text-slate-900 sm:text-lg">Recent Orders</h2>
                        <a href="orders.php" class="inline-flex items-center gap-1 text-sm font-semibold text-gold-700 hover:text-gold-800">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <?php if (!empty($recentOrdersList)): ?>
                        <div class="divide-y divide-slate-100">
                            <?php foreach ($recentOrdersList as $order): ?>
                                <?php
                                    $statusKey = strtolower((string)$order['order_status']);
                                    $statusClass = $orderStatusClasses[$statusKey] ?? 'bg-slate-100 text-slate-700';
                                    $orderRef = !empty($order['order_number']) ? $order['order_number'] : ('#' . str_pad((string)$order['id'], 6, '0', STR_PAD_LEFT));
                                ?>
                                <article class="space-y-3 p-4 sm:p-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900 sm:text-base"><?php echo htmlspecialchars($orderRef); ?></p>
                                            <p class="text-xs text-slate-500"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                                        </div>
                                        <span class="rounded-full px-2.5 py-1 text-xs font-medium <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($statusKey); ?>
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-slate-500">Total</p>
                                        <p class="text-sm font-semibold text-slate-900 sm:text-base"><?php echo formatPrice($order['display_total']); ?></p>
                                    </div>
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-gold-700 hover:text-gold-800">
                                        View Details <i class="bi bi-arrow-right-short"></i>
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-10 text-center md:p-12">
                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                <i class="bi bi-bag text-2xl text-slate-400"></i>
                            </div>
                            <h3 class="mb-2 text-lg font-semibold text-slate-900">No orders yet</h3>
                            <p class="mb-6 text-slate-600">Start shopping to see your order history here.</p>
                            <a href="<?php echo SITE_URL; ?>/products.php" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                                <i class="bi bi-shop"></i> Start Shopping
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="hidden grid-cols-2 gap-3 md:grid md:grid-cols-4 md:gap-4" data-aos="fade-up" data-aos-delay="170">
                    <a href="<?php echo SITE_URL; ?>/products.php" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-300 hover:shadow-md">
                        <span class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gold-100 text-gold-700 transition group-hover:bg-gold-500 group-hover:text-white">
                            <i class="bi bi-shop-window"></i>
                        </span>
                        <h3 class="text-sm font-semibold text-slate-900 md:text-base">Shop</h3>
                        <p class="mt-1 text-xs text-slate-500 md:text-sm">Browse products</p>
                    </a>

                    <a href="orders.php" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md">
                        <span class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-700 transition group-hover:bg-blue-500 group-hover:text-white">
                            <i class="bi bi-receipt"></i>
                        </span>
                        <h3 class="text-sm font-semibold text-slate-900 md:text-base">Orders</h3>
                        <p class="mt-1 text-xs text-slate-500 md:text-sm">Track deliveries</p>
                    </a>

                    <a href="<?php echo SITE_URL; ?>/wishlist.php" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-pink-300 hover:shadow-md">
                        <span class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-pink-100 text-pink-700 transition group-hover:bg-pink-500 group-hover:text-white">
                            <i class="bi bi-heart"></i>
                        </span>
                        <h3 class="text-sm font-semibold text-slate-900 md:text-base">Wishlist</h3>
                        <p class="mt-1 text-xs text-slate-500 md:text-sm">Saved picks</p>
                    </a>

                    <a href="profile.php" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                        <span class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 transition group-hover:bg-emerald-500 group-hover:text-white">
                            <i class="bi bi-person-gear"></i>
                        </span>
                        <h3 class="text-sm font-semibold text-slate-900 md:text-base">Profile</h3>
                        <p class="mt-1 text-xs text-slate-500 md:text-sm">Update account</p>
                    </a>
                </div>

                <?php if ($profileCompletion < 70): ?>
                    <div class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 md:block" data-aos="fade-up" data-aos-delay="210">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-exclamation-circle mt-0.5 text-lg"></i>
                            <div>
                                <p class="font-semibold">Complete your profile</p>
                                <p class="mt-1 text-sm">Add your full address and phone details to avoid checkout delays and delivery issues.</p>
                                <a href="profile.php" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-amber-900 underline underline-offset-2">
                                    Complete profile now <i class="bi bi-arrow-right-short"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
