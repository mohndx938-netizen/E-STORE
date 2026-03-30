<?php
/**
 * Admin - Manage Contacts
 * View contact form submissions
 */

require_once '../php/functions.php';
global $conn;

// Get all contact messages
$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$result = $conn->query($sql);
$messages = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin - <?php echo SITE_NAME; ?></title>
    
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
                <a href="manage-orders.php">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="manage-contacts.php" class="active">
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
            <h1 class="h3 mb-4">Contact Messages</h1>

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($messages)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No messages found
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($messages as $message): ?>
                                    <tr>
                                        <td><?php echo $message['id']; ?></td>
                                        <td><?php echo htmlspecialchars($message['name']); ?></td>
                                        <td>
                                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>">
                                                <?php echo htmlspecialchars($message['email']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars(substr($message['message'], 0, 60) . '...'); ?></small>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
