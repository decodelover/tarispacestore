<?php
/**
 * Syre Bijouteries - Additional Functions
 * Utility functions for products, orders, and site operations
 */

require_once __DIR__ . '/config.php';

/**
 * Get all products with pagination and filtering
 */
function getAllProducts($page = 1, $search = '', $category = '', $sort = 'newest') {
    global $conn;
    
    $offset = ($page - 1) * PRODUCTS_PER_PAGE;
    $where = "WHERE status = 'active'";
    
    if (!empty($search)) {
        $search = sanitize($search);
        $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
    }
    
    if (!empty($category)) {
        $category = sanitize($category);
        $where .= " AND category = '$category'";
    }
    
    $orderBy = "created_at DESC";
    if ($sort === 'price_low') {
        $orderBy = "price ASC";
    } elseif ($sort === 'price_high') {
        $orderBy = "price DESC";
    } elseif ($sort === 'popular') {
        $orderBy = "views DESC";
    }
    
    $query = "SELECT * FROM products $where ORDER BY $orderBy LIMIT $offset, " . PRODUCTS_PER_PAGE;
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get total product count with filters
 */
function getProductCount($search = '', $category = '') {
    global $conn;
    
    $where = "WHERE status = 'active'";
    
    if (!empty($search)) {
        $search = sanitize($search);
        $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
    }
    
    if (!empty($category)) {
        $category = sanitize($category);
        $where .= " AND category = '$category'";
    }
    
    $query = "SELECT COUNT(*) as total FROM products $where";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    
    return $row['total'] ?? 0;
}

/**
 * Get featured products
 */
function getFeaturedProducts($limit = 6) {
    global $conn;
    
    $query = "SELECT * FROM products WHERE status = 'active' AND featured = 1 ORDER BY created_at DESC LIMIT $limit";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get single product by ID
 */
function getProductById($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "SELECT * FROM products WHERE id = $id AND status = 'active'";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get product by slug
 */
function getProductBySlug($slug) {
    global $conn;
    
    $slug = sanitize($slug);
    $query = "SELECT * FROM products WHERE slug = '$slug' AND status = 'active'";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Increment product views
 */
function incrementProductViews($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "UPDATE products SET views = views + 1 WHERE id = $id";
    
    return $conn->query($query);
}

/**
 * Get approved testimonials
 */
function getApprovedTestimonials($limit = 0) {
    global $conn;
    
    $limit_query = $limit > 0 ? "LIMIT $limit" : '';
    $query = "SELECT * FROM testimonials WHERE status = 'approved' ORDER BY featured DESC, created_at DESC $limit_query";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get gallery images
 */
function getGalleryImages($category = '', $limit = 0) {
    global $conn;
    
    $where = "WHERE status = 'active'";
    
    if (!empty($category)) {
        $category = sanitize($category);
        $where .= " AND category = '$category'";
    }
    
    $limit_query = $limit > 0 ? "LIMIT $limit" : '';
    $query = "SELECT * FROM gallery $where ORDER BY featured DESC, display_order ASC $limit_query";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get user by email
 */
function getUserByEmail($email) {
    global $conn;
    
    $email = sanitize($email);
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get user by ID
 */
function getUserById($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Create a new order
 */
function createOrder($user_id, $items, $shipping_address, $shipping_city, $shipping_state, $shipping_phone, $notes = '', $payment_method = 'bank_transfer') {
    global $conn;
    
    $user_id = (int)$user_id;
    $total_amount = 0;
    $defaultShippingFee = (float) getSetting('shipping_fee', '5000');
    $freeShippingThreshold = (float) getSetting('free_shipping_threshold', '100000');
    $shipping_fee = max(0, $defaultShippingFee);
    
    // Calculate total
    foreach ($items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Free shipping threshold is controlled from admin settings.
    if ($freeShippingThreshold > 0 && $total_amount >= $freeShippingThreshold) {
        $shipping_fee = 0;
    }
    
    $grand_total = $total_amount + $shipping_fee;
    $order_number = 'ORD-' . strtoupper(substr(uniqid(), -8));
    
    $shipping_address = sanitize($shipping_address);
    $shipping_city = sanitize($shipping_city);
    $shipping_state = sanitize($shipping_state);
    $shipping_phone = sanitize($shipping_phone);
    $notes = sanitize($notes);
    $payment_method = sanitize($payment_method);
    
    $query = "INSERT INTO orders (user_id, order_number, total_amount, shipping_fee, grand_total, payment_method, shipping_address, shipping_city, shipping_state, shipping_phone, notes) 
              VALUES ($user_id, '$order_number', $total_amount, $shipping_fee, $grand_total, '$payment_method', '$shipping_address', '$shipping_city', '$shipping_state', '$shipping_phone', '$notes')";
    
    if ($conn->query($query)) {
        $order_id = $conn->insert_id;
        
        // Add order items
        foreach ($items as $item) {
            $product_id = (int)$item['product_id'];
            $product_name = sanitize($item['product_name']);
            $product_price = (float)$item['price'];
            $quantity = (int)$item['quantity'];
            $subtotal = $product_price * $quantity;
            
            $item_query = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) 
                          VALUES ($order_id, $product_id, '$product_name', $product_price, $quantity, $subtotal)";
            $conn->query($item_query);
        }
        
        // Create notification for user
        $notif_title = "Order Placed Successfully!";
        $notif_message = "Your order #$order_number has been placed. " . ($payment_method === 'bank_transfer' ? "Please complete your payment." : "You will pay on delivery.");
        $notif_query = "INSERT INTO user_notifications (user_id, type, title, message, link) VALUES ($user_id, 'order', '$notif_title', '$notif_message', 'user/order-detail.php?id=$order_id')";
        $conn->query($notif_query);
        
        // Send order confirmation email
        require_once __DIR__ . '/mailer.php';
        $user = getUserById($user_id);
        if ($user) {
            $orderData = [
                'id' => $order_id,
                'order_number' => $order_number,
                'total_amount' => $total_amount,
                'shipping_fee' => $shipping_fee,
                'grand_total' => $grand_total,
                'payment_method' => $payment_method,
                'shipping_address' => $shipping_address,
                'shipping_city' => $shipping_city,
                'shipping_state' => $shipping_state,
                'shipping_phone' => $shipping_phone,
                'created_at' => date('Y-m-d H:i:s'),
                'items' => []
            ];
            
            // Get order items for email
            foreach ($items as $item) {
                $orderData['items'][] = [
                    'product_name' => $item['product_name'],
                    'product_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ];
            }
            
            sendOrderConfirmationEmail($user['email'], $user['first_name'], $orderData);
        }
        
        return $order_id;
    }
    
    return false;
}

/**
 * Get user orders
 */
function getUserOrders($user_id, $limit = 0) {
    global $conn;
    
    $user_id = (int)$user_id;
    $limit_query = $limit > 0 ? "LIMIT $limit" : '';
    
    $query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC $limit_query";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get order details
 */
function getOrderDetails($order_id) {
    global $conn;
    
    $order_id = (int)$order_id;
    $query = "SELECT * FROM orders WHERE id = $order_id";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get order items
 */
function getOrderItems($order_id) {
    global $conn;
    
    $order_id = (int)$order_id;
    $query = "SELECT * FROM order_items WHERE order_id = $order_id";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Update order status (Admin only)
 */
function updateOrderStatus($order_id, $status) {
    global $conn;
    
    $order_id = (int)$order_id;
    $status = sanitize($status);
    
    $query = "UPDATE orders SET order_status = '$status', updated_at = NOW() WHERE id = $order_id";
    
    return $conn->query($query);
}

/**
 * Update payment status
 */
function updatePaymentStatus($order_id, $status, $proof_path = '') {
    global $conn;
    
    $order_id = (int)$order_id;
    $status = sanitize($status);
    
    if (!empty($proof_path)) {
        $proof_path = sanitize($proof_path);
        $query = "UPDATE orders SET payment_status = '$status', payment_proof = '$proof_path', updated_at = NOW() WHERE id = $order_id";
    } else {
        $query = "UPDATE orders SET payment_status = '$status', updated_at = NOW() WHERE id = $order_id";
    }
    
    return $conn->query($query);
}

/**
 * Get product categories
 */
function getProductCategories() {
    global $conn;
    
    $query = "SELECT DISTINCT category FROM products WHERE status = 'active' AND category IS NOT NULL ORDER BY category";
    $result = $conn->query($query);
    
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Check if product is in stock
 */
function isProductInStock($id) {
    global $conn;
    
    $id = (int)$id;
    $query = "SELECT stock_quantity FROM products WHERE id = $id";
    $result = $conn->query($query);
    $product = $result ? $result->fetch_assoc() : null;
    
    return $product && $product['stock_quantity'] > 0;
}

/**
 * Generate random string for tokens
 */
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Send email (basic implementation)
 */
function sendEmail($to, $subject, $message) {
    require_once __DIR__ . '/mailer.php';
    return sendCustomEmail($to, 'Customer', $subject, $message);
}

/**
 * Get pagination data
 */
function getPaginationData($total_items, $items_per_page, $current_page) {
    $total_pages = ceil($total_items / $items_per_page);
    
    return [
        'total_items' => $total_items,
        'items_per_page' => $items_per_page,
        'current_page' => max(1, min($current_page, $total_pages)),
        'total_pages' => $total_pages,
        'has_prev' => $current_page > 1,
        'has_next' => $current_page < $total_pages,
        'offset' => ($current_page - 1) * $items_per_page
    ];
}

/**
 * Create user notification
 */
function createNotification($user_id, $type, $title, $message, $link = null) {
    global $conn;
    
    $user_id = (int)$user_id;
    $type = sanitize($type);
    $title = sanitize($title);
    $message = sanitize($message);
    $link = $link ? "'" . sanitize($link) . "'" : 'NULL';
    
    $query = "INSERT INTO user_notifications (user_id, type, title, message, link) 
              VALUES ($user_id, '$type', '$title', '$message', $link)";
    
    return $conn->query($query);
}

/**
 * Create order status notification
 */
function notifyOrderStatus($order_id, $new_status) {
    global $conn;
    
    $order_id = (int)$order_id;
    $order_sql = "SELECT user_id, order_number FROM orders WHERE id = $order_id";
    $order_result = $conn->query($order_sql);
    
    if (!$order_result || $order_result->num_rows === 0) {
        return false;
    }
    
    $order = $order_result->fetch_assoc();
    $order_num = '#' . str_pad($order_id, 6, '0', STR_PAD_LEFT);
    
    $notifications = [
        'processing' => [
            'type' => 'order',
            'title' => 'Order Confirmed!',
            'message' => "Your order $order_num has been confirmed and is being processed. We'll notify you when it ships."
        ],
        'shipped' => [
            'type' => 'shipping',
            'title' => 'Order Shipped!',
            'message' => "Great news! Your order $order_num has been shipped and is on its way to you."
        ],
        'delivered' => [
            'type' => 'delivery',
            'title' => 'Order Delivered!',
            'message' => "Your order $order_num has been delivered. Thank you for shopping with Syre Bijouteries!"
        ],
        'cancelled' => [
            'type' => 'order',
            'title' => 'Order Cancelled',
            'message' => "Your order $order_num has been cancelled. If you have any questions, please contact us."
        ]
    ];
    
    if (isset($notifications[$new_status])) {
        $notif = $notifications[$new_status];
        return createNotification(
            $order['user_id'], 
            $notif['type'], 
            $notif['title'], 
            $notif['message'], 
            "user/order-detail.php?id=$order_id"
        );
    }
    
    return false;
}

?>

