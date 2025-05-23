<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database configuration
require_once '../config/db_config.php';

// Include utility functions
require_once '../includes/functions.php';

// Create tables for Facebook functionality
function createFacebookTables() {
    global $conn;
    
    try {
        // Facebook products table
        $sql = "CREATE TABLE IF NOT EXISTS facebook_products (
            fb_product_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            product_title VARCHAR(255) NOT NULL,
            product_description TEXT,
            product_url VARCHAR(255) NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            is_active BOOLEAN DEFAULT TRUE,
            FOREIGN KEY (user_id) REFERENCES users(user_id)
        )";
        
        $conn->exec($sql);
        
        // Facebook product views tracking
        $sql = "CREATE TABLE IF NOT EXISTS facebook_product_views (
            view_id INT AUTO_INCREMENT PRIMARY KEY,
            fb_product_id INT,
            user_id INT,
            view_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (fb_product_id) REFERENCES facebook_products(fb_product_id),
            FOREIGN KEY (user_id) REFERENCES users(user_id)
        )";
        
        $conn->exec($sql);
        
        return true;
    } catch(PDOException $e) {
        echo "Error creating tables: " . $e->getMessage();
        return false;
    }
}

// Setup Facebook functionality
$setup_success = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['setup_facebook'])) {
        if (createFacebookTables()) {
            $setup_success = true;
        } else {
            $error_message = 'Failed to create tables for Facebook functionality.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Facebook Integration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Setup Facebook Integration</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($setup_success): ?>
                            <div class="alert alert-success">
                                <h4>Success!</h4>
                                <p>Facebook integration has been successfully set up. You can now use Facebook marketplace features.</p>
                            </div>
                            <a href="debug_facebook.php" class="btn btn-info">Go to Debug Page</a>
                            <a href="facebook_products.php" class="btn btn-primary">Go to Facebook Products Page</a>
                        <?php elseif ($error_message): ?>
                            <div class="alert alert-danger">
                                <h4>Error</h4>
                                <p><?php echo $error_message; ?></p>
                            </div>
                            <form method="post" action="">
                                <button type="submit" name="setup_facebook" class="btn btn-primary">Try Again</button>
                            </form>
                        <?php else: ?>
                            <p>Click the button below to set up the required database tables for Facebook integration.</p>
                            <form method="post" action="">
                                <button type="submit" name="setup_facebook" class="btn btn-primary">Setup Facebook Integration</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 