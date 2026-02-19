<?php
/**
 * Admin Update Order Status - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mailer.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $orderStatus = isset($_POST['order_status']) ? sanitize($_POST['order_status']) : '';
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'orders.php';
    
    if ($orderId && $orderStatus) {
        // Valid statuses
        $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        
        if (in_array($orderStatus, $validStatuses)) {
            // Get order details for notification
            $stmt = $conn->prepare("SELECT o.order_number, o.user_id, u.email, u.first_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
            $stmt->bind_param("i", $orderId);
            $stmt->execute();
            $order = $stmt->get_result()->fetch_assoc();
            
            if ($order) {
                // Update order status
                $stmt = $conn->prepare("UPDATE orders SET order_status = ?, updated_at = NOW() WHERE id = ?");
                $stmt->bind_param("si", $orderStatus, $orderId);
                
                if ($stmt->execute()) {
                    // Create notification for user
                    $title = "Order Update";
                    $message = "Your order #{$order['order_number']} status has been updated to " . ucfirst($orderStatus);
                    
                    $notifStmt = $conn->prepare("INSERT INTO user_notifications (user_id, title, message, type) VALUES (?, ?, ?, 'order')");
                    $notifStmt->bind_param("iss", $order['user_id'], $title, $message);
                    $notifStmt->execute();
                    
                    // Send order status email
                    sendOrderStatusEmail($order['email'], $order['first_name'], $order['order_number'], $orderStatus);
                    
                    setMessage('success', 'Order status updated successfully!');
                } else {
                    setMessage('error', 'Failed to update order status');
                }
            } else {
                setMessage('error', 'Order not found');
            }
        } else {
            setMessage('error', 'Invalid status');
        }
    } else {
        setMessage('error', 'Invalid request');
    }
}

// Redirect back
$redirectUrl = isset($_POST['redirect']) ? $_POST['redirect'] : 'orders.php';
redirect($redirectUrl);
?>

