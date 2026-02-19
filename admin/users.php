<?php
/**
 * Admin Users (Customers) Management - Syre Bijouteries
 * Uses separate users table (customers only)
 */
$pageTitle = 'Customers';
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';

// Build query (no role filter as users table only has customers)
$where = "1=1";
$params = [];
$types = "";

if ($search) {
    $where .= " AND (CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $types .= "sss";
}

if ($status) {
    $where .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM users WHERE $where";
$stmt = $conn->prepare($countQuery);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalUsers = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalUsers / $perPage);

// Get users with order stats
$query = "
    SELECT u.*, 
           (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count,
           (SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE user_id = u.id AND payment_status = 'confirmed') as total_spent
    FROM users u
    WHERE $where
    ORDER BY u.created_at DESC
    LIMIT $perPage OFFSET $offset
";
$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result();

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($userId && $action) {
        switch($action) {
            case 'suspend':
                $conn->query("UPDATE users SET status = 'suspended' WHERE id = $userId");
                setMessage('success', 'User has been suspended');
                break;
            case 'activate':
                $conn->query("UPDATE users SET status = 'active' WHERE id = $userId");
                setMessage('success', 'User has been activated');
                break;
            case 'make_admin':
                $conn->query("UPDATE users SET role = 'admin' WHERE id = $userId");
                setMessage('success', 'User has been promoted to admin');
                break;
            case 'remove_admin':
                $conn->query("UPDATE users SET role = 'customer' WHERE id = $userId AND id != " . $_SESSION['user_id']);
                setMessage('success', 'Admin privileges removed');
                break;
        }
        redirect("users.php?" . $_SERVER['QUERY_STRING']);
    }
}

// Stats
$stats = $conn->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN role = 'customer' THEN 1 ELSE 0 END) as customers,
        SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active
    FROM users
")->fetch_assoc();
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Customers</h1>
        <p class="text-gray-500">Manage registered users</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-100">
        <p class="text-gray-500 text-sm">Total Users</p>
        <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['total']); ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100">
        <p class="text-gray-500 text-sm">Customers</p>
        <p class="text-2xl font-bold text-blue-600"><?php echo number_format($stats['customers']); ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100">
        <p class="text-gray-500 text-sm">Admins</p>
        <p class="text-2xl font-bold text-purple-600"><?php echo number_format($stats['admins']); ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100">
        <p class="text-gray-500 text-sm">Active</p>
        <p class="text-2xl font-bold text-green-600"><?php echo number_format($stats['active']); ?></p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="md:col-span-2">
            <div class="relative">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search by name, email, phone..."
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
            </div>
        </div>
        <div>
            <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Status</option>
                <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                <option value="suspended" <?php echo $status === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
            </select>
        </div>
        <div>
            <select name="role" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Roles</option>
                <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>Customer</option>
                <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-xl hover:bg-gray-700 transition">
                <i class="bi bi-filter"></i> Filter
            </button>
            <a href="users.php" class="px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Orders</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total Spent</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Joined</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if($users->num_rows > 0): ?>
                    <?php while($user = $users->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold">
                                        <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600"><?php echo $user['email']; ?></p>
                                <?php if($user['phone']): ?>
                                    <p class="text-xs text-gray-400"><?php echo $user['phone']; ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-800 font-medium"><?php echo $user['order_count']; ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-800 font-medium"><?php echo formatPrice($user['total_spent']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusClasses = [
                                    'active' => 'bg-green-100 text-green-700',
                                    'inactive' => 'bg-gray-100 text-gray-600',
                                    'suspended' => 'bg-red-100 text-red-700'
                                ];
                                $statusClass = $statusClasses[$user['status']] ?? 'bg-gray-100 text-gray-600';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="viewUser(<?php echo htmlspecialchars(json_encode($user)); ?>)"
                                            class="p-2 text-gray-400 hover:text-gold-500 hover:bg-gold-50 rounded-lg transition"
                                            title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="dropdown relative">
                                        <button class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu absolute right-0 top-full mt-1 bg-white rounded-lg shadow-xl border border-gray-100 py-1 w-40 z-10">
                                            <?php if($user['status'] === 'active'): ?>
                                                <form method="POST" class="contents">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="suspend">
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                        <i class="bi bi-slash-circle mr-2"></i> Suspend
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form method="POST" class="contents">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="activate">
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-green-50">
                                                        <i class="bi bi-check-circle mr-2"></i> Activate
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <?php if($user['role'] === 'customer'): ?>
                                                <form method="POST" class="contents">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="make_admin">
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-purple-600 hover:bg-purple-50">
                                                        <i class="bi bi-shield-check mr-2"></i> Make Admin
                                                    </button>
                                                </form>
                                            <?php elseif($user['id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" class="contents">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="action" value="remove_admin">
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                                                        <i class="bi bi-shield-minus mr-2"></i> Remove Admin
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <a href="orders.php?search=<?php echo urlencode($user['email']); ?>" 
                                               class="block px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                                                <i class="bi bi-bag mr-2"></i> View Orders
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="bi bi-people text-4xl"></i>
                                <p class="mt-2">No users found</p>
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
                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $perPage, $totalUsers); ?> of <?php echo $totalUsers; ?> users
            </p>
            <div class="flex items-center gap-2">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&role=<?php echo urlencode($role); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php endif; ?>
                
                <?php for($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&role=<?php echo urlencode($role); ?>" 
                       class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&role=<?php echo urlencode($role); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- User Details Modal -->
<div id="userModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeUserModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">User Details</h3>
            <button onclick="closeUserModal()" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div id="userModalContent">
            <!-- Content populated by JS -->
        </div>
    </div>
</div>

<script>
function viewUser(user) {
    const fullName = (user.first_name || '') + ' ' + (user.last_name || '');
    const content = `
        <div class="text-center mb-6">
            <div class="w-20 h-20 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold text-3xl mx-auto">
                ${(user.first_name || 'U').charAt(0).toUpperCase()}
            </div>
            <h4 class="mt-3 text-xl font-semibold text-gray-800">${fullName}</h4>
            <p class="text-gray-500">Customer</p>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Email</span>
                <span class="text-gray-800">${user.email}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Phone</span>
                <span class="text-gray-800">${user.phone || 'Not provided'}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Status</span>
                <span class="px-2 py-1 text-xs font-medium rounded-full ${
                    user.status === 'active' ? 'bg-green-100 text-green-700' : 
                    user.status === 'suspended' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600'
                }">${user.status.charAt(0).toUpperCase() + user.status.slice(1)}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Orders</span>
                <span class="text-gray-800">${user.order_count}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Total Spent</span>
                <span class="text-gray-800 font-semibold">₦${parseFloat(user.total_spent).toLocaleString()}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-gray-500">Joined</span>
                <span class="text-gray-800">${new Date(user.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })}</span>
            </div>
        </div>
        <div class="mt-6">
            <a href="orders.php?search=${encodeURIComponent(user.email)}" 
               class="block w-full text-center px-4 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                View Orders
            </a>
        </div>
    `;
    
    document.getElementById('userModalContent').innerHTML = content;
    document.getElementById('userModal').classList.remove('hidden');
}

function closeUserModal() {
    document.getElementById('userModal').classList.add('hidden');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeUserModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>

