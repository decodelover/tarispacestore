<?php
/**
 * Syre Bijouteries - Session Management
 * Handles user authentication and session checks
 */

// Session already started in config.php

// Check if user is logged in and update session if needed
if (isset($_SESSION['user_id'])) {
    global $conn;
    
    // Verify user still exists and is active
    $user_id = $_SESSION['user_id'];
    $query = "SELECT id, role, email, first_name, last_name, status FROM users WHERE id = $user_id AND status = 'active'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    } else {
        // User is no longer active or doesn't exist, destroy session
        session_destroy();
        redirect(SITE_URL . '/login.php');
    }
}

// Constant for session timeout (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Check session timeout
if (isset($_SESSION['last_activity'])) {
    if ((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        session_destroy();
        redirect(SITE_URL . '/index.php');
    }
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>

