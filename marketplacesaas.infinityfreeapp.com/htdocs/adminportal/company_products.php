<?php
// Start session
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Include database connection
require_once '../config/db_config.php';

// Get company ID from URL parameter
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 1;

// Validate company ID (must be 1, 2, or 3)
if ($companyId < 1 || $companyId > 3) {
    $companyId = 1;
}

// Get company info
try {
    $companyInfo = getCompanyInfo($companyId);
    $productTable = getProductTableForCompany($companyId);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Handle product deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['product_id'])) {
    $productId = (int)$_GET['product_id'];
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM $productTable WHERE product_id = ?");
        $stmt->execute([$productId]);
        
        // Redirect to prevent resubmission
        header("Location: company_products.php?company_id=$companyId&deleted=1");
        exit;
    } catch (PDOException $e) {
        $error = "Error deleting product: " . $e->getMessage();
    }
}

// Handle form submission for adding/editing product
$editMode = false;
$formData = [
    'name' => '',
    'description' => '',
    'price' => '',
    'image_url' => '',
    'category' => ''
];

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['product_id'])) {
    $editMode = true;
    $productId = (int)$_GET['product_id'];
    
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM $productTable WHERE product_id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if ($product) {
            $formData = $product;
        }
    } catch (PDOException $e) {
        $error = "Error loading product: " . $e->getMessage();
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $formData = [
        'name' => $_POST['name'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $_POST['price'] ?? '',
        'image_url' => $_POST['image_url'] ?? '',
        'category' => $_POST['category'] ?? ''
    ];
    
    // Validate form data
    $errors = [];
    if (empty($formData['name'])) {
        $errors[] = "Product name is required";
    }
    if (empty($formData['description'])) {
        $errors[] = "Product description is required";
    }
    if (empty($formData['price']) || !is_numeric($formData['price'])) {
        $errors[] = "Valid price is required";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        try {
            $conn = getDBConnection();
            
            if (isset($_POST['product_id']) && $_POST['product_id'] > 0) {
                // Update existing product
                $stmt = $conn->prepare("UPDATE $productTable SET 
                                        name = ?, description = ?, price = ?, 
                                        image_url = ?, category = ? 
                                        WHERE product_id = ?");
                $stmt->execute([
                    $formData['name'],
                    $formData['description'],
                    $formData['price'],
                    $formData['image_url'],
                    $formData['category'],
                    $_POST['product_id']
                ]);
                $successMessage = "Product updated successfully!";
            } else {
                // Add new product
                $stmt = $conn->prepare("INSERT INTO $productTable 
                                        (name, description, price, image_url, category) 
                                        VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $formData['name'],
                    $formData['description'],
                    $formData['price'],
                    $formData['image_url'],
                    $formData['category']
                ]);
                $successMessage = "Product added successfully!";
            }
            
            // Redirect to prevent resubmission
            header("Location: company_products.php?company_id=$companyId&success=1");
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

// Get all products for this company
try {
    $conn = getDBConnection();
    $stmt = $conn->query("SELECT * FROM $productTable ORDER BY product_id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error loading products: " . $e->getMessage();
    $products = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage <?php echo htmlspecialchars($companyInfo['company_name']); ?> Products</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Marketplace Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?php echo $companyId == 1 ? 'active' : ''; ?>" href="company_products.php?company_id=1">TechTrend Innovations</a></li>
                            <li><a class="dropdown-item <?php echo $companyId == 2 ? 'active' : ''; ?>" href="company_products.php?company_id=2">DataSphere Solutions</a></li>
                            <li><a class="dropdown-item <?php echo $companyId == 3 ? 'active' : ''; ?>" href="company_products.php?company_id=3">CloudPeak Systems</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sales_inquiries.php">Sales Inquiries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $companyId == 1 ? 'active' : ''; ?>" href="company_products.php?company_id=1">
                                <i class="bi bi-shop me-2"></i>TechTrend Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $companyId == 2 ? 'active' : ''; ?>" href="company_products.php?company_id=2">
                                <i class="bi bi-shop me-2"></i>DataSphere Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $companyId == 3 ? 'active' : ''; ?>" href="company_products.php?company_id=3">
                                <i class="bi bi-shop me-2"></i>CloudPeak Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="bi bi-people me-2"></i>Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="sales_inquiries.php">
                                <i class="bi bi-envelope me-2"></i>Sales Inquiries
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="bi bi-graph-up me-2"></i>Reports
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage <?php echo htmlspecialchars($companyInfo['company_name']); ?> Products</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="bi bi-plus-circle"></i> Add New Product
                    </button>
                </div>

                <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Product saved successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Product deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No products found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?php echo $product['product_id']; ?></td>
                                        <td>
                                            <?php if (!empty($product['image_url'])): ?>
                                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="max-width: 50px;">
                                            <?php else: ?>
                                                <span class="text-muted"><i class="bi bi-image"></i> No image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <a href="company_products.php?company_id=<?php echo $companyId; ?>&action=edit&product_id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $product['product_id']; ?>, '<?php echo addslashes($product['name']); ?>')" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">
                        <?php echo $editMode ? 'Edit Product' : 'Add New Product'; ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="company_products.php?company_id=<?php echo $companyId; ?>">
                        <?php if ($editMode): ?>
                            <input type="hidden" name="product_id" value="<?php echo $formData['product_id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($formData['category']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($formData['price']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image_url" class="form-label">Image URL</label>
                            <input type="url" class="form-control" id="image_url" name="image_url" value="<?php echo htmlspecialchars($formData['image_url']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($formData['description']); ?></textarea>
                        </div>
                        
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <?php echo $editMode ? 'Update Product' : 'Add Product'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-show edit modal if in edit mode
        <?php if ($editMode): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('addProductModal'));
            modal.show();
        });
        <?php endif; ?>
        
        // Delete confirmation
        function confirmDelete(productId, productName) {
            if (confirm('Are you sure you want to delete "' + productName + '"? This action cannot be undone.')) {
                window.location.href = 'company_products.php?company_id=<?php echo $companyId; ?>&action=delete&product_id=' + productId;
            }
        }
    </script>
</body>
</html> 