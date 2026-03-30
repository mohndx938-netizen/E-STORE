<?php
/**
 * Product Details Page
 * Display detailed information about a single product
 */

require_once 'php/functions.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProductById($product_id);

if (!$product) {
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - <?php echo SITE_NAME; ?></title>
    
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
                        <a class="nav-link active" href="products.php">Products</a>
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

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </div>
    </nav>

    <!-- Product Details -->
    <div class="container py-5">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <img src="<?php echo !empty($product['image']) ? 'images/products/' . htmlspecialchars($product['image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22500%22 height=%22500%22%3E%3Crect fill=%22%23e9ecef%22 width=%22500%22 height=%22500%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-family=%22Arial%22 font-size=%2232%22%3ENo Image%3C/text%3E%3C/svg%3E'; ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>

            <!-- Product Information -->
            <div class="col-md-6">
                <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <!-- Rating -->
                <div class="d-flex align-items-center mb-3">
                    <div class="rating">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                    <span class="ms-2 text-muted">(45 reviews)</span>
                </div>

                <!-- Price -->
                <p class="h3 text-primary mb-3"><?php echo formatPrice($product['price']); ?></p>

                <!-- Description -->
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <!-- Additional Info -->
                <div class="mb-4">
                    <h5>Product Details</h5>
                    <ul class="list-unstyled">
                        <li><strong>SKU:</strong> PRD-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></li>
                        <li><strong>In Stock:</strong> <span class="badge bg-success">Available</span></li>
                        <li><strong>Shipping:</strong> Free on orders over $50</li>
                        <li><strong>Returns:</strong> 30-day money-back guarantee</li>
                    </ul>
                </div>

                <!-- Quantity Selector -->
                <div class="mb-4">
                    <label class="form-label">Quantity:</label>
                    <div class="input-group" style="width: 150px;">
                        <button class="btn btn-outline-secondary" type="button" id="qty-minus">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1">
                        <button class="btn btn-outline-secondary" type="button" id="qty-plus">+</button>
                    </div>
                </div>

                <!-- Add to Cart Button -->
                <button class="btn btn-primary btn-lg w-100 mb-2" id="add-to-cart-main" 
                        data-product-id="<?php echo $product['id']; ?>"
                        data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                        data-product-price="<?php echo $product['price']; ?>">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>

                <!-- Continue Shopping Button -->
                <a href="products.php" class="btn btn-outline-primary btn-lg w-100">
                    Continue Shopping
                </a>

                <!-- Warranty -->
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Warranty:</strong> 1-year manufacturer warranty included with this product.
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">You May Also Like</h3>
            </div>
            <?php 
            $related = getAllProducts();
            $related = array_filter($related, function($p) use ($product) { 
                return $p['id'] !== $product['id']; 
            });
            $related = array_slice($related, 0, 4);
            
            foreach ($related as $item): 
            ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card product-card h-100 shadow-sm">
                        <img src="<?php echo !empty($item['image']) ? 'images/products/' . htmlspecialchars($item['image']) : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22300%22%3E%3Crect fill=%22%23e9ecef%22 width=%22300%22 height=%22300%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-family=%22Arial%22 font-size=%2224%22%3ENo Image%3C/text%3E%3C/svg%3E'; ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo htmlspecialchars(substr($item['description'], 0, 60) . '...'); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h5 mb-0 text-primary"><?php echo formatPrice($item['price']); ?></span>
                                <button class="btn btn-primary btn-sm add-to-cart-btn" 
                                        data-product-id="<?php echo $item['id']; ?>"
                                        data-product-name="<?php echo htmlspecialchars($item['name']); ?>"
                                        data-product-price="<?php echo $item['price']; ?>">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                            <a href="product-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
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
        // Quantity selector
        document.getElementById('qty-plus').addEventListener('click', function() {
            const qty = document.getElementById('quantity');
            qty.value = parseInt(qty.value) + 1;
        });

        document.getElementById('qty-minus').addEventListener('click', function() {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) > 1) {
                qty.value = parseInt(qty.value) - 1;
            }
        });

        // Add to cart with custom quantity
        document.getElementById('add-to-cart-main').addEventListener('click', function(e) {
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            const btn = e.target.closest('button');
            const productId = btn.dataset.productId;
            const productName = btn.dataset.productName;
            
            // Store quantity in data attribute temporarily
            btn.dataset.quantity = quantity;
            
            // Trigger add to cart
            btn.click();
        });
    </script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
