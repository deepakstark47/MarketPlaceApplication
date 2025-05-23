<?php
require_once 'user_service.php';
require_once 'product_service.php';
require_once 'db_config.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get product ID from URL
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$product = $productService->getProductById($productId);

// Initialize message variables
$success = false;
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $company = isset($_POST['company']) ? trim($_POST['company']) : '';
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    // Basic validation
    if (empty($name)) {
        $error = 'Please enter your name.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (empty($message)) {
        $error = 'Please enter your message.';
    } else {
        try {
            // Get database connection
            $conn = getDBConnection();
            
            // Insert inquiry into database
            $stmt = $conn->prepare("
                INSERT INTO sales_inquiries (product_id, name, email, phone, company_name, message) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $result = $stmt->execute([$productId, $name, $email, $phone, $company, $message]);
            
            if ($result) {
                $success = true;
                
                // In a production environment, you would send an email notification here
                // sendEmailNotification($name, $email, $message, $product);
            } else {
                $error = 'Failed to submit your inquiry. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'An error occurred: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Sales - TechTrend Innovations</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .contact-sales-container {
            margin: 50px 0;
        }
        .contact-form-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .contact-info {
            background-color: var(--primary-color);
            color: white;
            padding: 40px;
            border-radius: 8px;
        }
        .contact-info h2 {
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }
        .contact-method {
            margin-bottom: 25px;
        }
        .contact-method h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        .contact-method p {
            margin: 0;
            line-height: 1.6;
        }
        .contact-method i {
            margin-right: 10px;
        }
        .contact-form {
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 8px;
        }
        .contact-form h2 {
            margin-top: 0;
            margin-bottom: 30px;
            color: var(--primary-color);
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .form-group textarea {
            height: 150px;
            resize: vertical;
        }
        .product-info-box {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .product-info-box h3 {
            margin-top: 0;
            color: var(--secondary-color);
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .contact-form-wrapper {
                grid-template-columns: 1fr;
            }
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>Contact Our Sales Team</h1>
            <p>Get in touch with our sales specialists to learn more about our products and services</p>
        </div>
    </header>
    
    <main class="container contact-sales-container">
        <?php if ($success): ?>
            <div class="success-message">
                <h3><i class="fas fa-check-circle"></i> Thank you for your inquiry!</h3>
                <p>We have received your message and will get back to you shortly. Our team is excited to help you with your business needs.</p>
                <p>A confirmation email has been sent to your email address.</p>
                <div style="margin-top: 20px;">
                    <a href="products.php" class="btn">Browse More Products</a>
                    <?php if ($product): ?>
                        <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-secondary">Return to <?php echo htmlspecialchars($product['name']); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="contact-form-wrapper">
                <div class="contact-form">
                    <h2>Product Inquiry Form</h2>
                    
                    <?php if (!empty($error)): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($product): ?>
                        <div class="product-info-box">
                            <h3>Inquiry about: <?php echo htmlspecialchars($product['name']); ?></h3>
                            <p>Price: $<?php echo number_format($product['price'], 2); ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Your Name *</label>
                                <input type="text" id="name" name="name" required value="<?php echo $isLoggedIn ? htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required value="<?php echo $isLoggedIn ? htmlspecialchars($currentUser['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                            <div class="form-group">
                                <label for="company">Company Name</label>
                                <input type="text" id="company" name="company">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" required><?php if ($product): ?>I'm interested in learning more about <?php echo htmlspecialchars($product['name']); ?>.<?php endif; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn">Submit Inquiry</button>
                    </form>
                </div>
                
                <div class="contact-info">
                    <h2>Contact Information</h2>
                    
                    <div class="contact-method">
                        <h3><i class="fas fa-phone"></i> Phone</h3>
                        <p>Sales: +1 (555) 123-4567</p>
                        <p>Support: +1 (555) 987-6543</p>
                    </div>
                    
                    <div class="contact-method">
                        <h3><i class="fas fa-envelope"></i> Email</h3>
                        <p>Sales: sales@techtrendinnovations.com</p>
                        <p>Support: support@techtrendinnovations.com</p>
                    </div>
                    
                    <div class="contact-method">
                        <h3><i class="fas fa-map-marker-alt"></i> Address</h3>
                        <p>123 Tech Street, Innovation City<br>Silicon Valley, CA 94043</p>
                    </div>
                    
                    <div class="contact-method">
                        <h3><i class="fas fa-clock"></i> Business Hours</h3>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                        <p>Saturday: 10:00 AM - 2:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html> 