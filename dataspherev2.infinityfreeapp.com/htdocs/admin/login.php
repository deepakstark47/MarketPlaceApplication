<?php
session_start();

// Include the site configuration
require_once '../config/site_config.php';

// Check if already logged in
if(isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: users.php");
    exit;
}

$error = '';
$admin_username = getConfig('admin.username', 'admin');
$admin_password = getConfig('admin.password', 'admin123');

// Check login credentials
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Simple authentication (you might want to use more secure methods in production)
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin'] = true;
        header("Location: users.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}

// Get site title from configuration
$site_title = getConfig('site_title', 'DataSphere Solutions');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($site_title); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include('../navbar.php'); ?>
    
    <div class="admin-container">
        <div class="login-form">
            <h2>Admin Login</h2>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </div>
</body>
</html> 