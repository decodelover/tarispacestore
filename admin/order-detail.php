<?php
/**
 * Admin Order Detail - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$orderId) {
    setMessage('error', 'Invalid order ID');
    redirect('orders.php');
}

// Get order
$stmt = $conn->prepare("
    SELECT o.*, CONCAT(u.first_name, ' ', u.last_name) as customer_name, u.email, u.phone as user_phone
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    setMessage('error', 'Order not found');
    redirect('orders.php');
}

// Handle status updates BEFORE including header (to allow redirects)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['order_status'])) {
        $newStatus = sanitize($_POST['order_status']);
        $adminNotes = sanitize($_POST['admin_notes'] ?? '');
        
        $stmt = $conn->prepare("UPDATE orders SET order_status = ?, admin_notes = ? WHERE id = ?");
        $stmt->bind_param("ssi", $newStatus, $adminNotes, $orderId);
        
        if ($stmt->execute()) {
            // Send notification to user
            $message = "Your order #{$order['order_number']} status has been updated to " . ucfirst($newStatus);
            $conn->query("INSERT INTO user_notifications (user_id, title, message, type) 
                          VALUES ({$order['user_id']}, 'Order Update', '" . $conn->real_escape_string($message) . "', 'order')");
            
            setMessage('success', 'Order status updated successfully!');
            redirect("order-detail.php?id=$orderId");
        }
    }
    
    if (isset($_POST['payment_status'])) {
        $newPaymentStatus = sanitize($_POST['payment_status']);
        
        $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
        $stmt->bind_param("si", $newPaymentStatus, $orderId);
        
        if ($stmt->execute()) {
            $message = "Payment for your order #{$order['order_number']} has been " . ($newPaymentStatus === 'confirmed' ? 'confirmed' : 'updated to ' . $newPaymentStatus);
            $conn->query("INSERT INTO user_notifications (user_id, title, message, type) 
                          VALUES ({$order['user_id']}, 'Payment Update', '" . $conn->real_escape_string($message) . "', 'payment')");
            
            setMessage('success', 'Payment status updated successfully!');
            redirect("order-detail.php?id=$orderId");
        }
    }
}

// Get order items
$items = $conn->query("
    SELECT oi.*, p.main_image, p.slug
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $orderId
");

$statusSteps = ['pending', 'processing', 'shipped', 'delivered'];
$currentStepIndex = array_search($order['order_status'], $statusSteps);
if ($currentStepIndex === false) $currentStepIndex = -1;

// Now include header AFTER all potential redirects
$pageTitle = 'Order Details';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="orders.php" class="hover:text-gold-500">Orders</a>
            <i class="bi bi-chevron-right text-xs"></i>
            <span>#<?php echo $order['order_number']; ?></span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Order #<?php echo $order['order_number']; ?></h1>
    </div>
    <div class="flex gap-3">
        <button onclick="window.print()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
            <i class="bi bi-printer mr-2"></i> Print
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Status Progress -->
        <?php if($order['order_status'] !== 'cancelled'): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-6">Order Progress</h2>
                <div class="relative">
                    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 rounded">
                        <div class="h-full bg-gold-500 rounded transition-all" style="width: <?php echo ($currentStepIndex + 1) * 25; ?>%"></div>
                    </div>
                    <div class="relative flex justify-between">
                        <?php foreach($statusSteps as $index => $step): ?>
                            <div class="text-center">
                                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center <?php echo $index <= $currentStepIndex ? 'bg-gold-500 text-white' : 'bg-gray-200 text-gray-400'; ?>">
                                    <?php if($index < $currentStepIndex): ?>
                                        <i class="bi bi-check"></i>
                                    <?php elseif($index === $currentStepIndex): ?>
                                        <i class="bi bi-circle-fill text-xs"></i>
                                    <?php else: ?>
                                        <span class="text-sm"><?php echo $index + 1; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="mt-2 text-xs font-medium <?php echo $index <= $currentStepIndex ? 'text-gold-600' : 'text-gray-400'; ?>">
                                    <?php echo ucfirst($step); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
                <i class="bi bi-x-circle text-4xl text-red-500"></i>
                <p class="text-red-600 font-medium mt-2">This order has been cancelled</p>
            </div>
        <?php endif; ?>
        
        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800">Order Items</h2>
            </div>
            <div class="divide-y divide-gray-100">
                <?php while($item = $items->fetch_assoc()): ?>
                    <div class="p-6 flex items-center gap-4">
                        <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                            <?php if($item['main_image']): ?>
                                <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $item['main_image']; ?>" 
                                     alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="bi bi-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-gray-800"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <p class="text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['product_price']); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-800"><?php echo formatPrice($item['subtotal']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="p-6 bg-gray-50 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-800"><?php echo formatPrice($order['total_amount']); ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Shipping</span>
                    <span class="text-gray-800"><?php echo $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'FREE'; ?></span>
                </div>
                <div class="flex justify-between font-semibold text-lg pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span class="text-gold-600"><?php echo formatPrice($order['grand_total']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Payment Proof -->
        <?php if($order['payment_proof']): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment Proof</h2>
                <div class="relative group">
                    <img src="<?php echo SITE_URL; ?>/uploads/payment-proofs/<?php echo $order['payment_proof']; ?>" 
                         alt="Payment Proof"
                         class="w-full max-w-md rounded-xl border border-gray-200">
                    <a href="<?php echo SITE_URL; ?>/uploads/payment-proofs/<?php echo $order['payment_proof']; ?>" 
                       target="_blank"
                       class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-xl">
                        <span class="text-white">
                            <i class="bi bi-zoom-in text-2xl"></i>
                        </span>
                    </a>
                </div>
                
                <?php if($order['payment_status'] === 'pending'): ?>
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                        <p class="text-yellow-700 text-sm mb-3">
                            <i class="bi bi-exclamation-triangle mr-2"></i>
                            Payment verification required
                        </p>
                        <form method="POST" class="flex gap-2">
                            <button type="submit" name="payment_status" value="confirmed" 
                                    class="flex-1 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                                <i class="bi bi-check-circle mr-2"></i> Confirm Payment
                            </button>
                            <button type="submit" name="payment_status" value="failed" 
                                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                <i class="bi bi-x-circle mr-2"></i> Reject
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Admin Notes -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Admin Notes</h2>
            <form method="POST">
                <input type="hidden" name="order_status" value="<?php echo $order['order_status']; ?>">
                <textarea name="admin_notes" rows="3" 
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                          placeholder="Add internal notes about this order..."><?php echo htmlspecialchars($order['admin_notes'] ?? ''); ?></textarea>
                <button type="submit" class="mt-3 px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition">
                    Save Notes
                </button>
            </form>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Update Status -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h2>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order Status</label>
                    <select name="order_status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="w-full px-4 py-3 bg-gold-500 text-white font-semibold rounded-xl hover:bg-gold-600 transition">
                    Update Order Status
                </button>
            </form>
            
            <hr class="my-4 border-gray-100">
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                    <select name="payment_status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        <option value="pending" <?php echo $order['payment_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $order['payment_status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="failed" <?php echo $order['payment_status'] === 'failed' ? 'selected' : ''; ?>>Failed</option>
                        <option value="refunded" <?php echo $order['payment_status'] === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                    </select>
                </div>
                <button type="submit" class="w-full px-4 py-3 border border-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition">
                    Update Payment Status
                </button>
            </form>
        </div>
        
        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Customer</h2>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold">
                    <?php echo strtoupper(substr($order['customer_name'] ?? 'G', 0, 1)); ?>
                </div>
                <div>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></p>
                    <a href="users.php?search=<?php echo urlencode($order['email'] ?? ''); ?>" class="text-sm text-gold-600 hover:underline">View Profile</a>
                </div>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="bi bi-envelope text-gray-400"></i>
                    <a href="mailto:<?php echo $order['email'] ?? ''; ?>" class="hover:text-gold-500"><?php echo $order['email'] ?? 'N/A'; ?></a>
                </div>
                <?php if($order['user_phone'] || $order['shipping_phone']): ?>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="bi bi-telephone text-gray-400"></i>
                        <a href="tel:<?php echo $order['shipping_phone'] ?? $order['user_phone']; ?>" class="hover:text-gold-500">
                            <?php echo $order['shipping_phone'] ?? $order['user_phone']; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Shipping Info -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Shipping Address</h2>
            <div class="text-gray-600 space-y-1">
                <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                <?php if($order['shipping_city'] || $order['shipping_state']): ?>
                    <p><?php echo htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_state']); ?></p>
                <?php endif; ?>
                <?php if($order['shipping_phone']): ?>
                    <p class="pt-2">
                        <i class="bi bi-telephone text-gray-400 mr-1"></i>
                        <?php echo $order['shipping_phone']; ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Order Info -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Info</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Order Date</span>
                    <span class="text-gray-800"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="text-gray-800"><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                </div>
                <?php if($order['notes']): ?>
                    <div class="pt-3 border-t border-gray-100">
                        <p class="text-gray-500 mb-1">Customer Note:</p>
                        <p class="text-gray-800"><?php echo htmlspecialchars($order['notes']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

