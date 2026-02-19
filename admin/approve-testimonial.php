<?php
/**
 * Admin Approve Testimonial - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $conn->prepare("UPDATE testimonials SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        setMessage('success', 'Testimonial approved successfully!');
    } else {
        setMessage('error', 'Failed to approve testimonial');
    }
}

redirect('testimonials.php');
?>

