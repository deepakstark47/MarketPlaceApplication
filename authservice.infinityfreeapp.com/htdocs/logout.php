<?php
/**
 * Auth Service Logout
 * 
 * This script handles centralized logout for the SSO system.
 * It invalidates all tokens and destroys the session.
 */

require_once 'config/site_config.php';
require_once 'includes/token.php';

// Start session
session_start();

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Invalidate all tokens for this user
    invalidateAllTokens($_SESSION['user_id']);
    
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
}

// Get the application ID from the query string
$appId = isset($_GET['app']) ? $_GET['app'] : 'marketplace';
$app = getApplicationInfo($appId);

// Redirect the user back to the application
if ($app) {
    header('Location: ' . $app['url']);
} else {
    // Default to marketplace if app not found
    $marketplace = getApplicationInfo('marketplace');
    header('Location: ' . $marketplace['url']);
}
exit; 