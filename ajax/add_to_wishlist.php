<?php
/**
 * Syre Bijouteries - Add to Wishlist AJAX Handler
 */

header('Content-Type: application/json');

session_start();
require_once __DIR__ . '/../includes/config.php';

// Initialize wishlist
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$product_id = (int)($data['product_id'] ?? 0);
$name = $data['name'] ?? '';
$price = (float)($data['price'] ?? 0);
$image = $data['image'] ?? '';
$category = $data['category'] ?? '';

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

// If product details are not provided, fetch from database
if ($name === '' || $price <= 0 || $image === '' || $category === '') {
    $stmt = $conn->prepare("SELECT name, price, sale_price, main_image, category FROM products WHERE id = ? AND status = 'active' LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if ($product) {
            if ($name === '') {
                $name = $product['name'] ?? '';
            }
            if ($price <= 0) {
                $price = (float)($product['sale_price'] ?? 0) > 0 ? (float)$product['sale_price'] : (float)($product['price'] ?? 0);
            }
            if ($image === '') {
                $image = $product['main_image'] ?? '';
            }
            if ($category === '') {
                $category = $product['category'] ?? '';
            }
        }
    }
}

// Check if already in wishlist
if (isset($_SESSION['wishlist'][$product_id])) {
    echo json_encode(['success' => false, 'message' => 'Item already in wishlist']);
    exit;
}

// Add to wishlist
$_SESSION['wishlist'][$product_id] = [
    'name' => $name,
    'price' => $price,
    'image' => $image,
    'category' => $category,
    'added_at' => date('Y-m-d H:i:s')
];

echo json_encode([
    'success' => true, 
    'message' => 'Added to wishlist!',
    'wishlist_count' => count($_SESSION['wishlist'])
]);

