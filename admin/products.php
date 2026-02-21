<?php
/**
 * Admin Products Management - Syre Bijouteries
 * List, search, filter products
 */
require_once __DIR__ . '/../includes/config.php';
requireProductManagementAccess();

$audienceOptions = getStoreAudienceOptions();
$styleOptions = getStoreStyleOptions();
$categoryOptions = getStoreCategoryOptions();

$pageTitle = 'Products';
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 15;
$offset = ($page - 1) * $perPage;

// Filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$audience = isset($_GET['audience']) ? sanitize($_GET['audience']) : '';
$style = isset($_GET['style']) ? sanitize($_GET['style']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : '';

if ($audience !== '' && !in_array($audience, $audienceOptions, true)) {
    $audience = '';
}
if ($style !== '' && !in_array($style, $styleOptions, true)) {
    $style = '';
}
if ($category !== '' && !in_array($category, $categoryOptions, true)) {
    $category = '';
}

// Build query
$where = "1=1";
$params = [];
$types = "";

if ($search) {
    $where .= " AND (name LIKE ? OR description LIKE ? OR brand LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

if ($category) {
    $where .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($audience) {
    $where .= " AND brand = ?";
    $params[] = $audience;
    $types .= "s";
}

if ($style) {
    $where .= " AND movement_type = ?";
    $params[] = $style;
    $types .= "s";
}

if ($status) {
    $where .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($filter === 'low_stock') {
    $where .= " AND stock_quantity <= 10";
}

if ($filter === 'featured') {
    $where .= " AND featured = 1";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM products WHERE $where";
$stmt = $conn->prepare($countQuery);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalProducts = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $perPage);

// Get products
$query = "SELECT * FROM products WHERE $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get categories for filter
$escapedCategories = array_map([$conn, 'real_escape_string'], $categoryOptions);
$categories = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category IN ('" . implode("','", $escapedCategories) . "') ORDER BY category");
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Products</h1>
        <p class="text-gray-500">Manage your product catalog</p>
    </div>
    <a href="add-product.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-gold-500/30 transition">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-7 gap-4">
        <div class="md:col-span-2">
            <div class="relative">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search products..."
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
            </div>
        </div>
        <div>
            <select name="category" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Categories</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['category']; ?>" <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                        <?php echo $cat['category']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <select name="audience" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Audiences</option>
                <?php foreach ($audienceOptions as $audienceOption): ?>
                    <option value="<?php echo htmlspecialchars($audienceOption); ?>" <?php echo $audience === $audienceOption ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($audienceOption); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <select name="style" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Styles</option>
                <?php foreach ($styleOptions as $styleOption): ?>
                    <option value="<?php echo htmlspecialchars($styleOption); ?>" <?php echo $style === $styleOption ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($styleOption); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                <option value="">All Status</option>
                <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                <option value="out_of_stock" <?php echo $status === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-xl hover:bg-gray-700 transition">
                <i class="bi bi-filter"></i> Filter
            </button>
            <a href="products.php" class="px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>
    
    <!-- Quick Filters -->
    <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-100">
        <a href="products.php" class="px-3 py-1 text-sm rounded-full <?php echo !$filter ? 'bg-gold-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?> transition">
            All Products
        </a>
        <a href="products.php?filter=featured" class="px-3 py-1 text-sm rounded-full <?php echo $filter === 'featured' ? 'bg-gold-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?> transition">
            <i class="bi bi-star-fill text-xs"></i> Featured
        </a>
        <a href="products.php?filter=low_stock" class="px-3 py-1 text-sm rounded-full <?php echo $filter === 'low_stock' ? 'bg-gold-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?> transition">
            <i class="bi bi-exclamation-triangle text-xs"></i> Low Stock
        </a>
    </div>
</div>

<!-- Products Table -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if($products->num_rows > 0): ?>
                    <?php while($product = $products->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                        <?php if($product['main_image']): 
                                            $isUrl = filter_var($product['main_image'], FILTER_VALIDATE_URL);
                                            $imgSrc = $isUrl ? $product['main_image'] : SITE_URL . '/uploads/products/' . $product['main_image'];
                                        ?>
                                            <img src="<?php echo $imgSrc; ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                 class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <i class="bi bi-image text-2xl"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-medium text-gray-800 truncate max-w-xs">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </h4>
                                        <p class="text-sm text-gray-500 truncate max-w-xs">
                                            <?php
                                            $metaParts = array_filter([
                                                $product['brand'] ?? '',
                                                $product['movement_type'] ?? '',
                                                $product['case_material'] ?? ''
                                            ]);
                                            echo htmlspecialchars(!empty($metaParts) ? implode(' - ', $metaParts) : 'No product metadata');
                                            ?>
                                        </p>
                                        <?php if($product['featured']): ?>
                                            <span class="inline-flex items-center gap-1 text-xs text-gold-600">
                                                <i class="bi bi-star-fill"></i> Featured
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-lg">
                                    <?php echo $product['category']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-800"><?php echo formatPrice($product['sale_price'] ?? $product['price']); ?></div>
                                <?php if($product['sale_price']): ?>
                                    <div class="text-sm text-gray-400 line-through"><?php echo formatPrice($product['price']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $stockClass = $product['stock_quantity'] <= 10 
                                    ? ($product['stock_quantity'] <= 5 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') 
                                    : 'bg-green-100 text-green-700';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-lg <?php echo $stockClass; ?>">
                                    <?php echo $product['stock_quantity']; ?> in stock
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusClasses = [
                                    'active' => 'bg-green-100 text-green-700',
                                    'inactive' => 'bg-gray-100 text-gray-600',
                                    'out_of_stock' => 'bg-red-100 text-red-700'
                                ];
                                $statusClass = $statusClasses[$product['status']] ?? 'bg-gray-100 text-gray-600';
                                ?>
                                <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $statusClass; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $product['status'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" 
                                       target="_blank"
                                       class="p-2 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-lg transition"
                                       title="View on site">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                                       class="p-2 text-gray-400 hover:text-gold-500 hover:bg-gold-50 rounded-lg transition"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars(addslashes($product['name'])); ?>')" 
                                            class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400">
                                <i class="bi bi-box-seam text-4xl"></i>
                                <p class="mt-2">No products found</p>
                                <?php if($search || $category || $audience || $style || $status): ?>
                                    <a href="products.php" class="text-gold-600 hover:underline mt-2 inline-block">Clear filters</a>
                                <?php else: ?>
                                    <a href="add-product.php" class="text-gold-600 hover:underline mt-2 inline-block">Add your first product</a>
                                <?php endif; ?>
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
                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $perPage, $totalProducts); ?> of <?php echo $totalProducts; ?> products
            </p>
            <div class="flex items-center gap-2">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&audience=<?php echo urlencode($audience); ?>&style=<?php echo urlencode($style); ?>&status=<?php echo urlencode($status); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                <?php endif; ?>
                
                <?php for($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&audience=<?php echo urlencode($audience); ?>&style=<?php echo urlencode($style); ?>&status=<?php echo urlencode($status); ?>" 
                       class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?> transition">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&audience=<?php echo urlencode($audience); ?>&style=<?php echo urlencode($style); ?>&status=<?php echo urlencode($status); ?>" 
                       class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeDeleteModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-trash text-3xl text-red-500"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Delete Product</h3>
            <p class="text-gray-500 mb-6">Are you sure you want to delete <strong id="deleteProductName"></strong>? This action cannot be undone.</p>
            <div class="flex gap-4">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-3 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" action="delete-product.php" class="flex-1">
                    <input type="hidden" name="id" id="deleteProductId">
                    <button type="submit" class="w-full px-4 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteProduct(id, name) {
    document.getElementById('deleteProductId').value = id;
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>

