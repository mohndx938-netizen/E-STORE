<?php
/**
 * Shopping Cart Page
 * Display cart items and allow quantity modification
 */

require_once 'php/functions.php';

$cart_items = getCartItems();
$cart_total = getCartTotal();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - <?php echo SITE_NAME; ?></title>
    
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
                        <a class="nav-link active" href="cart.php">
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
            <h1 class="h3 mb-0">Shopping Cart</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                <?php if (empty($cart_items)): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle"></i> Your cart is empty.
                        <a href="products.php" class="alert-link">Continue shopping</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="cart-items-table">
                                <?php foreach ($cart_items as $item): ?>
                                    <tr class="cart-item" data-product-id="<?php echo $item['id']; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo !empty($item['image']) ? 'images/products/' . htmlspecialchars($item['image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22%3E%3Crect fill=%22%23e9ecef%22 width=%2280%22 height=%2280%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-family=%22Arial%22 font-size=%2212%22%3E--%3C/text%3E%3C/svg%3E'; ?>" 
                                                     class="me-3" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 80px; height: 80px; object-fit: cover;">
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    <small class="text-muted">SKU: PRD-<?php echo str_pad($item['id'], 5, '0', STR_PAD_LEFT); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="product-price"><?php echo formatPrice($item['price']); ?></span>
                                        </td>
                                        <td>
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary btn-sm qty-minus" type="button">-</button>
                                                <input type="number" class="form-control form-control-sm text-center qty-input" 
                                                       value="<?php echo $item['quantity']; ?>" min="1">
                                                <button class="btn btn-outline-secondary btn-sm qty-plus" type="button">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="item-subtotal"><?php echo formatPrice($item['subtotal']); ?></strong>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-danger remove-item" type="button">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Continue Shopping -->
                    <div class="mb-4">
                        <a href="products.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cart Summary -->
            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal"><?php echo formatPrice($cart_total); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="shipping">Free</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax (estimate):</span>
                            <span id="tax">$0.00</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <h6 class="mb-0">Total:</h6>
                            <h6 class="mb-0" id="total"><?php echo formatPrice($cart_total); ?></h6>
                        </div>

                        <?php if (!empty($cart_items)): ?>
                            <a href="checkout.php" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>
                        <?php endif; ?>
                        
                        <a href="products.php" class="btn btn-outline-primary w-100">
                            Continue Shopping
                        </a>

                        <!-- Promo Code -->
                        <div class="mt-4">
                            <label class="form-label form-label-sm">Promo Code:</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="promo-code" placeholder="Enter code">
                                <button class="btn btn-outline-secondary" type="button" id="apply-promo">Apply</button>
                            </div>
                            <small class="text-muted d-block mt-2">Promo code feature coming soon!</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        // Cart management functions
        document.addEventListener('DOMContentLoaded', function() {
            // Quantity increment/decrement
            document.querySelectorAll('.qty-plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.qty-input');
                    input.value = parseInt(input.value) + 1;
                    updateCart(this);
                });
            });

            document.querySelectorAll('.qty-minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.qty-input');
                    if (parseInt(input.value) > 1) {
                        input.value = parseInt(input.value) - 1;
                    }
                    updateCart(this);
                });
            });

            // Quantity input change
            document.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('change', function() {
                    updateCart(this);
                });
            });

            // Remove item
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('tr');
                    const productId = row.dataset.productId;
                    
                    if (confirm('Remove this item from cart?')) {
                        fetch('cart.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: 'action=remove&product_id=' + productId
                        })
                        .then(response => response.json())
                        .then(data => {
                            row.remove();
                            updateCartDisplay();
                            
                            // Show empty cart message if no items
                            if (document.querySelectorAll('.cart-item').length === 0) {
                                location.reload();
                            }
                        });
                    }
                });
            });
        });

        function updateCart(element) {
            const row = element.closest('tr');
            const productId = row.dataset.productId;
            const quantity = parseInt(row.querySelector('.qty-input').value);
            
            // Update subtotal
            const price = parseFloat(row.querySelector('.product-price').textContent.replace('$', ''));
            const subtotal = price * quantity;
            row.querySelector('.item-subtotal').textContent = '$' + subtotal.toFixed(2);

            // Send update to server
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'action=update_quantity&product_id=' + productId + '&quantity=' + quantity
            })
            .then(response => response.json())
            .then(data => {
                updateCartDisplay();
            });
        }

        function updateCartDisplay() {
            // Recalculate totals
            let total = 0;
            document.querySelectorAll('.item-subtotal').forEach(cell => {
                total += parseFloat(cell.textContent.replace('$', ''));
            });

            document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
            document.getElementById('total').textContent = '$' + total.toFixed(2);
            
            // Update cart count in navbar
            updateCartCount();
        }

        function updateCartCount() {
            let count = 0;
            document.querySelectorAll('.qty-input').forEach(input => {
                count += parseInt(input.value);
            });
            document.getElementById('cart-count').textContent = count;
        }

        // Initialize cart count on load
        updateCartCount();
    </script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
