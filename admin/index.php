<?php
/**
 * Admin Dashboard - Home
 * Main admin panel with overview and statistics
 */

require_once '../php/functions.php';

// Get statistics
$all_orders = getAllOrders();
$all_products = getAllProducts();
$total_revenue = 0;
$pending_orders = 0;

foreach ($all_orders as $order) {
    $total_revenue += $order['total_price'];
    if ($order['status'] === 'Pending') {
        $pending_orders++;
    }
}

$total_customers = count($all_orders);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../css/style.css" rel="stylesheet">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 250px;
            background-color: #343a40;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .admin-sidebar a {
            display: block;
            color: #fff;
            padding: 1rem 1.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background-color: #23272b;
            border-left-color: #007bff;
        }

        .admin-main {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 2rem;
        }

        .stat-card {
            border-left: 4px solid #007bff;
            border-radius: 0.4rem;
        }

        .stat-card.success {
            border-left-color: #28a745;
        }

        .stat-card.warning {
            border-left-color: #ffc107;
        }

        .stat-card.danger {
            border-left-color: #dc3545;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }

        .stat-card.success .stat-number {
            color: #28a745;
        }

        .stat-card.warning .stat-number {
            color: #ffc107;
        }

        .stat-card.danger .stat-number {
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }

            .admin-main {
                margin-left: 200px;
                width: calc(100% - 200px);
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="px-3 mb-4">
                <h5 class="text-white mb-0">
                    <i class="fas fa-chart-line"></i> Admin Panel
                </h5>
                <small class="text-muted">Control Center</small>
            </div>

            <nav>
                <a href="index.php" class="active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="manage-products.php">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="manage-orders.php">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="manage-contacts.php">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <hr class="my-3" style="background-color: #555;">
                <a href="settings.php">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Back to Store
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Dashboard</h1>
                <div class="text-muted">
                    Welcome, <strong>Admin</strong> | <?php echo date('l, F j, Y'); ?>
                </div>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1">Total Revenue</p>
                                    <div class="stat-number"><?php echo formatPrice($total_revenue); ?></div>
                                </div>
                                <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1">Total Orders</p>
                                    <div class="stat-number"><?php echo count($all_orders); ?></div>
                                </div>
                                <i class="fas fa-shopping-bag fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1">Pending Orders</p>
                                    <div class="stat-number"><?php echo $pending_orders; ?></div>
                                </div>
                                <i class="fas fa-clock fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card danger">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1">Total Products</p>
                                    <div class="stat-number"><?php echo count($all_products); ?></div>
                                </div>
                                <i class="fas fa-box fa-2x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $recent = array_slice($all_orders, 0, 5);
                                    foreach ($recent as $order): 
                                    ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td><?php echo formatPrice($order['total_price']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['status'] === 'Pending' ? 'warning' : 'success'; ?>">
                                                    <?php echo $order['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-end">
                            <a href="manage-orders.php" class="btn btn-primary btn-sm">
                                View All Orders <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-lg-4">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="manage-products.php?action=add" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-plus"></i> Add New Product
                            </a>
                            <a href="manage-orders.php" class="btn btn-info w-100 mb-2">
                                <i class="fas fa-list"></i> View All Orders
                            </a>
                            <a href="manage-contacts.php" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-envelope"></i> View Messages
                            </a>
                            <a href="../index.php" class="btn btn-secondary w-100">
                                <i class="fas fa-store"></i> View Store
                            </a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">System Info</h5>
                        </div>
                        <div class="card-body small">
                            <p class="mb-2">
                                <strong>Version:</strong> 1.0.0
                            </p>
                            <p class="mb-2">
                                <strong>Database:</strong> <?php echo DB_NAME; ?>
                            </p>
                            <p class="mb-2">
                                <strong>PHP Version:</strong> <?php echo PHP_VERSION; ?>
                            </p>
                            <p class="mb-0">
                                <strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
