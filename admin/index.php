<?php
/**
 * Admin Dashboard - Syre Bijouteries
 * Main dashboard with statistics and overview
 */
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

// Get statistics
$totalProducts = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count']; // All users are customers now
$totalRevenue = $conn->query("SELECT COALESCE(SUM(grand_total), 0) as total FROM orders WHERE payment_status = 'confirmed'")->fetch_assoc()['total'];

// Recent orders
$recentOrders = $conn->query("
    SELECT o.*, CONCAT(u.first_name, ' ', u.last_name) as customer_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Monthly sales data for chart (last 6 months)
$monthlySales = $conn->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        DATE_FORMAT(created_at, '%b') as month_name,
        COUNT(*) as orders,
        COALESCE(SUM(grand_total), 0) as revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    AND payment_status = 'confirmed'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
");

$chartLabels = [];
$chartData = [];
while ($row = $monthlySales->fetch_assoc()) {
    $chartLabels[] = $row['month_name'];
    $chartData[] = $row['revenue'];
}

// Order status breakdown
$orderStatusData = $conn->query("
    SELECT order_status, COUNT(*) as count 
    FROM orders 
    GROUP BY order_status
");
$statusCounts = [];
while ($row = $orderStatusData->fetch_assoc()) {
    $statusCounts[$row['order_status']] = $row['count'];
}

// Top selling products
$topProducts = $conn->query("
    SELECT p.id, p.name, p.main_image, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'confirmed'
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 5
");

// Low stock products
$lowStockProducts = $conn->query("
    SELECT * FROM products 
    WHERE stock_quantity <= 10 AND status = 'active'
    ORDER BY stock_quantity ASC
    LIMIT 5
");
?>

<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="stat-card bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gold-100 text-sm font-medium">Total Revenue</p>
                <h3 class="text-2xl lg:text-3xl font-bold mt-1"><?php echo formatPrice($totalRevenue); ?></h3>
                <p class="text-gold-100 text-sm mt-2">
                    <i class="bi bi-graph-up-arrow"></i> From confirmed orders
                </p>
            </div>
            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="bi bi-currency-dollar text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Orders -->
    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Orders</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mt-1"><?php echo number_format($totalOrders); ?></h3>
                <p class="text-sm mt-2">
                    <span class="text-yellow-600"><i class="bi bi-clock"></i> <?php echo $statusCounts['pending'] ?? 0; ?> pending</span>
                </p>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-bag-check text-3xl text-blue-600"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Products -->
    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Products</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mt-1"><?php echo number_format($totalProducts); ?></h3>
                <p class="text-sm mt-2">
                    <a href="add-product.php" class="text-gold-600 hover:underline"><i class="bi bi-plus"></i> Add new</a>
                </p>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-box-seam text-3xl text-purple-600"></i>
            </div>
        </div>
    </div>
    
    <!-- Total Customers -->
    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Customers</p>
                <h3 class="text-2xl lg:text-3xl font-bold text-gray-800 mt-1"><?php echo number_format($totalUsers); ?></h3>
                <p class="text-sm mt-2">
                    <a href="users.php" class="text-gold-600 hover:underline">View all →</a>
                </p>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-people text-3xl text-green-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Sales Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Revenue Overview</h2>
            <span class="text-sm text-gray-500">Last 6 months</span>
        </div>
        <canvas id="salesChart" height="100"></canvas>
    </div>
    
    <!-- Order Status Breakdown -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Order Status</h2>
        <canvas id="orderStatusChart" height="200"></canvas>
        <div class="mt-4 space-y-2">
            <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2"><span class="w-3 h-3 bg-yellow-400 rounded-full"></span> Pending</span>
                <span class="font-medium"><?php echo $statusCounts['pending'] ?? 0; ?></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2"><span class="w-3 h-3 bg-blue-400 rounded-full"></span> Processing</span>
                <span class="font-medium"><?php echo $statusCounts['processing'] ?? 0; ?></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2"><span class="w-3 h-3 bg-purple-400 rounded-full"></span> Shipped</span>
                <span class="font-medium"><?php echo $statusCounts['shipped'] ?? 0; ?></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2"><span class="w-3 h-3 bg-green-400 rounded-full"></span> Delivered</span>
                <span class="font-medium"><?php echo $statusCounts['delivered'] ?? 0; ?></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2"><span class="w-3 h-3 bg-red-400 rounded-full"></span> Cancelled</span>
                <span class="font-medium"><?php echo $statusCounts['cancelled'] ?? 0; ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Top Products -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
            <a href="orders.php" class="text-sm text-gold-600 hover:underline">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php while($order = $recentOrders->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="text-gold-600 font-medium hover:underline">
                                    #<?php echo $order['order_number']; ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                <?php echo formatPrice($order['grand_total']); ?>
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
                                $class = $statusClasses[$order['order_status']] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $class; ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Top Selling Products -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">Top Selling Products</h2>
            <a href="products.php" class="text-sm text-gold-600 hover:underline">View All →</a>
        </div>
        <div class="p-6 space-y-4">
            <?php if($topProducts->num_rows > 0): ?>
                <?php while($product = $topProducts->fetch_assoc()): ?>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            <?php if($product['main_image']): ?>
                                <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['main_image']; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="bi bi-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-800 truncate"><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo $product['total_sold']; ?> sold</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800"><?php echo formatPrice($product['total_revenue']); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">No sales data yet</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
<?php if($lowStockProducts->num_rows > 0): ?>
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-8">
    <div class="flex items-center justify-between p-6 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">
            <i class="bi bi-exclamation-triangle text-yellow-500 mr-2"></i>
            Low Stock Alert
        </h2>
        <a href="products.php?filter=low_stock" class="text-sm text-gold-600 hover:underline">View All →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php while($product = $lowStockProducts->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden">
                                    <?php if($product['main_image']): ?>
                                        <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['main_image']; ?>" 
                                             class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <span class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($product['name']); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo $product['category']; ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $product['stock_quantity'] <= 5 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <?php echo $product['stock_quantity']; ?> left
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="text-gold-600 hover:underline text-sm">
                                Update Stock
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <a href="add-product.php" class="bg-white rounded-xl p-4 border border-gray-200 hover:border-gold-500 hover:shadow-lg transition flex items-center gap-3 group">
        <div class="w-10 h-10 bg-gold-100 rounded-lg flex items-center justify-center group-hover:bg-gold-500 transition">
            <i class="bi bi-plus-lg text-gold-600 group-hover:text-white transition"></i>
        </div>
        <span class="text-sm font-medium text-gray-700">Add Product</span>
    </a>
    <a href="orders.php?status=pending" class="bg-white rounded-xl p-4 border border-gray-200 hover:border-gold-500 hover:shadow-lg transition flex items-center gap-3 group">
        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center group-hover:bg-yellow-500 transition">
            <i class="bi bi-hourglass-split text-yellow-600 group-hover:text-white transition"></i>
        </div>
        <span class="text-sm font-medium text-gray-700">Pending Orders</span>
    </a>
    <a href="gallery.php" class="bg-white rounded-xl p-4 border border-gray-200 hover:border-gold-500 hover:shadow-lg transition flex items-center gap-3 group">
        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-500 transition">
            <i class="bi bi-images text-purple-600 group-hover:text-white transition"></i>
        </div>
        <span class="text-sm font-medium text-gray-700">Gallery</span>
    </a>
    <a href="settings.php" class="bg-white rounded-xl p-4 border border-gray-200 hover:border-gold-500 hover:shadow-lg transition flex items-center gap-3 group">
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-500 transition">
            <i class="bi bi-gear text-gray-600 group-hover:text-white transition"></i>
        </div>
        <span class="text-sm font-medium text-gray-700">Settings</span>
    </a>
</div>

<script>
// Sales Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chartLabels); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode($chartData); ?>,
            borderColor: '#D4AF37',
            backgroundColor: 'rgba(212, 175, 55, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#D4AF37',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₦' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Order Status Chart
const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
        datasets: [{
            data: [
                <?php echo $statusCounts['pending'] ?? 0; ?>,
                <?php echo $statusCounts['processing'] ?? 0; ?>,
                <?php echo $statusCounts['shipped'] ?? 0; ?>,
                <?php echo $statusCounts['delivered'] ?? 0; ?>,
                <?php echo $statusCounts['cancelled'] ?? 0; ?>
            ],
            backgroundColor: ['#facc15', '#60a5fa', '#a78bfa', '#4ade80', '#f87171'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false }
        },
        cutout: '70%'
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
