<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session
session_start();

// Check if user is logged in, redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Include database configuration
require_once '../config/db_config.php';

// Include common functions
require_once '../includes/functions.php';
require_once '../includes/helpers.php';

// Page title
$pageTitle = "Facebook Products";

// Process form submission for adding a new Facebook product
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $productUrl = trim($_POST['product_url'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $productTitle = trim($_POST['product_title'] ?? '');
    $productDescription = trim($_POST['product_description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $condition = trim($_POST['condition'] ?? '');
    $category = trim($_POST['category'] ?? '');
    
    // Basic validation
    if (empty($productUrl)) {
        $errors[] = "Facebook product URL is required";
    } elseif (!filter_var($productUrl, FILTER_VALIDATE_URL)) {
        $errors[] = "Please enter a valid URL for the product";
    }
    
    if (empty($imageUrl)) {
        $errors[] = "Image URL is required";
    } elseif (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $errors[] = "Please enter a valid URL for the image";
    }
    
    if (empty($productTitle)) {
        $errors[] = "Product title is required";
    }
    
    if (empty($productDescription)) {
        $errors[] = "Product description is required";
    }
    
    // Price validation (optional field)
    if (!empty($price) && !is_numeric($price)) {
        $errors[] = "Price must be a numeric value";
    }
    
    // If no errors, add the product
    if (empty($errors)) {
        $userId = $_SESSION['user_id'];
        
        // Handle delete request
        if (isset($_POST['delete']) && isset($_POST['fb_product_id'])) {
            $fbProductId = $_POST['fb_product_id'];
            if (deleteFacebookProduct($fbProductId, $userId)) {
                $success = true;
                $successMessage = "Product successfully deleted!";
            } else {
                $errors[] = "Failed to delete the product. Please try again.";
            }
        } 
        // Handle update request
        else if (isset($_POST['update']) && isset($_POST['fb_product_id'])) {
            $fbProductId = $_POST['fb_product_id'];
            if (updateFacebookProduct($fbProductId, $productUrl, $imageUrl, $productTitle, $productDescription, $price, $condition, $category)) {
                $success = true;
                $successMessage = "Product successfully updated!";
            } else {
                $errors[] = "Failed to update the product. Please try again.";
            }
        } 
        // Handle add new product
        else {
            if (addFacebookProduct($userId, $productUrl, $imageUrl, $productTitle, $productDescription, $price, $condition, $category)) {
                $success = true;
                $successMessage = "Product successfully added!";
                
                // Clear form data after successful submission
                $productUrl = "";
                $imageUrl = "";
                $productTitle = "";
                $productDescription = "";
                $price = "";
                $condition = "";
                $category = "";
            } else {
                $errors[] = "Failed to add the product. Please try again.";
            }
        }
    }
}

// Get user's Facebook products
$userId = $_SESSION['user_id'];
$userProducts = getUserFacebookProducts($userId);

// Get available categories
$categories = getFacebookProductCategories();

// Check for edit action
$editProduct = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editProductId = $_GET['edit'];
    foreach ($userProducts as $product) {
        if ($product['fb_product_id'] == $editProductId) {
            $editProduct = $product;
            
            // Pre-fill form data
            $productUrl = $editProduct['product_url'];
            $imageUrl = $editProduct['image_url'];
            $productTitle = $editProduct['product_title'];
            $productDescription = $editProduct['product_description'];
            $price = $editProduct['price'] ?? '';
            $condition = $editProduct['product_condition'] ?? '';
            $category = $editProduct['category'] ?? '';
            
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS for general site -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <!-- Facebook-specific CSS -->
    <link href="<?php echo getSiteUrl('css/facebook-theme.css'); ?>" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="fb-container">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="fb-card">
                        <div class="fb-card-header">
                            <i class="fab fa-facebook-square me-2"></i> Facebook Products
                        </div>
                        <div class="fb-card-body">
                            <p>Add and manage your Facebook Marketplace products below. Enter the product details to display them in your marketplace.</p>
                            <a href="<?php echo getSiteUrl('facebook/facebook_public_listings.php'); ?>" class="btn btn-sm btn-outline-primary mb-2">
                                <i class="fas fa-globe me-1"></i> View Public Marketplace
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Form to add/edit product -->
                <div class="col-md-4">
                    <div class="fb-card">
                        <div class="fb-card-header">
                            <?php echo $editProduct ? 'Edit Product' : 'Add New Product'; ?>
                        </div>
                        <div class="fb-card-body">
                            <!-- Display errors if any -->
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Display success message -->
                            <?php if ($success): ?>
                                <div class="alert alert-success">
                                    <?php echo htmlspecialchars($successMessage); ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Product Form -->
                            <form method="post" action="<?php echo getSiteUrl('facebook/facebook_products.php'); ?>">
                                <?php if ($editProduct): ?>
                                    <input type="hidden" name="fb_product_id" value="<?php echo $editProduct['fb_product_id']; ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="product_url" class="form-label">Facebook Product URL</label>
                                    <input type="url" class="fb-input" id="product_url" name="product_url" placeholder="https://www.facebook.com/marketplace/item/123456789" value="<?php echo htmlspecialchars($productUrl ?? ''); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="image_url" class="form-label">Image URL</label>
                                    <input type="url" class="fb-input" id="image_url" name="image_url" placeholder="https://example.com/image.jpg" value="<?php echo htmlspecialchars($imageUrl ?? ''); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="product_title" class="form-label">Product Title</label>
                                    <input type="text" class="fb-input" id="product_title" name="product_title" placeholder="Enter product title" value="<?php echo htmlspecialchars($productTitle ?? ''); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="product_description" class="form-label">Product Description</label>
                                    <textarea class="fb-textarea" id="product_description" name="product_description" placeholder="Enter product description" required><?php echo htmlspecialchars($productDescription ?? ''); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price (Optional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="text" class="fb-input" id="price" name="price" placeholder="0.00" value="<?php echo htmlspecialchars($price ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="condition" class="form-label">Condition (Optional)</label>
                                    <select class="fb-input" id="condition" name="condition">
                                        <option value="" <?php echo empty($condition) ? 'selected' : ''; ?>>-- Select Condition --</option>
                                        <option value="New" <?php echo ($condition ?? '') === 'New' ? 'selected' : ''; ?>>New</option>
                                        <option value="Used" <?php echo ($condition ?? '') === 'Used' ? 'selected' : ''; ?>>Used</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <input type="text" class="fb-input" id="category" name="category" placeholder="Enter category (e.g. AI/ML, Cloud Services, DevOps)" value="<?php echo htmlspecialchars($category ?? ''); ?>">
                                </div>
                                
                                <?php if ($editProduct): ?>
                                    <div class="d-flex gap-2">
                                        <button type="submit" name="update" class="fb-button">Update Product</button>
                                        <button type="submit" name="delete" class="fb-button-secondary" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                        <a href="<?php echo getSiteUrl('facebook/facebook_products.php'); ?>" class="fb-button-secondary">Cancel</a>
                                    </div>
                                <?php else: ?>
                                    <button type="submit" class="fb-button w-100">Add Product</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <!-- Image Preview Card -->
                    <div class="fb-card mt-4">
                        <div class="fb-card-header">
                            Image Preview
                        </div>
                        <div class="fb-card-body">
                            <div id="imagePreview" class="text-center">
                                <p class="text-muted">Enter an image URL above to see a preview here.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Listings -->
                <div class="col-md-8">
                    <div class="fb-card">
                        <div class="fb-card-header">
                            Your Facebook Products
                        </div>
                        <div class="fb-card-body">
                            <?php if (empty($userProducts)): ?>
                                <div class="alert alert-info">
                                    You haven't added any Facebook products yet. Use the form on the left to add your first product.
                                </div>
                            <?php else: ?>
                                <div class="fb-product-grid">
                                    <?php foreach ($userProducts as $product): ?>
                                        <div class="fb-product-card">
                                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_title']); ?>" class="fb-product-card-image">
                                            <div class="fb-product-card-body">
                                                <h5 class="fb-product-title"><?php echo htmlspecialchars($product['product_title']); ?></h5>
                                                <p class="fb-product-description"><?php echo htmlspecialchars(substr($product['product_description'], 0, 100)) . (strlen($product['product_description']) > 100 ? '...' : ''); ?></p>
                                                <a href="<?php echo htmlspecialchars($product['product_url']); ?>" target="_blank" class="fb-product-url">View on Facebook</a>
                                                <div class="fb-product-actions">
                                                    <a href="<?php echo getSiteUrl('facebook/facebook_products.php?edit=' . $product['fb_product_id']); ?>" class="fb-button">Edit</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript for image preview -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('imagePreview');
        
        // Function to update image preview
        function updateImagePreview() {
            const imageUrl = imageUrlInput.value.trim();
            
            if (imageUrl) {
                imagePreview.innerHTML = `
                    <img src="${imageUrl}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 6px;">
                `;
            } else {
                imagePreview.innerHTML = `
                    <p class="text-muted">Enter an image URL above to see a preview here.</p>
                `;
            }
        }
        
        // Set initial preview if URL exists
        updateImagePreview();
        
        // Update preview on input change
        imageUrlInput.addEventListener('input', updateImagePreview);
        imageUrlInput.addEventListener('paste', function() {
            // Short delay to allow paste to complete
            setTimeout(updateImagePreview, 100);
        });
    });
    </script>
</body>
</html> 