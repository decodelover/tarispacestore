<?php
/**
 * Syre Bijouteries - Newsletter Subscription Handler
 */

require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL);
}

$email = sanitize($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setMessage('error', 'Please enter a valid email address');
    redirect($_SERVER['HTTP_REFERER'] ?? SITE_URL);
}

// Check if already subscribed
$checkStmt = $conn->prepare("SELECT status FROM newsletter_subscribers WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$existingSubscriber = $checkStmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email, status, created_at, unsubscribed_at) VALUES (?, 'active', NOW(), NULL) ON DUPLICATE KEY UPDATE status = 'active', unsubscribed_at = NULL");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    if ($existingSubscriber && $existingSubscriber['status'] === 'active') {
        setMessage('info', 'You are already subscribed to our newsletter!');
    } else {
        setMessage('success', 'Thank you for subscribing! You\'ll receive our latest updates soon.');
    }
} else {
    setMessage('error', 'Sorry, there was an error. Please try again.');
}

redirect($_SERVER['HTTP_REFERER'] ?? SITE_URL);

