<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

// Accept both JSON and standard form submissions
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
$payload = is_array($jsonData) ? $jsonData : $_POST;

if (empty($payload['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$productId = (int)$payload['product_id'];
$quantity = isset($payload['quantity']) ? (int)$payload['quantity'] : 1;
$quantity = max(1, $quantity);

// Validate active product exists
$stmt = $conn->prepare("SELECT id, name, price, sale_price, main_image, stock_quantity, status FROM products WHERE id = ? AND status = 'active'");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

if ((int)$product['stock_quantity'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'This product is out of stock']);
    exit;
}

// Initialize cart if needed
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add or update cart
if (isset($_SESSION['cart'][$productId])) {
    $newQuantity = (int) $_SESSION['cart'][$productId]['quantity'] + $quantity;
    $_SESSION['cart'][$productId]['quantity'] = min($newQuantity, (int) $product['stock_quantity']);
} else {
    $_SESSION['cart'][$productId] = [
        'product_id' => $productId,
        'product_name' => $product['name'],
        'price' => $product['sale_price'] ?? $product['price'],
        'quantity' => min($quantity, (int) $product['stock_quantity']),
        'image' => $product['main_image'] ?? ''
    ];
}

// Calculate cart count
$cartCount = count($_SESSION['cart']);

echo json_encode([
    'success' => true,
    'message' => 'Product added to cart!',
    'cartCount' => $cartCount,
    'productName' => $product['name']
]);
