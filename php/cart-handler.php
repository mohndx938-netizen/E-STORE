<?php

require_once 'functions.php';

header('Content-Type: application/json');

if (!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'No action specified.']);
    exit;
}

$action = sanitizeInput($_POST['action']);
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
    exit;
}

// Verify product exists
$product = getProductById($product_id);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

switch ($action) {
    case 'add':
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        if ($quantity < 1) $quantity = 1;
        addToCart($product_id, $quantity);
        $cart_count = getCartItemCount();
        echo json_encode([
            'success' => true, 
            'message' => $product['name'] . ' added to cart!',
            'cart_count' => $cart_count,
            'cart_total' => getCartTotal()
        ]);
        break;
        
    case 'remove':
        removeFromCart($product_id);
        $cart_count = getCartItemCount();
        echo json_encode([
            'success' => true, 
            'message' => 'Item removed from cart',
            'cart_count' => $cart_count,
            'cart_total' => getCartTotal()
        ]);
        break;
        
    case 'update':
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        if ($quantity < 1) {
            removeFromCart($product_id);
        } else {
            updateCartQuantity($product_id, $quantity);
        }
        $cart_count = getCartItemCount();
        echo json_encode([
            'success' => true, 
            'message' => 'Cart updated',
            'cart_count' => $cart_count,
            'cart_total' => getCartTotal()
        ]);
        break;
        
    case 'get_count':
        $cart_count = getCartItemCount();
        echo json_encode([
            'success' => true, 
            'count' => $cart_count
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
?>
