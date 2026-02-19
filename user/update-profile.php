<?php
/**
 * Syre Bijouteries - Update Profile Redirect
 * Redirects to profile.php which handles profile updates
 */

require_once __DIR__ . '/../includes/config.php';

// Redirect to profile page
header('Location: profile.php');
exit;

