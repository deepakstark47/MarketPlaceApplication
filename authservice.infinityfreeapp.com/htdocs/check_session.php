<?php
/**
 * Check Session - SSO Session Detection Script
 * 
 * This script checks if the user has an active SSO session
 * If a valid session is found, it redirects to the login page with special parameters
 * Used by the auto_sso.php script in connected applications
 */

// Include configuration
require_once __DIR__ . '/config/site_config.php';

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get app ID from the query string
$appId = isset($_GET['app']) ? $_GET['app'] : '';

// Check if app is valid
$appInfo = getApplicationInfo($appId);
if (!$appInfo) {
    header('HTTP/1.1 400 Bad Request');
    echo "Invalid application ID";
    exit;
}

// Check if user has an active session
$hasActiveSession = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);

// If user has an active session, generate a token and redirect to the application
if ($hasActiveSession) {
    // Generate a token
    $userId = $_SESSION['user_id'];
    $tokenSecret = getConfig('token.secret');
    $expiration = time() + getConfig('token.expiration', 120); // 2 minutes by default
    
    // Create token payload
    $payload = [
        'user_id' => $userId,
        'app_id' => $appId,
        'exp' => $expiration
    ];
    
    // Create a simple token (in real-world would use JWT or similar)
    $tokenData = base64_encode(json_encode($payload));
    $signature = hash_hmac('sha256', $tokenData, $tokenSecret);
    $token = $tokenData . '.' . $signature;
    
    // Get the callback URL for the application
    $redirectUri = $appInfo['url'] . $appInfo['redirect_uri'] . '?auth_token=' . urlencode($token);
    
    // Redirect the user to the callback URL
    header('Location: ' . $redirectUri);
    exit;
} else {
    // If user is not logged in, redirect to the application without a token
    // The application will show its regular login page
    header('Location: ' . $appInfo['url']);
    exit;
}
?> 