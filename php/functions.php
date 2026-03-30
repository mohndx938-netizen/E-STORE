<?php
/**
 * Functions File
 * Contains reusable functions for the application
 */

require_once 'config.php';

/**
 * Get all products from database
 */
function getAllProducts() {
    global $conn;
    $sql = "SELECT * FROM products ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    return $products;
}

/**
 * Get single product by ID
 */
function getProductById($id) {
    global $conn;
    $id = intval($id);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

/**
 * Search products by name
 */
function searchProducts($keyword) {
    global $conn;
    $keyword = $conn->real_escape_string($keyword);
    $sql = "SELECT * FROM products WHERE name LIKE '%$keyword%' OR description LIKE '%$keyword%'";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    return $products;
}

/**
 * Add product to cart
 */
function addToCart($product_id, $quantity = 1) {
    $product_id = intval($product_id);
    $quantity = intval($quantity);
    
    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        $_SESSION['cart'][$product_id] += $quantity;
    }
    
    return true;
}

/**
 * Remove product from cart
 */
function removeFromCart($product_id) {
    $product_id = intval($product_id);
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        return true;
    }
    return false;
}

/**
 * Update cart quantity
 */
function updateCartQuantity($product_id, $quantity) {
    $product_id = intval($product_id);
    $quantity = intval($quantity);
    
    if ($quantity <= 0) {
        return removeFromCart($product_id);
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = $quantity;
        return true;
    }
    return false;
}

/**
 * Get cart items with product details
 */
function getCartItems() {
    $items = array();
    
    if (empty($_SESSION['cart'])) {
        return $items;
    }
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProductById($product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;
            $items[] = $product;
        }
    }
    
    return $items;
}

/**
 * Calculate cart total
 */
function getCartTotal() {
    $total = 0;
    $items = getCartItems();
    
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    
    return $total;
}

/**
 * Clear cart
 */
function clearCart() {
    $_SESSION['cart'] = array();
    return true;
}

/**
 * Get cart item count
 */
function getCartItemCount() {
    $count = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $quantity) {
            $count += intval($quantity);
        }
    }
    return $count;
}

/**
 * Save order to database
 */
function saveOrder($customer_name, $customer_email, $phone, $address, $total_price) {
    global $conn;
    
    $customer_name = $conn->real_escape_string($customer_name);
    $customer_email = $conn->real_escape_string($customer_email);
    $phone = $conn->real_escape_string($phone);
    $address = $conn->real_escape_string($address);
    $total_price = floatval($total_price);
    
    $sql = "INSERT INTO orders (customer_name, customer_email, phone, address, total_price, status) 
            VALUES ('$customer_name', '$customer_email', '$phone', '$address', $total_price, 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    }
    return false;
}

/**
 * Save order items
 */
function saveOrderItems($order_id, $items) {
    global $conn;
    
    $order_id = intval($order_id);
    
    foreach ($items as $item) {
        $product_id = intval($item['id']);
        $quantity = intval($item['quantity']);
        $price = floatval($item['price']);
        
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES ($order_id, $product_id, $quantity, $price)";
        
        if ($conn->query($sql) !== TRUE) {
            return false;
        }
    }
    
    return true;
}

/**
 * Save contact message
 */
function saveContactMessage($name, $email, $message) {
    global $conn;
    
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $message = $conn->real_escape_string($message);
    
    $sql = "INSERT INTO contacts (name, email, message) 
            VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        return true;
    }
    return false;
}

/**
 * Handle image upload for products
 */
function handleImageUpload($uploaded_file) {
    // Validate upload
    if (!isset($uploaded_file) || $uploaded_file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload failed.'];
    }
    
    // Check file size (max 5MB)
    $max_size = 5 * 1024 * 1024;
    if ($uploaded_file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File is too large. Maximum size is 5MB.'];
    }
    
    // Get file info
    $file_name = $uploaded_file['name'];
    $file_tmp = $uploaded_file['tmp_name'];
    $file_type = mime_content_type($file_tmp);
    
    // Allowed MIME types
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/x-icon'];
    if (!in_array($file_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
    }
    
    // Sanitize filename
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $safe_name = preg_replace('/[^a-zA-Z0-9._-]/', '', pathinfo($file_name, PATHINFO_FILENAME));
    $safe_name = str_replace(' ', '_', $safe_name);
    if (empty($safe_name)) {
        $safe_name = 'product_' . time();
    }
    $new_filename = $safe_name . '.' . strtolower($file_ext);
    
    // Create upload directory if it doesn't exist
    $upload_dir = __DIR__ . '/../images/products/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $upload_path = $upload_dir . $new_filename;
    
    // Handle duplicate filenames
    $counter = 1;
    $original_filename = $new_filename;
    while (file_exists($upload_path)) {
        $new_filename = $safe_name . '_' . $counter . '.' . strtolower($file_ext);
        $upload_path = $upload_dir . $new_filename;
        $counter++;
    }
    
    // Move file to upload directory
    if (move_uploaded_file($file_tmp, $upload_path)) {
        // Optimize image (optional - resize if too large)
        // For now, just return the filename
        return ['success' => true, 'filename' => $new_filename, 'message' => 'Image uploaded successfully!'];
    }
    
    return ['success' => false, 'message' => 'Failed to save the image file.'];
}

/**
 * Add new product (admin)
 */
function addProduct($name, $description, $price, $image) {
    global $conn;
    
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    $image = $conn->real_escape_string($image);
    
    $sql = "INSERT INTO products (name, description, price, image) 
            VALUES ('$name', '$description', $price, '$image')";
    
    if ($conn->query($sql) === TRUE) {
        return $conn->insert_id;
    }
    return false;
}

/**
 * Update product (admin)
 */
function updateProduct($id, $name, $description, $price, $image) {
    global $conn;
    
    $id = intval($id);
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    $image = $conn->real_escape_string($image);
    
    if (empty($image)) {
        $sql = "UPDATE products SET name='$name', description='$description', price=$price WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', description='$description', price=$price, image='$image' WHERE id=$id";
    }
    
    return $conn->query($sql) === TRUE;
}

/**
 * Delete product (admin)
 */
function deleteProduct($id) {
    global $conn;
    
    $id = intval($id);
    $sql = "DELETE FROM products WHERE id=$id";
    
    return $conn->query($sql) === TRUE;
}

/**
 * Get all orders (admin)
 */
function getAllOrders() {
    global $conn;
    $sql = "SELECT * FROM orders ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $orders = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    return $orders;
}

/**
 * Get order details with items
 */
function getOrderDetails($order_id) {
    global $conn;
    
    $order_id = intval($order_id);
    $sql = "SELECT o.*, oi.product_id, oi.quantity, oi.price, p.name 
            FROM orders o 
            LEFT JOIN order_items oi ON o.id = oi.order_id 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE o.id = $order_id";
    
    $result = $conn->query($sql);
    return $result;
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(stripslashes(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Format price
 */
function formatPrice($price) {
    return '$' . number_format($price, 2);
}
?>
