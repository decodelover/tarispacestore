<?php
/**
 * Admin Newsletter Subscribers - Syre Bijouteries
 */
$pageTitle = 'Newsletter';
require_once 'includes/header.php';

// Filters
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$where = "1=1";
if ($status) {
    $where .= " AND status = '" . $conn->real_escape_string($status) . "'";
}
if ($search) {
    $where .= " AND email LIKE '%" . $conn->real_escape_string($search) . "%'";
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 50;
$offset = ($page - 1) * $perPage;

$total = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE $where")->fetch_assoc()['count'];
$totalPages = ceil($total / $perPage);

$subscribers = $conn->query("SELECT * FROM newsletter_subscribers WHERE $where ORDER BY created_at DESC LIMIT $offset, $perPage");

// Stats
$statsActive = $conn->query("SELECT COUNT(*) as c FROM newsletter_subscribers WHERE status = 'active'")->fetch_assoc()['c'];
$statsUnsubscribed = $conn->query("SELECT COUNT(*) as c FROM newsletter_subscribers WHERE status = 'unsubscribed'")->fetch_assoc()['c'];
$statsTotal = $statsActive + $statsUnsubscribed;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add') {
        $email = sanitize($_POST['email'] ?? '');
        
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?) ON DUPLICATE KEY UPDATE status = 'active'");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            setMessage('success', 'Subscriber added successfully!');
        } else {
            setMessage('error', 'Invalid email address');
        }
        redirect("newsletter.php");
    }
    
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM newsletter_subscribers WHERE id = $id");
        setMessage('success', 'Subscriber deleted');
        redirect("newsletter.php");
    }
    
    if ($action === 'toggle_status') {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE newsletter_subscribers SET status = IF(status = 'active', 'unsubscribed', 'active') WHERE id = $id");
        setMessage('success', 'Status updated');
        redirect("newsletter.php");
    }
    
    if ($action === 'export') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Email', 'Status', 'Subscribed Date']);
        
        $result = $conn->query("SELECT email, status, created_at FROM newsletter_subscribers WHERE status = 'active' ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [$row['email'], $row['status'], $row['created_at']]);
        }
        
        fclose($output);
        exit;
    }
    
    if ($action === 'bulk_delete') {
        $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
        if (!empty($ids)) {
            $idList = implode(',', array_map('intval', $ids));
            $conn->query("DELETE FROM newsletter_subscribers WHERE id IN ($idList)");
            setMessage('success', 'Selected subscribers deleted');
        }
        redirect("newsletter.php");
    }
}
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Newsletter Subscribers</h1>
        <p class="text-gray-500">Manage your email subscribers</p>
    </div>
    <div class="flex gap-2">
        <form method="POST" class="inline">
            <input type="hidden" name="action" value="export">
            <button type="submit" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                <i class="bi bi-download"></i> Export CSV
            </button>
        </form>
        <button onclick="openAddModal()" class="px-6 py-2 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg transition">
            <i class="bi bi-plus-lg"></i> Add Subscriber
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="p-4 bg-white rounded-xl shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-gold-100 text-gold-600">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsTotal; ?></p>
                <p class="text-sm text-gray-500">Total</p>
            </div>
        </div>
    </div>
    <div class="p-4 bg-white rounded-xl shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-100 text-green-600">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsActive; ?></p>
                <p class="text-sm text-gray-500">Active</p>
            </div>
        </div>
    </div>
    <div class="p-4 bg-white rounded-xl shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-red-100 text-red-600">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsUnsubscribed; ?></p>
                <p class="text-sm text-gray-500">Unsubscribed</p>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Search by email..." 
                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
        </div>
        <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg">
            <option value="">All Status</option>
            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="unsubscribed" <?php echo $status === 'unsubscribed' ? 'selected' : ''; ?>>Unsubscribed</option>
        </select>
        <button type="submit" class="px-6 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
            <i class="bi bi-search"></i> Filter
        </button>
    </form>
</div>

<!-- Subscribers Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <form id="bulkForm" method="POST">
        <input type="hidden" name="action" value="bulk_delete">
        
        <div class="p-4 border-b border-gray-100 flex items-center gap-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-gray-300 text-gold-500">
                <span class="text-sm text-gray-600">Select All</span>
            </label>
            <button type="submit" onclick="return confirm('Delete selected subscribers?')" 
                    class="px-4 py-2 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                <i class="bi bi-trash"></i> Delete Selected
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left w-10"></th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Subscribed</th>
                        <th class="px-4 py-3 text-right text-sm font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($subscribers->num_rows > 0): ?>
                        <?php while ($sub = $subscribers->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="ids[]" value="<?php echo $sub['id']; ?>" 
                                           class="sub-checkbox w-4 h-4 rounded border-gray-300 text-gold-500">
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-gray-800"><?php echo htmlspecialchars($sub['email']); ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if ($sub['status'] === 'active'): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">Active</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">Unsubscribed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500">
                                    <?php echo date('M j, Y', strtotime($sub['created_at'])); ?>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                                        <button type="submit" class="p-2 text-gray-400 hover:text-gold-600 rounded-lg transition" title="Toggle Status">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                    <form method="POST" class="inline" onsubmit="return confirm('Delete this subscriber?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-lg transition" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-gray-500">
                                <i class="bi bi-envelope-at text-4xl text-gray-300"></i>
                                <p class="mt-2">No subscribers found</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing <?php echo $offset + 1; ?> - <?php echo min($offset + $perPage, $total); ?> of <?php echo $total; ?>
            </p>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Prev</a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 rounded-lg text-sm <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Next</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Add Subscriber Modal -->
<div id="addModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeAddModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Add Subscriber</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                       placeholder="email@example.com">
            </div>
            <div class="flex gap-4 mt-6">
                <button type="button" onclick="closeAddModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                    Add Subscriber
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.sub-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
});

function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}
</script>

<?php require_once 'includes/footer.php'; ?>

