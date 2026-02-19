<?php
/**
 * Syre Bijouteries - Order Detail Page
 * Professional and mobile-friendly order detail view
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$order_id = (int)($_GET['id'] ?? 0);

if ($order_id <= 0) {
    setMessage('error', 'Invalid order');
    redirect('orders.php');
}

$order_sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $userId";
$order_result = $conn->query($order_sql);

if (!$order_result || $order_result->num_rows === 0) {
    setMessage('error', 'Order not found');
    redirect('orders.php');
}

$order = $order_result->fetch_assoc();
$orderItemsResult = $conn->query("SELECT oi.*, p.main_image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
$orderItems = $orderItemsResult ? $orderItemsResult->fetch_all(MYSQLI_ASSOC) : [];

$user = getUserById($userId);
$user = is_array($user) ? $user : [];

$orderRef = !empty($order['order_number']) ? $order['order_number'] : ('#' . str_pad((string)$order['id'], 6, '0', STR_PAD_LEFT));
$pageTitle = 'Order ' . $orderRef;

$status_config = [
    'pending' => ['pill' => 'bg-amber-100 text-amber-700', 'icon' => 'bi-clock-history', 'step' => 1],
    'processing' => ['pill' => 'bg-blue-100 text-blue-700', 'icon' => 'bi-arrow-repeat', 'step' => 2],
    'shipped' => ['pill' => 'bg-violet-100 text-violet-700', 'icon' => 'bi-truck', 'step' => 3],
    'delivered' => ['pill' => 'bg-emerald-100 text-emerald-700', 'icon' => 'bi-check2-circle', 'step' => 4],
    'cancelled' => ['pill' => 'bg-red-100 text-red-700', 'icon' => 'bi-x-circle', 'step' => 0]
];
$statusKey = strtolower((string)$order['order_status']);
$status = $status_config[$statusKey] ?? $status_config['pending'];

$payment_status = strtolower((string)($order['payment_status'] ?? 'pending'));
$payment_proof = $order['payment_proof'] ?? null;

$itemCount = count($orderItems);
$shippingFee = (float)($order['shipping_fee'] ?? 0);
$displayTotal = (float)($order['grand_total'] ?? $order['total_amount']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-violet-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Order Details</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        <?php echo htmlspecialchars($orderRef); ?>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Track your delivery progress, verify payment status, and review purchased items.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-calendar-event text-gold-300"></i> <?php echo date('M d, Y \a\t h:i A', strtotime($order['created_at'])); ?>
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-bag text-gold-300"></i> <?php echo $itemCount; ?> item(s)
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Status</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo ucfirst($statusKey); ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Total</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo formatPrice($displayTotal); ?></p>
                        </div>
                    </div>
                </div>

                <div class="hidden space-y-3 rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:block sm:p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-300">Order Status</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $status['pill']; ?>">
                            <?php echo ucfirst($statusKey); ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-300">Payment</span>
                        <span class="text-sm font-semibold text-white"><?php echo $payment_status === 'confirmed' ? 'Confirmed' : ($payment_proof ? 'Verifying' : 'Pending'); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-300">Grand Total</span>
                        <span class="text-lg font-bold text-white"><?php echo formatPrice($displayTotal); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="space-y-5 md:space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-6" data-aos="fade-up">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between md:mb-5">
                        <h2 class="text-lg font-semibold text-slate-900">Order Progress</h2>
                        <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold <?php echo $status['pill']; ?>">
                            <i class="bi <?php echo $status['icon']; ?>"></i> <?php echo ucfirst($statusKey); ?>
                        </span>
                    </div>

                    <?php if ($statusKey !== 'cancelled'): ?>
                        <div class="relative">
                            <div class="mb-2 flex justify-between text-[11px] text-slate-500 sm:text-xs">
                                <span>Placed</span>
                                <span>Processing</span>
                                <span>Shipped</span>
                                <span>Delivered</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200">
                                <div class="h-2 rounded-full bg-gradient-to-r from-gold-500 to-gold-400" style="width: <?php echo ($status['step'] / 4) * 100; ?>%"></div>
                            </div>
                            <div class="mt-2 flex justify-between">
                                <?php for ($i = 1; $i <= 4; $i++): ?>
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-semibold sm:h-8 sm:w-8 <?php echo $i <= $status['step'] ? 'bg-gold-500 text-white' : 'bg-slate-200 text-slate-500'; ?>">
                                        <?php echo $i <= $status['step'] ? '<i class="bi bi-check"></i>' : $i; ?>
                                    </span>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <i class="bi bi-x-circle mr-1"></i> This order has been cancelled.
                        </div>
                    <?php endif; ?>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up" data-aos-delay="80">
                    <div class="border-b border-slate-100 p-5">
                        <h2 class="text-lg font-semibold text-slate-900">Order Items</h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        <?php foreach ($orderItems as $item): ?>
                            <div class="flex flex-col gap-2 p-4 sm:flex-row sm:gap-4 sm:p-5">
                                <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:h-20 sm:w-20">
                                    <img src="<?php echo htmlspecialchars($item['main_image'] ?? (SITE_URL . '/assets/images/placeholder.jpg')); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-sm font-semibold text-slate-900 sm:text-base"><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">Qty: <?php echo (int)$item['quantity']; ?></p>
                                    <p class="mt-1 text-sm font-semibold text-gold-700 sm:text-base"><?php echo formatPrice($item['product_price']); ?></p>
                                </div>
                                <div class="text-sm font-semibold text-slate-900 sm:text-right sm:text-base">
                                    <?php echo formatPrice($item['subtotal']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="space-y-2 border-t border-slate-100 bg-slate-50 p-5 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($order['total_amount']); ?></span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Shipping</span>
                            <span><?php echo $shippingFee > 0 ? formatPrice($shippingFee) : 'FREE'; ?></span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-200 pt-2 text-base font-bold text-slate-900">
                            <span>Total</span>
                            <span class="text-gold-700"><?php echo formatPrice($displayTotal); ?></span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" data-aos="fade-up" data-aos-delay="120">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900 sm:text-base">
                            <i class="bi bi-geo-alt text-gold-500"></i> Shipping Address
                        </h3>
                        <div class="space-y-1 text-sm text-slate-600">
                            <p class="font-medium text-slate-900"><?php echo htmlspecialchars(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))); ?></p>
                            <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                            <p><?php echo htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_state']); ?></p>
                            <p>Nigeria</p>
                            <p class="pt-1"><i class="bi bi-telephone text-xs"></i> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" data-aos="fade-up" data-aos-delay="160">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900 sm:text-base">
                            <i class="bi bi-credit-card text-gold-500"></i> Payment Information
                        </h3>
                        <div class="space-y-2 text-sm text-slate-600">
                            <div class="flex items-center justify-between">
                                <span>Method</span>
                                <span class="font-medium text-slate-900"><?php echo ($order['payment_method'] ?? 'bank_transfer') === 'bank_transfer' ? 'Bank Transfer' : 'Pay on Delivery'; ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Status</span>
                                <?php if ($payment_status === 'confirmed'): ?>
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Paid</span>
                                <?php elseif ($payment_proof): ?>
                                    <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Verifying</span>
                                <?php else: ?>
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Pending</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($payment_proof && $payment_status !== 'confirmed'): ?>
                                <div class="flex items-center justify-between pt-1">
                                    <span>Proof</span>
                                    <a href="<?php echo SITE_URL; ?>/uploads/payment-proofs/<?php echo htmlspecialchars($payment_proof); ?>" target="_blank" class="font-semibold text-gold-700 hover:text-gold-800">View</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($payment_status !== 'confirmed' && !$payment_proof && $statusKey !== 'cancelled'): ?>
                            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                                <p class="font-semibold"><i class="bi bi-exclamation-triangle"></i> Payment Required</p>
                                <p class="mt-1 text-amber-700">Complete payment to continue order processing.</p>
                                <a href="<?php echo SITE_URL; ?>/payment.php?order_id=<?php echo (int)$order['id']; ?>" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-gold-500 px-3 py-2 text-xs font-semibold text-white hover:bg-gold-600">
                                    <i class="bi bi-credit-card"></i> Pay Now
                                </a>
                            </div>
                        <?php elseif ($payment_proof && $payment_status !== 'confirmed'): ?>
                            <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                                <p class="font-semibold"><i class="bi bi-hourglass-split"></i> Payment Under Review</p>
                                <p class="mt-1 text-blue-700">Your payment proof was received and is being verified.</p>
                            </div>
                        <?php elseif ($payment_status === 'confirmed'): ?>
                            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
                                <p class="font-semibold"><i class="bi bi-check-circle-fill"></i> Payment Confirmed</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($order['notes'])): ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="mb-2 text-sm font-semibold text-slate-900 sm:text-base"><i class="bi bi-chat-left-text text-gold-500"></i> Order Notes</h3>
                        <p class="text-sm text-slate-600"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                    </div>
                <?php endif; ?>

                <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap md:gap-3" data-aos="fade-up" data-aos-delay="240">
                    <a href="orders.php" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700 sm:justify-start sm:px-5 sm:py-3">
                        <i class="bi bi-arrow-left"></i> Back to Orders
                    </a>

                    <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700 sm:justify-start sm:px-5 sm:py-3">
                        <i class="bi bi-printer"></i> Print
                    </button>

                    <?php if ($statusKey === 'pending'): ?>
                        <button type="button" onclick="if(confirm('Are you sure you want to cancel this order?')) { window.location='cancel-order.php?id=<?php echo (int)$order['id']; ?>'; }" class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50 sm:justify-start sm:px-5 sm:py-3">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                    <?php endif; ?>
                </div>
            </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
