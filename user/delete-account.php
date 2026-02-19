<?php
/**
 * Syre Bijouteries - Delete Account
 * Handles account deletion request
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Check if user has any pending orders
$pending_sql = "SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id AND order_status IN ('pending', 'processing', 'shipped')";
$pending_result = $conn->query($pending_sql);
$pending_count = $pending_result->fetch_assoc()['count'] ?? 0;

if ($pending_count > 0) {
    setMessage('error', 'You cannot delete your account while you have pending orders. Please wait for all orders to be delivered or cancelled.');
    redirect('profile.php');
}

// Soft delete - mark account as inactive
$update_sql = "UPDATE users SET status = 'deleted', email = CONCAT(email, '_deleted_" . time() . "'), updated_at = NOW() WHERE id = $user_id";

if ($conn->query($update_sql)) {
    // Destroy session
    session_destroy();
    
    // Start new session to show message
    session_start();
    setMessage('success', 'Your account has been successfully deleted. We\'re sorry to see you go!');
    redirect(SITE_URL . '/index.php');
} else {
    setMessage('error', 'Failed to delete account. Please contact support.');
    redirect('profile.php');
}

