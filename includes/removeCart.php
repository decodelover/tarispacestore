<?php
/**
 * Remove Item from Cart
 * Handles removing products from shopping cart
 */

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if ($product_id > 0) {
        // Remove item from cart
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['product_id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                setMessage('success', 'Item removed from cart');
                break;
            }
        }
        
        // Re-index array
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    
    // Redirect back to cart page
    redirect(SITE_URL . '/cart.php');
} else {
    redirect(SITE_URL . '/cart.php');
}

?>
