<?php
/**
 * Admin Activity Logs - Syre Bijouteries
 * Shows admin activity from the separate admins table
 */
$pageTitle = 'Activity Logs';
require_once 'includes/header.php';

// Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$activityType = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$adminId = isset($_GET['admin_id']) ? (int)$_GET['admin_id'] : 0;

$where = "1=1";
if ($search) {
    $where .= " AND (al.description LIKE '%" . $conn->real_escape_string($search) . "%' 
                OR a.name LIKE '%" . $conn->real_escape_string($search) . "%')";
}
if ($activityType) {
    $where .= " AND al.activity_type = '" . $conn->real_escape_string($activityType) . "'";
}
if ($adminId) {
    $where .= " AND al.admin_id = $adminId";
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 50;
$offset = ($page - 1) * $perPage;

$total = $conn->query("SELECT COUNT(*) as count FROM activity_logs al LEFT JOIN admins a ON al.admin_id = a.id WHERE $where")->fetch_assoc()['count'];
$totalPages = ceil($total / $perPage);

$logs = $conn->query("
    SELECT al.*, a.name as admin_name, a.email as admin_email
    FROM activity_logs al
    LEFT JOIN admins a ON al.admin_id = a.id
    WHERE $where
    ORDER BY al.created_at DESC
    LIMIT $offset, $perPage
");

// Get activity types
$activityTypes = $conn->query("SELECT DISTINCT activity_type FROM activity_logs ORDER BY activity_type");

// Handle clear logs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_logs'])) {
    $days = (int)$_POST['days'];
    if ($days > 0) {
        $conn->query("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL $days DAY)");
        setMessage('success', "Logs older than $days days have been cleared");
        redirect("activity-logs.php");
    }
}

// Icon mapping for activity types
$activityIcons = [
    'login' => 'box-arrow-in-right',
    'logout' => 'box-arrow-right',
    'order_created' => 'bag-plus',
    'order_updated' => 'bag-check',
    'product_created' => 'plus-circle',
    'product_updated' => 'pencil',
    'product_deleted' => 'trash',
    'user_created' => 'person-plus',
    'user_updated' => 'person-gear',
    'settings_updated' => 'gear',
    'payment_verified' => 'credit-card-2-front',
];

$activityColors = [
    'login' => 'green',
    'logout' => 'gray',
    'order_created' => 'blue',
    'order_updated' => 'purple',
    'product_created' => 'gold',
    'product_updated' => 'indigo',
    'product_deleted' => 'red',
    'user_created' => 'cyan',
    'user_updated' => 'teal',
    'settings_updated' => 'orange',
    'payment_verified' => 'emerald',
];
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Activity Logs</h1>
        <p class="text-gray-500">Track system activities and user actions</p>
    </div>
    <button onclick="openClearModal()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
        <i class="bi bi-trash"></i> Clear Old Logs
    </button>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Search logs..." 
                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
        </div>
        <select name="type" class="px-4 py-2 border border-gray-200 rounded-lg">
            <option value="">All Activities</option>
            <?php while ($type = $activityTypes->fetch_assoc()): ?>
                <option value="<?php echo $type['activity_type']; ?>" <?php echo $activityType === $type['activity_type'] ? 'selected' : ''; ?>>
                    <?php echo ucwords(str_replace('_', ' ', $type['activity_type'])); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="px-6 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
            <i class="bi bi-search"></i> Filter
        </button>
        <?php if ($search || $activityType || $adminId): ?>
            <a href="activity-logs.php" class="px-6 py-2 border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition text-center">
                Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Logs Timeline -->
<div class="bg-white rounded-xl shadow-sm p-6">
    <?php if ($logs->num_rows > 0): ?>
        <div class="space-y-4">
            <?php 
            $currentDate = '';
            while ($log = $logs->fetch_assoc()): 
                $logDate = date('F j, Y', strtotime($log['created_at']));
                if ($currentDate !== $logDate):
                    $currentDate = $logDate;
            ?>
                <div class="sticky top-0 bg-white py-2">
                    <span class="text-sm font-semibold text-gray-500"><?php echo $logDate; ?></span>
                </div>
            <?php endif; ?>
            
            <?php 
            $icon = $activityIcons[$log['activity_type']] ?? 'activity';
            $color = $activityColors[$log['activity_type']] ?? 'gray';
            ?>
            <div class="flex gap-4 p-4 hover:bg-gray-50 rounded-xl transition">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-600">
                        <i class="bi bi-<?php echo $icon; ?>"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-700">
                            <?php echo ucwords(str_replace('_', ' ', $log['activity_type'])); ?>
                        </span>
                        <span class="text-xs text-gray-400">
                            <?php echo date('g:i A', strtotime($log['created_at'])); ?>
                        </span>
                    </div>
                    <p class="text-gray-800">
                        <?php echo htmlspecialchars($log['description']); ?>
                    </p>
                    <?php if ($log['admin_name']): ?>
                        <div class="flex items-center gap-2 mt-2 text-sm text-gray-500">
                            <i class="bi bi-person-badge"></i>
                            <span class="text-gold-600">
                                <?php echo htmlspecialchars($log['admin_name']); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <?php if ($log['ip_address']): ?>
                        <div class="flex items-center gap-2 mt-1 text-xs text-gray-400">
                            <i class="bi bi-globe"></i>
                            <span><?php echo $log['ip_address']; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="mt-6 pt-6 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing <?php echo $offset + 1; ?> - <?php echo min($offset + $perPage, $total); ?> of <?php echo $total; ?>
                </p>
                <div class="flex items-center gap-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&type=<?php echo $activityType; ?>&search=<?php echo urlencode($search); ?>&admin_id=<?php echo $adminId; ?>" 
                           class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Prev</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?>&type=<?php echo $activityType; ?>&search=<?php echo urlencode($search); ?>&admin_id=<?php echo $adminId; ?>" 
                           class="px-3 py-1 rounded-lg text-sm <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&type=<?php echo $activityType; ?>&search=<?php echo urlencode($search); ?>&admin_id=<?php echo $adminId; ?>" 
                           class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-gray-100">
                <i class="bi bi-clock-history text-2xl text-gray-400"></i>
            </div>
            <p class="text-gray-500">No activity logs found</p>
        </div>
    <?php endif; ?>
</div>

<!-- Clear Logs Modal -->
<div id="clearModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeClearModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Clear Old Logs</h3>
        <form method="POST">
            <input type="hidden" name="clear_logs" value="1">
            <p class="text-gray-600 mb-4">Delete activity logs older than:</p>
            <div>
                <select name="days" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    <option value="7">7 days</option>
                    <option value="30" selected>30 days</option>
                    <option value="60">60 days</option>
                    <option value="90">90 days</option>
                    <option value="180">6 months</option>
                    <option value="365">1 year</option>
                </select>
            </div>
            <div class="flex gap-4 mt-6">
                <button type="button" onclick="closeClearModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">
                    Clear Logs
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openClearModal() {
    document.getElementById('clearModal').classList.remove('hidden');
}

function closeClearModal() {
    document.getElementById('clearModal').classList.add('hidden');
}
</script>

<style>
.bg-gold-100 { background-color: rgb(254 243 199); }
.text-gold-600 { color: #D4AF37; }
.text-gold-700 { color: #B8960C; }
.bg-cyan-100 { background-color: rgb(207 250 254); }
.text-cyan-600 { color: rgb(8 145 178); }
.text-cyan-700 { color: rgb(14 116 144); }
.bg-teal-100 { background-color: rgb(204 251 241); }
.text-teal-600 { color: rgb(13 148 136); }
.text-teal-700 { color: rgb(15 118 110); }
.bg-emerald-100 { background-color: rgb(209 250 229); }
.text-emerald-600 { color: rgb(5 150 105); }
.text-emerald-700 { color: rgb(4 120 87); }
</style>

<?php require_once 'includes/footer.php'; ?>

