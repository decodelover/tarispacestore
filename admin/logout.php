<?php
/**
 * Admin Logout - Syre Bijouteries
 * Only clears admin session, allows user to remain logged in
 */
require_once __DIR__ . '/../includes/config.php';

// Log the logout for admin
if (isAdminLoggedIn()) {
    logAdminActivity($conn, $_SESSION['admin_id'], 'admin_logout', 'Admin logged out');
}

// Clear only ADMIN session variables (not user session)
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_role']);
unset($_SESSION['admin_type']);

// Redirect to login
header("Location: login.php");
exit();
?>

