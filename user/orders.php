<?php
/**
 * Syre Bijouteries - User Orders Page
 * Professional and mobile-friendly orders dashboard
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'My Orders';

$allowedStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
$status_filter = strtolower(trim((string)($_GET['status'] ?? '')));
if (!in_array($status_filter, $allowedStatuses, true)) {
    $status_filter = '';
}

$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 8;
$offset = ($page - 1) * $per_page;

$where = "o.user_id = $userId";
if ($status_filter !== '') {
    $safeStatus = $conn->real_escape_string($status_filter);
    $where .= " AND o.order_status = '$safeStatus'";
}

$count_sql = "SELECT COUNT(*) as total FROM orders o WHERE $where";
$count_result = $conn->query($count_sql);
$total_orders = (int)($count_result->fetch_assoc()['total'] ?? 0);
$total_pages = max(1, (int)ceil($total_orders / $per_page));

$orders_sql = "
    SELECT o.*, COALESCE(o.grand_total, o.total_amount) as display_total
    FROM orders o
    WHERE $where
    ORDER BY o.created_at DESC
    LIMIT $per_page OFFSET $offset
";
$orders_result = $conn->query($orders_sql);
$orders = $orders_result ? $orders_result->fetch_all(MYSQLI_ASSOC) : [];

$statusCounts = [
    'pending' => 0,
    'processing' => 0,
    'shipped' => 0,
    'delivered' => 0,
    'cancelled' => 0
];
$statusTotalsResult = $conn->query("SELECT order_status, COUNT(*) as total FROM orders WHERE user_id = $userId GROUP BY order_status");
if ($statusTotalsResult) {
    while ($row = $statusTotalsResult->fetch_assoc()) {
        $statusKey = strtolower((string)$row['order_status']);
        if (array_key_exists($statusKey, $statusCounts)) {
            $statusCounts[$statusKey] = (int)$row['total'];
        }
    }
}

$completedOrders = $statusCounts['delivered'];
$activeOrders = $statusCounts['pending'] + $statusCounts['processing'] + $statusCounts['shipped'];

$orderStatusConfig = [
    'pending' => ['pill' => 'bg-amber-100 text-amber-700', 'icon' => 'bi-clock-history'],
    'processing' => ['pill' => 'bg-blue-100 text-blue-700', 'icon' => 'bi-arrow-repeat'],
    'shipped' => ['pill' => 'bg-violet-100 text-violet-700', 'icon' => 'bi-truck'],
    'delivered' => ['pill' => 'bg-emerald-100 text-emerald-700', 'icon' => 'bi-check2-circle'],
    'cancelled' => ['pill' => 'bg-red-100 text-red-700', 'icon' => 'bi-x-circle']
];
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-indigo-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Order Center</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Manage your <span class="text-gold-300">orders</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Track deliveries, payment updates, and view complete order history in one place.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-bag-check text-gold-300"></i> <?php echo $total_orders; ?> total orders
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-truck text-gold-300"></i> <?php echo $activeOrders; ?> active
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-check2-circle text-gold-300"></i> <?php echo $completedOrders; ?> completed
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">All</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $total_orders; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Active</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $activeOrders; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Done</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $completedOrders; ?></p>
                        </div>
                    </div>
                </div>

                <div class="hidden grid-cols-2 gap-3 rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:grid sm:p-5">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                        <p class="text-xs text-slate-300">Pending</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $statusCounts['pending']; ?></p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                        <p class="text-xs text-slate-300">Processing</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $statusCounts['processing']; ?></p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                        <p class="text-xs text-slate-300">Shipped</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $statusCounts['shipped']; ?></p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                        <p class="text-xs text-slate-300">Delivered</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $statusCounts['delivered']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="space-y-5 md:space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5" data-aos="fade-up">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div class="-mx-1 overflow-x-auto px-1">
                            <div class="flex flex-nowrap gap-2 pb-1 md:flex-wrap">
                                <a href="orders.php" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">All (<?php echo $total_orders; ?>)</a>
                                <a href="?status=pending" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === 'pending' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">Pending</a>
                                <a href="?status=processing" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === 'processing' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">Processing</a>
                                <a href="?status=shipped" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === 'shipped' ? 'bg-violet-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">Shipped</a>
                                <a href="?status=delivered" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === 'delivered' ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">Delivered</a>
                                <a href="?status=cancelled" class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition <?php echo $status_filter === 'cancelled' ? 'bg-red-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">Cancelled</a>
                            </div>
                        </div>
                        <span class="text-sm text-slate-500"><?php echo $total_orders; ?> order(s) found</span>
                    </div>
                </div>

                <?php if (!empty($orders)): ?>
                    <div class="space-y-4">
                        <?php foreach ($orders as $order): ?>
                            <?php
                            $orderId = (int)$order['id'];
                            $items_result = $conn->query("SELECT oi.product_name, oi.quantity, oi.subtotal, p.main_image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $orderId");
                            $itemRows = $items_result ? $items_result->fetch_all(MYSQLI_ASSOC) : [];
                            $itemCount = count($itemRows);

                            $statusKey = strtolower((string)$order['order_status']);
                            $status = $orderStatusConfig[$statusKey] ?? $orderStatusConfig['pending'];

                            $payment_status = strtolower((string)($order['payment_status'] ?? 'pending'));
                            $payment_proof = $order['payment_proof'] ?? null;

                            $orderRef = !empty($order['order_number']) ? $order['order_number'] : ('#' . str_pad((string)$orderId, 6, '0', STR_PAD_LEFT));
                            ?>
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up">
                                <div class="flex flex-col gap-4 border-b border-slate-100 p-4 sm:p-5 md:flex-row md:items-center md:justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl <?php echo $status['pill']; ?>">
                                            <i class="bi <?php echo $status['icon']; ?>"></i>
                                        </span>
                                        <div>
                                            <h3 class="text-sm font-semibold text-slate-900 sm:text-base"><?php echo htmlspecialchars($orderRef); ?></h3>
                                            <p class="text-xs text-slate-500 sm:text-sm"><?php echo date('F d, Y \a\t h:i A', strtotime($order['created_at'])); ?></p>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $status['pill']; ?>">
                                            <?php echo ucfirst($statusKey); ?>
                                        </span>

                                        <?php if ($payment_status !== 'confirmed' && $statusKey !== 'cancelled'): ?>
                                            <?php if (!empty($payment_proof)): ?>
                                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    <i class="bi bi-hourglass-split mr-1"></i>Payment review
                                                </span>
                                            <?php else: ?>
                                                <a href="<?php echo SITE_URL; ?>/payment.php?order_id=<?php echo $orderId; ?>" class="inline-flex items-center gap-1 rounded-lg bg-gold-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gold-600">
                                                    <i class="bi bi-credit-card"></i> Pay Now
                                                </a>
                                            <?php endif; ?>
                                        <?php elseif ($payment_status === 'confirmed'): ?>
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                <i class="bi bi-check-circle mr-1"></i>Paid
                                            </span>
                                        <?php endif; ?>

                                        <a href="order-detail.php?id=<?php echo $orderId; ?>" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-gold-500 hover:text-gold-700">
                                            Details
                                        </a>
                                    </div>
                                </div>

                                <div class="p-4 sm:p-5">
                                    <div class="mb-4 flex flex-wrap gap-2.5">
                                        <?php foreach (array_slice($itemRows, 0, 4) as $item): ?>
                                            <div class="h-14 w-14 overflow-hidden rounded-xl bg-slate-100 sm:h-16 sm:w-16">
                                                <img src="<?php echo htmlspecialchars($item['main_image'] ?? (SITE_URL . '/assets/images/placeholder.jpg')); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="h-full w-full object-cover">
                                            </div>
                                        <?php endforeach; ?>

                                        <?php if ($itemCount > 4): ?>
                                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-600 sm:h-16 sm:w-16">
                                                +<?php echo $itemCount - 4; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-slate-500"><?php echo $itemCount; ?> item(s)</p>
                                        <p class="text-lg font-bold text-slate-900 sm:text-xl"><?php echo formatPrice($order['display_total']); ?></p>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($total_pages > 1): ?>
                        <div class="mt-2 flex flex-wrap items-center justify-center gap-2" data-aos="fade-up">
                            <?php if ($page > 1): ?>
                                <a href="?status=<?php echo urlencode($status_filter); ?>&page=<?php echo $page - 1; ?>" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-300 text-slate-600 transition hover:border-gold-500 hover:text-gold-700">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <a href="?status=<?php echo urlencode($status_filter); ?>&page=<?php echo $i; ?>" class="inline-flex h-10 min-w-[2.5rem] items-center justify-center rounded-lg px-3 text-sm font-semibold transition <?php echo $i === $page ? 'bg-slate-900 text-white' : 'border border-slate-300 text-slate-600 hover:border-gold-500 hover:text-gold-700'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?status=<?php echo urlencode($status_filter); ?>&page=<?php echo $page + 1; ?>" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-300 text-slate-600 transition hover:border-gold-500 hover:text-gold-700">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm md:p-12" data-aos="fade-up">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                            <i class="bi bi-bag text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="mb-2 text-lg font-semibold text-slate-900">No orders found</h3>
                        <p class="mb-6 text-slate-600">
                            <?php echo $status_filter !== '' ? "You don't have any $status_filter orders yet." : "You haven't placed any orders yet."; ?>
                        </p>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                            <i class="bi bi-shop"></i> Start Shopping
                        </a>
                    </div>
                <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
