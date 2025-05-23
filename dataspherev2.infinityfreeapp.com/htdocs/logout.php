<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'user_service.php';
require_once 'config/site_config.php';

// Get the user ID before destroying the session
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Redirect to Auth Service for centralized logout
if ($userId) {
    $authService = getConfig('auth_service_url');
    $appId = 'company_b';
    $redirectUrl = $authService . '/logout.php?app=' . urlencode($appId);
    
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
    header("Location: index.php");
exit;
}
?> 