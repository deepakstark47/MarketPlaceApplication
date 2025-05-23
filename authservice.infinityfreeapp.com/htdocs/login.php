<?php
/**
 * Auth Service Login Page
 * 
 * This is the central login page that all applications will redirect to.
 * It handles login and redirects the user back to the original application with a token.
 */

require_once 'config/site_config.php';
require_once 'config/db_config.php';
require_once 'includes/token.php';

// Start session
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // User is already logged in, generate token and redirect back
    
    // Get the application ID from the query string
    $appId = isset($_GET['app']) ? $_GET['app'] : 'marketplace';
    
    // Generate a token for the user
    $token = createSSOToken($_SESSION['user_id'], $appId);
    
    if ($token) {
        // Get the application information
        $app = getApplicationInfo($appId);
        
        if ($app) {
            // Construct the redirect URL
            $redirectUrl = $app['url'] . $app['redirect_uri'] . '?token=' . $token;
            
            // Redirect the user back to the application
            header('Location: ' . $redirectUrl);
            exit;
        }
    }
    
    // If we get here, something went wrong
    $error = "An error occurred. Please try again.";
} else {
    // Not logged in, process login form
    $error = '';
    $username = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get the form data
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $appId = isset($_POST['app']) ? $_POST['app'] : 'marketplace';
        
        // Validate input
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            try {
                // Attempt to find the user
                $conn = getDBConnection();
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password_hash'])) {
                    // Valid login, set session
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    
                    // Update last login
                    $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
                    $updateStmt->execute([$user['user_id']]);
                    
                    // Generate token
                    $token = createSSOToken($user['user_id'], $appId);
                    
                    if ($token) {
                        // Get the application information
                        $app = getApplicationInfo($appId);
                        
                        if ($app) {
                            // Construct the redirect URL
                            $redirectUrl = $app['url'] . $app['redirect_uri'] . '?token=' . $token;
                            
                            // Redirect the user back to the application
                            header('Location: ' . $redirectUrl);
                            exit;
                        }
                    }
                    
                    $error = "An error occurred. Please try again.";
                } else {
                    $error = 'Invalid username or password.';
                }
            } catch (PDOException $e) {
                $error = 'Login failed: ' . $e->getMessage();
            }
        }
    }
}

// Get the application ID from the query string
$appId = isset($_GET['app']) ? $_GET['app'] : 'marketplace';
$app = getApplicationInfo($appId);
$appName = $app ? $app['name'] : 'Enterprise Application';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SSO Auth Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .login-container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-header h2 {
            color: #007bff;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .btn-login {
            width: 100%;
            background-color: #007bff;
            border-color: #007bff;
        }
        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <h2>Single Sign-On</h2>
                <p>Sign in to access <?php echo htmlspecialchars($appName); ?></p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="post" action="">
                <input type="hidden" name="app" value="<?php echo htmlspecialchars($appId); ?>">
                
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-login">Sign In</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 