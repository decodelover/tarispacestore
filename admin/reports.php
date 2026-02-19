<?php
/**
 * Admin Reports - Syre Bijouteries
 */
$pageTitle = 'Reports';
require_once 'includes/header.php';

// Date Range
$period = isset($_GET['period']) ? sanitize($_GET['period']) : 'month';
$startDate = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$endDate = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');

// Set dates based on period
switch($period) {
    case 'today':
        $startDate = $endDate = date('Y-m-d');
        break;
    case 'week':
        $startDate = date('Y-m-d', strtotime('monday this week'));
        $endDate = date('Y-m-d');
        break;
    case 'month':
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-d');
        break;
    case 'year':
        $startDate = date('Y-01-01');
        $endDate = date('Y-m-d');
        break;
    case 'custom':
        // Use provided dates
        break;
}

// Revenue Stats
$revenueResult = $conn->query("
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order_value
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
    AND order_status NOT IN ('cancelled')
");
$revenueStats = $revenueResult->fetch_assoc();

// Completed Revenue
$completedResult = $conn->query("
    SELECT SUM(total_amount) as completed_revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
    AND order_status = 'delivered'
");
$completedStats = $completedResult->fetch_assoc();

// New Customers
$newCustomers = $conn->query("
    SELECT COUNT(*) as count FROM users 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
")->fetch_assoc()['count'];

// Top Products
$topProducts = $conn->query("
    SELECT p.id, p.name, p.main_image, p.price,
           SUM(oi.quantity) as total_sold,
           SUM(oi.quantity * oi.product_price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN '$startDate' AND '$endDate'
    AND o.order_status NOT IN ('cancelled')
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 10
");

// Sales by Category
$salesByCategory = $conn->query("
    SELECT p.category,
           SUM(oi.quantity) as total_sold,
           SUM(oi.quantity * oi.product_price) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE DATE(o.created_at) BETWEEN '$startDate' AND '$endDate'
    AND o.order_status NOT IN ('cancelled')
    GROUP BY p.category
    ORDER BY revenue DESC
");

// Daily Revenue for Chart
$dailyRevenue = $conn->query("
    SELECT DATE(created_at) as date,
           COUNT(*) as orders,
           SUM(total_amount) as revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
    AND order_status NOT IN ('cancelled')
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");

$chartLabels = [];
$chartOrders = [];
$chartRevenue = [];
while ($row = $dailyRevenue->fetch_assoc()) {
    $chartLabels[] = date('M j', strtotime($row['date']));
    $chartOrders[] = $row['orders'];
    $chartRevenue[] = $row['revenue'];
}

// Order Status Distribution
$statusDist = $conn->query("
    SELECT order_status, COUNT(*) as count
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
    GROUP BY order_status
");

$statusLabels = [];
$statusCounts = [];
while ($row = $statusDist->fetch_assoc()) {
    $statusLabels[] = ucfirst($row['order_status']);
    $statusCounts[] = $row['count'];
}

// Payment Method Distribution
$paymentDist = $conn->query("
    SELECT payment_method, COUNT(*) as count
    FROM orders 
    WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'
    AND order_status NOT IN ('cancelled')
    GROUP BY payment_method
");

$paymentLabels = [];
$paymentCounts = [];
while ($row = $paymentDist->fetch_assoc()) {
    $paymentLabels[] = ucfirst(str_replace('_', ' ', $row['payment_method']));
    $paymentCounts[] = $row['count'];
}
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
        <p class="text-gray-500">Business performance overview</p>
    </div>
    <button onclick="window.print()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition print:hidden">
        <i class="bi bi-printer"></i> Print Report
    </button>
</div>

<!-- Period Filter -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6 print:hidden">
    <form action="" method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex gap-2">
            <a href="?period=today" class="px-4 py-2 rounded-lg <?php echo $period === 'today' ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">Today</a>
            <a href="?period=week" class="px-4 py-2 rounded-lg <?php echo $period === 'week' ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">This Week</a>
            <a href="?period=month" class="px-4 py-2 rounded-lg <?php echo $period === 'month' ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">This Month</a>
            <a href="?period=year" class="px-4 py-2 rounded-lg <?php echo $period === 'year' ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">This Year</a>
        </div>
        <div class="flex items-center gap-2 ml-auto">
            <input type="date" name="start_date" value="<?php echo $startDate; ?>" 
                   class="px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
            <span class="text-gray-400">to</span>
            <input type="date" name="end_date" value="<?php echo $endDate; ?>" 
                   class="px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
            <input type="hidden" name="period" value="custom">
            <button type="submit" class="px-4 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
                Apply
            </button>
        </div>
    </form>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="p-6 bg-white rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-green-100 text-green-600">
                <i class="bi bi-currency-dollar text-xl"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800"><?php echo CURRENCY . number_format($revenueStats['total_revenue'] ?? 0, 2); ?></p>
        <p class="text-sm text-gray-500 mt-1">Total Revenue</p>
    </div>
    <div class="p-6 bg-white rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <i class="bi bi-bag-check text-xl"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800"><?php echo $revenueStats['total_orders'] ?? 0; ?></p>
        <p class="text-sm text-gray-500 mt-1">Total Orders</p>
    </div>
    <div class="p-6 bg-white rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-purple-100 text-purple-600">
                <i class="bi bi-graph-up text-xl"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800"><?php echo CURRENCY . number_format($revenueStats['avg_order_value'] ?? 0, 2); ?></p>
        <p class="text-sm text-gray-500 mt-1">Avg Order Value</p>
    </div>
    <div class="p-6 bg-white rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gold-100 text-gold-600">
                <i class="bi bi-people text-xl"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800"><?php echo $newCustomers; ?></p>
        <p class="text-sm text-gray-500 mt-1">New Customers</p>
    </div>
</div>

<!-- Charts Row -->
<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Revenue & Orders</h3>
        <canvas id="revenueChart" height="100"></canvas>
    </div>
    
    <!-- Order Status Pie -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Order Status</h3>
        <canvas id="statusChart" height="200"></canvas>
    </div>
</div>

<!-- Second Charts Row -->
<div class="grid lg:grid-cols-2 gap-6 mb-6">
    <!-- Sales by Category -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Sales by Category</h3>
        <div class="space-y-4">
            <?php 
            $salesByCategory->data_seek(0);
            $maxRevenue = 0;
            while($cat = $salesByCategory->fetch_assoc()) {
                if ($cat['revenue'] > $maxRevenue) $maxRevenue = $cat['revenue'];
            }
            $salesByCategory->data_seek(0);
            ?>
            <?php while ($cat = $salesByCategory->fetch_assoc()): ?>
                <?php $percent = $maxRevenue > 0 ? ($cat['revenue'] / $maxRevenue) * 100 : 0; ?>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-medium text-gray-700"><?php echo $cat['category'] ?: 'Uncategorized'; ?></span>
                        <span class="text-sm text-gray-500"><?php echo CURRENCY . number_format($cat['revenue'], 2); ?></span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-gold-400 to-gold-500 rounded-full" style="width: <?php echo $percent; ?>%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1"><?php echo $cat['total_sold']; ?> items sold</p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <!-- Payment Methods -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Payment Methods</h3>
        <canvas id="paymentChart" height="200"></canvas>
    </div>
</div>

<!-- Top Products Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Top Selling Products</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">#</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Product</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Price</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Sold</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $rank = 1; while ($product = $topProducts->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 font-bold text-sm">
                                <?php echo $rank++; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php if ($product['main_image']): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/products/<?php echo $product['main_image']; ?>" 
                                         alt="" class="w-10 h-10 object-cover rounded-lg">
                                <?php else: ?>
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-image text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="font-medium text-gray-800"><?php echo htmlspecialchars($product['name']); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?php echo CURRENCY . number_format($product['price'], 2); ?></td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-800"><?php echo $product['total_sold']; ?></span>
                            <span class="text-gray-500">units</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-green-600"><?php echo CURRENCY . number_format($product['total_revenue'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($topProducts->num_rows === 0): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            No sales data for this period
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chartLabels); ?>,
        datasets: [
            {
                label: 'Revenue (<?php echo CURRENCY; ?>)',
                data: <?php echo json_encode($chartRevenue); ?>,
                borderColor: '#D4AF37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y'
            },
            {
                label: 'Orders',
                data: <?php echo json_encode($chartOrders); ?>,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false
                }
            }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($statusLabels); ?>,
        datasets: [{
            data: <?php echo json_encode($statusCounts); ?>,
            backgroundColor: ['#fbbf24', '#3b82f6', '#8b5cf6', '#22c55e', '#ef4444'],
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Payment Chart
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
new Chart(paymentCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($paymentLabels); ?>,
        datasets: [{
            data: <?php echo json_encode($paymentCounts); ?>,
            backgroundColor: ['#D4AF37', '#6366f1', '#22c55e', '#ef4444'],
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

