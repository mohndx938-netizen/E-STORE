<?php
/**
 * About Page
 * Information about the store
 */

require_once 'php/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
    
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
                        <a class="nav-link active" href="about.php">About</a>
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
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1 class="display-4 mb-3">About <?php echo SITE_NAME; ?></h1>
            <p class="lead">Learn more about our mission and values</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <!-- Our Story -->
        <section class="mb-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <h2 class="mb-3">Our Story</h2>
                    <p class="text-muted">
                        Founded in 2020, <?php echo SITE_NAME; ?> started with a simple mission: to provide high-quality, 
                        affordable tech products directly to customers worldwide. We believe that everyone deserves access 
                        to the latest technology without breaking the bank.
                    </p>
                    <p class="text-muted">
                        What began as a small startup has grown into a trusted platform serving thousands of customers across 
                        the globe. We're committed to excellence in every aspect of our business, from product selection to 
                        customer service.
                    </p>
                </div>
                <div class="col-md-6">
                    <img src="https://via.placeholder.com/400x300?text=Our+Story" class="img-fluid rounded" alt="Our Story">
                </div>
            </div>
        </section>

        <!-- Our Mission -->
        <section class="mb-5 py-5 bg-light rounded">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-6 col-lg-4 mb-4">
                        <i class="fas fa-target fa-3x text-primary mb-3"></i>
                        <h5>Our Mission</h5>
                        <p class="text-muted">
                            To make premium technology accessible and affordable for everyone, while maintaining the highest standards of quality and customer service.
                        </p>
                    </div>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <i class="fas fa-eye fa-3x text-primary mb-3"></i>
                        <h5>Our Vision</h5>
                        <p class="text-muted">
                            To become the leading online destination for quality tech products, known for innovation, reliability, and exceptional customer experience.
                        </p>
                    </div>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                        <h5>Our Values</h5>
                        <p class="text-muted">
                            Integrity, quality, innovation, and customer-centricity are at the heart of everything we do.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us -->
        <section class="mb-5">
            <h2 class="text-center mb-5">Why Choose Us?</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-2x text-warning mb-3"></i>
                            <h5 class="card-title">Premium Quality</h5>
                            <p class="card-text text-muted">
                                We carefully curate our product selection to ensure only the best items are offered to our customers.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-truck fa-2x text-primary mb-3"></i>
                            <h5 class="card-title">Fast Shipping</h5>
                            <p class="card-text text-muted">
                                We partner with reliable carriers to ensure your orders arrive quickly and in perfect condition.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-headset fa-2x text-success mb-3"></i>
                            <h5 class="card-title">24/7 Support</h5>
                            <p class="card-text text-muted">
                                Our dedicated customer service team is always ready to help with any questions or concerns.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team -->
        <section>
            <h2 class="text-center mb-5">Meet Our Team</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <img src="https://via.placeholder.com/300x300?text=Team+Member+1" class="card-img-top" alt="Team Member">
                        <div class="card-body">
                            <h5 class="card-title">John Doe</h5>
                            <p class="card-text text-muted">CEO & Founder</p>
                            <p class="card-text small text-muted">
                                With over 10 years of experience in e-commerce, John leads our vision with passion and innovation.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <img src="https://via.placeholder.com/300x300?text=Team+Member+2" class="card-img-top" alt="Team Member">
                        <div class="card-body">
                            <h5 class="card-title">Jane Smith</h5>
                            <p class="card-text text-muted">Operations Manager</p>
                            <p class="card-text small text-muted">
                                Jane ensures smooth operations and outstanding logistics for all our shipments.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <img src="https://via.placeholder.com/300x300?text=Team+Member+3" class="card-img-top" alt="Team Member">
                        <div class="card-body">
                            <h5 class="card-title">Mike Johnson</h5>
                            <p class="card-text text-muted">Customer Support Lead</p>
                            <p class="card-text small text-muted">
                                Mike leads our customer service team to ensure every customer has an excellent experience.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
    <!-- Custom JS -->
    <script src="js/script.js"></script>
</body>
</html>
