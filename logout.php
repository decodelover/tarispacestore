<?php
/**
 * Syre Bijouteries - User Logout
 * Only clears user session, allows admin to remain logged in
 */

require_once __DIR__ . '/includes/config.php';

// Clear only USER session variables (not admin session)
unset($_SESSION['user_id']);
unset($_SESSION['user_type']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

// Set success message
$_SESSION['success'] = 'You have been logged out successfully';

// Redirect to home
header("Location: " . SITE_URL . "/index.php");
exit();
?>

