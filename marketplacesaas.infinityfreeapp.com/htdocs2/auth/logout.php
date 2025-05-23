<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db_config.php';
require_once '../includes/helpers.php';

// Get the user ID before destroying the session
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Redirect to Auth Service for centralized logout
if ($userId) {
    $appId = 'marketplace';
    $redirectUrl = getAuthServiceUrl('logout.php') . '?app=' . urlencode($appId);
    
// Unset all session variables
$_SESSION = array();

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

    // Redirect to Auth Service logout
    header("Location: " . $redirectUrl);
    exit;
} else {
    // If no user is logged in, just redirect to home page
header("Location: " . getUrl('index.php'));
exit;
}
?> 