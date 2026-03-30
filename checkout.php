<?php
/**
 * Checkout Page
 * Process customer details and create order
 */

require_once 'php/functions.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$cart_items = getCartItems();
$cart_total = getCartTotal();
$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = isset($_POST['customer_name']) ? sanitizeInput($_POST['customer_name']) : '';
    $customer_email = isset($_POST['customer_email']) ? sanitizeInput($_POST['customer_email']) : '';
    $phone = isset($_POST['phone']) ? sanitizeInput($_POST['phone']) : '';
    $address = isset($_POST['address']) ? sanitizeInput($_POST['address']) : '';
    
    // Validation
    if (empty($customer_name)) {
        $error_message = 'Please enter your name.';
    } elseif (empty($customer_email) || !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (empty($phone)) {
        $error_message = 'Please enter your phone number.';
    } elseif (empty($address)) {
        $error_message = 'Please enter your address.';
    } else {
        // Save order
        $order_id = saveOrder($customer_name, $customer_email, $phone, $address, $cart_total);
        
        if ($order_id) {
            // Save order items
            if (saveOrderItems($order_id, $cart_items)) {
                // Clear cart
                clearCart();
                $success_message = "Thank you! Your order #$order_id has been placed successfully.";
            } else {
                $error_message = 'Error saving order items. Please try again.';
            }
        } else {
            $error_message = 'Error placing order. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-shopping-bag"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="badge bg-danger" id="cart-count">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/index.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="bg-light py-4">
        <div class="container">
            <h1 class="h3 mb-0">Checkout</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <div class="text-center">
                <p class="lead">Your order has been confirmed. You will receive an email confirmation shortly.</p>
                <div class="mt-4">
                    <a href="index.php" class="btn btn-primary btn-lg">Continue Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Checkout Form -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Billing Information</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="" novalidate>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" name="phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Street Address *</label>
                                    <input type="text" class="form-control" name="address" placeholder="Street address" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">State</label>
                                        <input type="text" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">ZIP Code</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="mb-3">Shipping Method</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="shipping" id="shipping-standard" value="standard" checked>
                                    <label class="form-check-label" for="shipping-standard">
                                        Standard Shipping (5-7 business days) - Free
                                    </label>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="radio" name="shipping" id="shipping-express" value="express">
                                    <label class="form-check-label" for="shipping-express">
                                        Express Shipping (2-3 business days) - $10.00
                                    </label>
                                </div>

                                <hr class="my-4">

                                <h6 class="mb-3">Payment Method</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment" id="payment-card" value="card" checked>
                                    <label class="form-check-label" for="payment-card">
                                        Credit/Debit Card
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment" id="payment-paypal" value="paypal">
                                    <label class="form-check-label" for="payment-paypal">
                                        PayPal
                                    </label>
                                </div>

                                <div class="mt-4 p-3 bg-info bg-opacity-10 rounded">
                                    <p class="mb-0">
                                        <i class="fas fa-info-circle text-info"></i> 
                                        <strong>Demo Mode:</strong> This is a demo store. No actual payment will be processed.
                                    </p>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-check"></i> Place Order
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-md-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6>Items in Order</h6>
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <br>
                                            <span class="text-muted">Qty: <?php echo $item['quantity']; ?></span>
                                        </small>
                                        <small class="text-end"><?php echo formatPrice($item['subtotal']); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <hr>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span>Subtotal:</span>
                                    <strong><?php echo formatPrice($cart_total); ?></strong>
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span>Shipping:</span>
                                    <strong id="shipping-cost">Free</strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span>Tax (estimate):</span>
                                    <strong>$0.00</strong>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0">Total:</h6>
                                    <h6 class="mb-0" id="total-amount"><?php echo formatPrice($cart_total); ?></h6>
                                </div>
                            </div>

                            <a href="cart.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>

                            <div class="mt-3 p-3 bg-light rounded text-center">
                                <i class="fas fa-lock text-success"></i>
                                <p class="mb-0 small text-muted mt-2">Your transaction is secure and encrypted.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            <div class="mt-3">
                <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update shipping cost
        document.querySelectorAll('input[name="shipping"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const cost = this.value === 'express' ? 10 : 0;
                document.getElementById('shipping-cost').textContent = cost === 0 ? 'Free' : '$' + cost.toFixed(2);
            });
        });
    </script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
