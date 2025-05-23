<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get parameters from URL
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 0;
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

// Get product details if product ID is provided
$product = null;
if ($productId > 0 && $companyId > 0) {
    $product = getProductById($productId, $companyId);
}

// Get company information
$company = getCompanyInfo($companyId);

// If company doesn't exist, redirect to home
if (!$company) {
    header("Location: index.php");
    exit;
}

// Initialize variables
$name = isset($_SESSION['first_name']) && isset($_SESSION['last_name']) ? 
        $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] : '';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';
$phone = isset($_SESSION['cell_phone']) ? $_SESSION['cell_phone'] : '';
$companyName = "";
$message = "";
$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $companyName = trim($_POST['company_name']);
    $message = trim($_POST['message']);
    
    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            $conn = getDBConnection();
            
            // Determine which sales inquiry table to use
            $salesInquiryTable = getSalesInquiryTableForCompany($companyId);
            
            // Insert the sales inquiry
            $stmt = $conn->prepare("
                INSERT INTO $salesInquiryTable (product_id, name, email, phone, company_name, message, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, 'new', NOW())
            ");
            
            if ($stmt->execute([$productId, $name, $email, $phone, $companyName, $message])) {
                $success = "Your inquiry has been submitted successfully. A sales representative will contact you soon.";
                // Clear form fields after successful submission
                $name = $email = $phone = $companyName = $message = "";
            } else {
                $error = "Error submitting your inquiry. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Page title
$pageTitle = "Contact Sales - " . $company['company_name'] . " - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <!-- Remove or comment out old CSS links if present -->
    <!-- <link href="<?php echo getSiteUrl('css/marketplace.css'); ?>" rel="stylesheet"> -->
    <!-- <link href="<?php echo getSiteUrl('css/marketplace-enhanced.css'); ?>" rel="stylesheet"> -->
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="company_products.php?company_id=<?php echo $companyId; ?>"><?php echo htmlspecialchars($company['company_name']); ?></a></li>
                <?php if ($product): ?>
                <li class="breadcrumb-item"><a href="product_details.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $productId; ?>"><?php echo htmlspecialchars($product['name']); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">Contact Sales</li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Contact Sales</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                            <?php if ($product): ?>
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <div class="form-control bg-light"><?php echo htmlspecialchars($product['name']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="company_name" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo htmlspecialchars($companyName); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                            </div>
                            
                            <div class="mb-3 form-text">
                                Fields marked with * are required.
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Submit Inquiry</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Company Information</h5>
                    </div>
                    <div class="card-body">
                        <h6><?php echo htmlspecialchars($company['company_name']); ?></h6>
                        <p><?php echo htmlspecialchars($company['description']); ?></p>
                        <a href="<?php echo htmlspecialchars($company['company_url']); ?>" class="btn btn-outline-primary" target="_blank">Visit Website</a>
                    </div>
                </div>
                
                <?php if ($product): ?>
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Product Information</h5>
                    </div>
                    <div class="card-body">
                        <h6><?php echo htmlspecialchars($product['name']); ?></h6>
                        <p class="product-price my-2">$<?php echo number_format($product['price'], 2); ?></p>
                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                        <a href="product_details.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $productId; ?>" class="btn btn-outline-primary">View Product Details</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 