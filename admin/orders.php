<?php
/**
 * Admin Orders Management - Syre Bijouteries
 */
$pageTitle = 'Orders';
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$payment = isset($_GET['payment']) ? sanitize($_GET['payment']) : '';
$dateFrom = isset($_GET['date_from']) ? sanitize($_GET['date_from']) : '';
$dateTo = isset($_GET['date_to']) ? sanitize($_GET['date_to']) : '';

// Build query
$where = "1=1";
$params = [];
$types = "";

if ($search) {
    $where .= " AND (o.order_number LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $types .= "sss";
}

if ($status) {
    $where .= " AND o.order_status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($payment) {
    $where .= " AND o.payment_status = ?";
    $params[] = $payment;
    $types .= "s";
}

if ($dateFrom) {
    $where .= " AND DATE(o.created_at) >= ?";
    $params[] = $dateFrom;
    $types .= "s";
}

if ($dateTo) {
    $where .= " AND DATE(o.created_at) <= ?";
    $params[] = $dateTo;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE $where";
$stmt = $conn->prepare($countQuery);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalOrders = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalOrders / $perPage);

// Get orders
$query = "
    SELECT o.*, CONCAT(u.first_name, ' ', u.last_name) as customer_name, u.email, u.phone,
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE $where 
    ORDER BY o.created_at DESC 
    LIMIT $perPage OFFSET $offset
";
$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$orders = $stmt->get_result();

// Get stats
$stats = $conn->query("
    SELECT 
        SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) as processing,
        SUM(CASE WHEN order_status = 'shipped' THEN 1 ELSE 0 END) as shipped,
        SUM(CASE WHEN payment_status = 'pending' THEN 1 ELSE 0 END) as payment_pending
    FROM orders
")->fetch_assoc();
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Orders</h1>
        <p class="text-gray-500">Manage customer orders</p>
    </div>
    <div class="flex gap-3">
        <button onclick="exportOrders()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
            <i class="bi bi-download mr-2"></i> Export
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <a href="?status=pending" class="bg-yellow-50 border border-yellow-100 rounded-xl p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-600 text-sm">Pending</p>
                <p class="text-2xl font-bold text-yellow-700"><?php echo $stats['pending'] ?? 0; ?></p>
            </div>
            <i class="bi bi-hourglass-split text-2xl text-yellow-400"></i>
        </div>
    </a>
    <a href="?status=processing" class="bg-blue-50 border border-blue-100 rounded-xl p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-600 text-sm">Processing</p>
                <p class="text-2xl font-bold text-blue-700"><?php echo $stats['processing'] ?? 0; ?></p>
            </div>
            <i class="bi bi-gear text-2xl text-blue-400"></i>
        </div>
    </a>
    <a href="?status=shipped" class="bg-purple-50 border border-purple-100 rounded-xl p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-600 text-sm">Shipped</p>
                <p class="text-2xl font-bold text-purple-700"><?php echo $stats['shipped'] ?? 0; ?></p>
            </div>
            <i class="bi bi-truck text-2xl text-purple-400"></i>
        </div>
    </a>
    <a href="?payment=pending" class="bg-red-50 border border-red-100 rounded-xl p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-600 text-sm">Payment Due</p>
                <p class="text-2xl font-bold text-red-700"><?php echo $stats['payment_pending'] ?? 0; ?></p>
            </div>
            <i class="bi bi-credit-card text-2xl text-red-400"></i>
        </div>
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <div class="md:col-span-2">
            <div class="relative">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search orders, customer..."
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
            </div>
        </div>
        <div>
            <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Status</option>
                <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="processing" <?php echo $status === 'processing' ? 'selected' : ''; ?>>Processing</option>
                <option value="shipped" <?php echo $status === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                <option value="delivered" <?php echo $status === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>
        <div>
            <select name="payment" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">Payment Status</option>
                <option value="pending" <?php echo $payment === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="confirmed" <?php echo $payment === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="failed" <?php echo $payment === 'failed' ? 'selected' : ''; ?>>Failed</option>
            </select>
        </div>
        <div>
            <input type="date" name="date_from" value="<?php echo $dateFrom; ?>" 
                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                   placeholder="From date">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-xl hover:bg-gray-700 transition">
                <i class="bi bi-filter"></i> Filter
            </button>
            <a href="orders.php" class="px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Items</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if($orders->num_rows > 0): ?>
                    <?php while($order = $orders->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="text-gold-600 font-semibold hover:underline">
                                    #<?php echo $order['order_number']; ?>
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo $order['email'] ?? ''; ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-600"><?php echo $order['item_count']; ?> items</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-800"><?php echo formatPrice($order['grand_total']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $paymentClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'confirmed' => 'bg-green-100 text-green-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                    'refunded' => 'bg-gray-100 text-gray-600'
                                ];
                                $paymentClass = $paymentClasses[$order['payment_status']] ?? 'bg-gray-100 text-gray-600';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $paymentClass; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                                <?php if($order['payment_proof']): ?>
                                    <i class="bi bi-paperclip text-gray-400 ml-1" title="Has payment proof"></i>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'processing' => 'bg-blue-100 text-blue-700',
                                    'shipped' => 'bg-purple-100 text-purple-700',
                                    'delivered' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700'
                                ];
                                $statusClass = $statusClasses[$order['order_status']] ?? 'bg-gray-100 text-gray-600';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                <br>
                                <span class="text-xs"><?php echo date('h:i A', strtotime($order['created_at'])); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" 
                                       class="p-2 text-gray-400 hover:text-gold-500 hover:bg-gold-50 rounded-lg transition"
                                       title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button onclick="quickUpdateStatus(<?php echo $order['id']; ?>, '<?php echo $order['order_status']; ?>')"
                                            class="p-2 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition"
                                            title="Update Status">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="bi bi-bag-x text-4xl"></i>
                                <p class="mt-2">No orders found</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
        <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $perPage, $totalOrders); ?> of <?php echo $totalOrders; ?> orders
            </p>
            <div class="flex items-center gap-2">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&payment=<?php echo urlencode($payment); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php endif; ?>
                
                <?php for($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&payment=<?php echo urlencode($payment); ?>" 
                       class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&payment=<?php echo urlencode($payment); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Status Update Modal -->
<div id="statusModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeStatusModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Update Order Status</h3>
        <form method="POST" action="update-order-status.php">
            <input type="hidden" name="order_id" id="statusOrderId">
            <input type="hidden" name="redirect" value="orders.php">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order Status</label>
                    <select name="order_status" id="statusSelect" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeStatusModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function quickUpdateStatus(orderId, currentStatus) {
    document.getElementById('statusOrderId').value = orderId;
    document.getElementById('statusSelect').value = currentStatus;
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

function exportOrders() {
    window.location.href = 'orders.php?export=csv&' + window.location.search.substring(1);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeStatusModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>

