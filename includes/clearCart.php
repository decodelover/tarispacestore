<?php
/**
 * Clear Cart
 * Handles clearing entire shopping cart
 */

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cart'] = [];
    setMessage('success', 'Cart cleared');
}

// Redirect back to cart page
redirect(SITE_URL . '/cart.php');

?>
