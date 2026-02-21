<?php
/**
 * Admin Delete Product - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireProductManagementAccess();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $productId = (int)$_POST['id'];
    
    // Get product images first
    $stmt = $conn->prepare("SELECT main_image, additional_images FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if ($product) {
        // Delete main image
        if ($product['main_image'] && file_exists(UPLOAD_DIR . 'products/' . $product['main_image'])) {
            unlink(UPLOAD_DIR . 'products/' . $product['main_image']);
        }
        
        // Delete additional images
        if ($product['additional_images']) {
            $additionalImages = json_decode($product['additional_images'], true);
            if ($additionalImages) {
                foreach ($additionalImages as $img) {
                    if (file_exists(UPLOAD_DIR . 'products/' . $img)) {
                        unlink(UPLOAD_DIR . 'products/' . $img);
                    }
                }
            }
        }
        
        // Delete product
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $productId);
        
        if ($stmt->execute()) {
            setMessage('success', 'Product deleted successfully!');
        } else {
            setMessage('error', 'Failed to delete product');
        }
    } else {
        setMessage('error', 'Product not found');
    }
} else {
    setMessage('error', 'Invalid request');
}

redirect('products.php');
?>

