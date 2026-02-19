<?php
/**
 * Admin Delete Testimonial - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    // Get image first
    $stmt = $conn->prepare("SELECT image FROM testimonials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $testimonial = $stmt->get_result()->fetch_assoc();
    
    if ($testimonial) {
        // Delete image if exists
        if ($testimonial['image'] && file_exists(UPLOAD_DIR . 'testimonials/' . $testimonial['image'])) {
            unlink(UPLOAD_DIR . 'testimonials/' . $testimonial['image']);
        }
        
        // Delete testimonial
        $stmt = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setMessage('success', 'Testimonial deleted successfully!');
        } else {
            setMessage('error', 'Failed to delete testimonial');
        }
    }
}

redirect('testimonials.php');
?>

