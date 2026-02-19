<?php
/**
 * Admin Testimonials Management - Syre Bijouteries
 */
$pageTitle = 'Testimonials';
require_once 'includes/header.php';

// Filters
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$where = "1=1";
if ($status) {
    $where .= " AND status = '" . $conn->real_escape_string($status) . "'";
}

// Get testimonials
$testimonials = $conn->query("
    SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) as customer_name
    FROM testimonials t
    LEFT JOIN users u ON t.user_id = u.id
    WHERE $where
    ORDER BY t.created_at DESC
");

// Stats
$stats = $conn->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN featured = 1 THEN 1 ELSE 0 END) as featured
    FROM testimonials
")->fetch_assoc();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $testimonialId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($testimonialId) {
        switch($action) {
            case 'approve':
                $conn->query("UPDATE testimonials SET status = 'approved' WHERE id = $testimonialId");
                setMessage('success', 'Testimonial approved successfully!');
                break;
            case 'reject':
                $conn->query("UPDATE testimonials SET status = 'rejected' WHERE id = $testimonialId");
                setMessage('success', 'Testimonial rejected');
                break;
            case 'feature':
                $conn->query("UPDATE testimonials SET featured = 1 WHERE id = $testimonialId");
                setMessage('success', 'Testimonial marked as featured');
                break;
            case 'unfeature':
                $conn->query("UPDATE testimonials SET featured = 0 WHERE id = $testimonialId");
                setMessage('success', 'Testimonial removed from featured');
                break;
            case 'delete':
                // Get image first
                $img = $conn->query("SELECT image FROM testimonials WHERE id = $testimonialId")->fetch_assoc();
                if ($img && $img['image'] && file_exists(UPLOAD_DIR . 'testimonials/' . $img['image'])) {
                    unlink(UPLOAD_DIR . 'testimonials/' . $img['image']);
                }
                $conn->query("DELETE FROM testimonials WHERE id = $testimonialId");
                setMessage('success', 'Testimonial deleted successfully!');
                break;
        }
        redirect("testimonials.php" . ($status ? "?status=$status" : ""));
    }
}
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Testimonials</h1>
        <p class="text-gray-500">Manage customer reviews</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <a href="testimonials.php" class="bg-white rounded-xl p-4 border <?php echo !$status ? 'border-gold-300 ring-2 ring-gold-100' : 'border-gray-100'; ?> hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Total</p>
        <p class="text-2xl font-bold text-gray-800"><?php echo $stats['total']; ?></p>
    </a>
    <a href="testimonials.php?status=pending" class="bg-yellow-50 rounded-xl p-4 border <?php echo $status === 'pending' ? 'border-yellow-300 ring-2 ring-yellow-100' : 'border-yellow-100'; ?> hover:shadow-md transition">
        <p class="text-yellow-600 text-sm">Pending</p>
        <p class="text-2xl font-bold text-yellow-700"><?php echo $stats['pending']; ?></p>
    </a>
    <a href="testimonials.php?status=approved" class="bg-green-50 rounded-xl p-4 border <?php echo $status === 'approved' ? 'border-green-300 ring-2 ring-green-100' : 'border-green-100'; ?> hover:shadow-md transition">
        <p class="text-green-600 text-sm">Approved</p>
        <p class="text-2xl font-bold text-green-700"><?php echo $stats['approved']; ?></p>
    </a>
    <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
        <p class="text-purple-600 text-sm">Featured</p>
        <p class="text-2xl font-bold text-purple-700"><?php echo $stats['featured']; ?></p>
    </div>
</div>

<!-- Testimonials Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if($testimonials->num_rows > 0): ?>
        <?php while($testimonial = $testimonials->fetch_assoc()): ?>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <?php if($testimonial['image']): ?>
                                <img src="<?php echo SITE_URL; ?>/uploads/testimonials/<?php echo $testimonial['image']; ?>" 
                                     class="w-12 h-12 rounded-full object-cover">
                            <?php else: ?>
                                <div class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold">
                                    <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 class="font-medium text-gray-800"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                                <p class="text-sm text-gray-500"><?php echo $testimonial['email']; ?></p>
                            </div>
                        </div>
                        <?php if($testimonial['featured']): ?>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 text-xs rounded-full">
                                <i class="bi bi-star-fill mr-1"></i> Featured
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Rating -->
                    <div class="flex items-center gap-1 mb-3">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i <= $testimonial['rating'] ? 'text-gold-400' : 'text-gray-200'; ?>"></i>
                        <?php endfor; ?>
                        <span class="text-sm text-gray-500 ml-2"><?php echo $testimonial['rating']; ?>/5</span>
                    </div>
                    
                    <!-- Message -->
                    <p class="text-gray-600 text-sm line-clamp-4 mb-4">
                        "<?php echo htmlspecialchars($testimonial['message']); ?>"
                    </p>
                    
                    <!-- Status Badge -->
                    <div class="flex items-center justify-between">
                        <?php
                        $statusClasses = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'approved' => 'bg-green-100 text-green-700',
                            'rejected' => 'bg-red-100 text-red-700'
                        ];
                        $statusClass = $statusClasses[$testimonial['status']] ?? 'bg-gray-100 text-gray-600';
                        ?>
                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                            <?php echo ucfirst($testimonial['status']); ?>
                        </span>
                        <span class="text-xs text-gray-400">
                            <?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center gap-2">
                    <?php if($testimonial['status'] === 'pending'): ?>
                        <form method="POST" class="contents">
                            <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="flex-1 px-3 py-2 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition">
                                <i class="bi bi-check-lg mr-1"></i> Approve
                            </button>
                        </form>
                        <form method="POST" class="contents">
                            <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="px-3 py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    <?php else: ?>
                        <?php if($testimonial['featured']): ?>
                            <form method="POST" class="contents">
                                <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                <input type="hidden" name="action" value="unfeature">
                                <button type="submit" class="flex-1 px-3 py-2 border border-gray-200 text-gray-600 text-sm rounded-lg hover:bg-gray-100 transition">
                                    <i class="bi bi-star mr-1"></i> Unfeature
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" class="contents">
                                <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                <input type="hidden" name="action" value="feature">
                                <button type="submit" class="flex-1 px-3 py-2 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition">
                                    <i class="bi bi-star-fill mr-1"></i> Feature
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <form method="POST" class="contents" onsubmit="return confirm('Delete this testimonial?')">
                        <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="px-3 py-2 text-red-500 hover:bg-red-50 text-sm rounded-lg transition">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-12">
            <div class="text-gray-400">
                <i class="bi bi-chat-square-quote text-4xl"></i>
                <p class="mt-2">No testimonials found</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.line-clamp-4 {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php require_once 'includes/footer.php'; ?>

