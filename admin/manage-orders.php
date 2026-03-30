<?php
/**
 * Admin - Manage Orders
 * View and manage customer orders
 */

require_once '../php/functions.php';

$all_orders = getAllOrders();
$view_order = isset($_GET['view']) ? intval($_GET['view']) : 0;
$order_items = null;

if ($view_order > 0) {
    $order_items = getOrderDetails($view_order);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin - <?php echo SITE_NAME; ?></title>
    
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
                <a href="index.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="manage-products.php">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="manage-orders.php" class="active">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="manage-contacts.php">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <hr class="my-3" style="background-color: #555;">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Back to Store
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <?php if ($view_order === 0): ?>
                <!-- Orders List -->
                <h1 class="h3 mb-4">Orders</h1>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($all_orders)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No orders found
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($all_orders as $order): ?>
                                        <tr>
                                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                            <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                            <td><?php echo formatPrice($order['total_price']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['status'] === 'Pending' ? 'warning' : 'success'; ?>">
                                                    <?php echo $order['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <a href="manage-orders.php?view=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>
                <!-- Order Details -->
                <div class="mb-3">
                    <a href="manage-orders.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0">Order #<?php echo $view_order; ?> - Items</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if ($order_items && $order_items->num_rows > 0):
                                            $item_count = 0;
                                            $total = 0;
                                            while ($item = $order_items->fetch_assoc()):
                                                $item_count++;
                                                $subtotal = $item['quantity'] * $item['price'];
                                                $total += $subtotal;
                                        ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td><?php echo formatPrice($item['price']); ?></td>
                                                <td><?php echo formatPrice($subtotal); ?></td>
                                            </tr>
                                        <?php 
                                            endwhile;
                                            $order_items->data_seek(0);
                                        endif;
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <div>
                                        <strong>Order Total: <?php echo formatPrice($total ?? 0); ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <?php 
                        // Get order details
                        $sql = "SELECT * FROM orders WHERE id = $view_order";
                        $result = $GLOBALS['conn']->query($sql);
                        if ($result && $result->num_rows > 0):
                            $order = $result->fetch_assoc();
                        ?>
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h5 class="mb-0">Customer Information</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">
                                        <strong>Name:</strong><br>
                                        <?php echo htmlspecialchars($order['customer_name']); ?>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Email:</strong><br>
                                        <?php echo htmlspecialchars($order['customer_email']); ?>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Phone:</strong><br>
                                        <?php echo htmlspecialchars($order['phone']); ?>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Address:</strong><br>
                                        <?php echo htmlspecialchars($order['address']); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Order Status</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2">
                                        <strong>Status:</strong>
                                        <br>
                                        <span class="badge bg-<?php echo $order['status'] === 'Pending' ? 'warning' : 'success'; ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Order Date:</strong>
                                        <br>
                                        <?php echo date('l, F j, Y H:i A', strtotime($order['created_at'])); ?>
                                    </p>
                                    <p class="mb-0">
                                        <strong>Total Amount:</strong>
                                        <br>
                                        <span class="h5 text-primary"><?php echo formatPrice($order['total_price']); ?></span>
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
