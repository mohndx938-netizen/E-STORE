<?php
/**
 * Admin - Manage Products
 * Add, edit, and delete products
 */

require_once '../php/functions.php';

$action = isset($_GET['action']) ? sanitizeInput($_GET['action']) : 'list';
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;
$error_message = '';
$success_message = '';

// Get product if editing
if ($action === 'edit' && $product_id > 0) {
    $product = getProductById($product_id);
    if (!$product) {
        header("Location: manage-products.php");
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
    $description = isset($_POST['description']) ? sanitizeInput($_POST['description']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $image = '';
    
    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['size'] > 0) {
        $upload_result = handleImageUpload($_FILES['image_file']);
        if ($upload_result['success']) {
            $image = $upload_result['filename'];
            if (empty($success_message)) {
                $success_message = $upload_result['message'];
            }
        } else {
            $error_message = $upload_result['message'];
        }
    } else if (isset($_POST['image']) && !empty($_POST['image'])) {
        // Keep existing image if no new file uploaded
        $image = sanitizeInput($_POST['image']);
    }

    // Validation
    if (empty($name)) {
        $error_message = 'Product name is required.';
    } elseif (empty($description)) {
        $error_message = 'Product description is required.';
    } elseif ($price <= 0) {
        $error_message = 'Product price must be greater than 0.';
    } else {
        if ($action === 'add') {
            if (addProduct($name, $description, $price, $image)) {
                $success_message = 'Product added successfully!';
            } else {
                $error_message = 'Error adding product. Please try again.';
            }
        } elseif ($action === 'edit' && $product_id > 0) {
            if (updateProduct($product_id, $name, $description, $price, $image)) {
                $success_message = 'Product updated successfully!';
                $product = getProductById($product_id);
            } else {
                $error_message = 'Error updating product. Please try again.';
            }
        }
    }
}

// Handle delete
if ($action === 'delete' && $product_id > 0) {
    if (deleteProduct($product_id)) {
        header("Location: manage-products.php?msg=deleted");
        exit;
    }
}

// Get all products
$all_products = getAllProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin - <?php echo SITE_NAME; ?></title>
    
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
                <a href="manage-products.php" class="active">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="manage-orders.php">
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
            <?php if ($action === 'list'): ?>
                <!-- Products List -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">Products</h1>
                    <a href="manage-products.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>

                <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> Product deleted successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_products as $prod): ?>
                                    <tr>
                                        <td><?php echo $prod['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($prod['name']); ?></strong></td>
                                        <td><?php echo formatPrice($prod['price']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($prod['description'], 0, 50) . '...'); ?></td>
                                        <td>
                                            <a href="manage-products.php?action=edit&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="manage-products.php?action=delete&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php else: ?>
                <!-- Add/Edit Form -->
                <h1 class="h3 mb-4">
                    <?php echo $action === 'add' ? 'Add New Product' : 'Edit Product'; ?>
                </h1>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <?php if (!empty($error_message)): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($success_message)): ?>
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Price *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" class="form-control" name="price" step="0.01"
                                                           value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">📸 Product Image</label>
                                                <input type="file" class="form-control" name="image_file" accept="image/*" 
                                                       id="imageInput">
                                                <small class="text-muted d-block mt-2">
                                                    ✅ JPG, PNG, GIF, WebP (max 5MB)
                                                </small>
                                                <?php if (!empty($product['image'])): ?>
                                                    <small class="text-success d-block mt-2">
                                                        ✓ Current: <?php echo htmlspecialchars($product['image']); ?>
                                                    </small>
                                                    <input type="hidden" name="image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                                <?php endif; ?>
                                            </div>
                                            <div id="imagePreview"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Product' : 'Update Product'; ?>
                                        </button>
                                        <a href="manage-products.php" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-image"></i> صور المنتج</h5>
                            </div>
                            <div class="card-body small">
                                <h6>خطوات إضافة صورة:</h6>
                                <ol style="font-size: 0.85rem;">
                                    <li>ضع الصورة في:<br><code>images/products/</code></li>
                                    <li>اكتب اسم الملف هنا:<br><code>filename.jpg</code></li>
                                    <li>اضغط Save</li>
                                </ol>
                                <hr>
                                <p class="mb-2"><strong>✅ الصيغ المدعومة:</strong> JPG, PNG, GIF, WebP</p>
                                <p class="mb-2"><strong>📏 الحجم:</strong> 300×300 أو 500×500 px</p>
                                <p><strong>📁 مثال:</strong> <code style="background: #f8f9fa; padding: 2px 4px;">headphones.jpg</code></p>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">معلومات أخرى</h5>
                            </div>
                            <div class="card-body small">
                                <p><strong>السعر:</strong> أدخل رقم عشري (مثال: 19.99)</p>
                                <p><strong>الوصف:</strong> اشرح مميزات المنتج بوضوح</p>
                                <p><strong>الاسم:</strong> اسم المنتج الكامل والواضح</p>
                                <hr>
                                <p class="text-success"><strong>💡 نصيحة:</strong> اقرأ <code>IMAGES_GUIDE.md</code> للمزيد</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview on file selection
        document.getElementById('imageInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.innerHTML = `
                        <div class="mt-2">
                            <small class="text-success d-block mb-2">✓ Preview:</small>
                            <img src="${event.target.result}" style="max-width: 100%; max-height: 200px; border-radius: 4px; border: 1px solid #ddd;">
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else if (file) {
                preview.innerHTML = '<div class="alert alert-warning mt-2">❌ Please select a valid image file.</div>';
            }
        });
    </script>
</body>
</html>
