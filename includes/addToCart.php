<?php
/**
 * Add Item to Cart
 * Handles adding products to shopping cart
 */

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($product_id > 0 && $quantity > 0) {
        // Get product details
        $product = getProductById($product_id);
        
        if ($product) {
            // Check if product is in stock
            if ($product['stock_quantity'] < $quantity) {
                setMessage('error', 'Not enough stock available');
            } else {
                // Initialize cart if not exists
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                
                // Add or update cart using product_id as key
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$product_id] = [
                        'product_id' => $product_id,
                        'product_name' => $product['name'],
                        'price' => $product['sale_price'] ?? $product['price'],
                        'quantity' => $quantity,
                        'image' => $product['main_image'] ?? ''
                    ];
                }
                
                setMessage('success', $product['name'] . ' added to cart!');
            }
        } else {
            setMessage('error', 'Product not found');
        }
    }
    
    // Redirect back to previous page or products page
    $redirect_url = $_POST['redirect_url'] ?? (SITE_URL . '/products.php');
    redirect($redirect_url);
} else {
    redirect(SITE_URL . '/products.php');
}

?>
