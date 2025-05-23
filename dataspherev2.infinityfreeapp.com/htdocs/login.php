<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'user_service.php';
require_once 'config/site_config.php';

// If user is already logged in, redirect to home page
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Save the referring page if it exists
if (isset($_SERVER['HTTP_REFERER'])) {
    $referring_page = $_SERVER['HTTP_REFERER'];
    // Only store the referrer if it's part of our site
    if (strpos($referring_page, getBaseUrl('')) !== false) {
        $_SESSION['redirect_after_login'] = $referring_page;
    }
}

// Get any error message
$error = isset($_GET['error']) ? $_GET['error'] : '';
$errorMessage = '';

if ($error === 'invalid_token') {
    $errorMessage = 'Invalid or expired authentication token.';
} elseif ($error === 'validation_failed') {
    $errorMessage = 'Authentication token validation failed.';
}

// Redirect to Auth Service
$authService = getConfig('auth_service_url');
$appId = 'company_b';
$redirectUrl = $authService . '/login.php?app=' . urlencode($appId);

if (!empty($errorMessage)) {
    // If there's an error, display it briefly before redirecting
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Redirecting...</title>
    <style>
            body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
            .error { color: #dc3545; margin-bottom: 20px; }
    </style>
        <meta http-equiv="refresh" content="2;url=' . htmlspecialchars($redirectUrl) . '">
</head>
<body>
        <div class="error">' . htmlspecialchars($errorMessage) . '</div>
        <p>Redirecting to login page...</p>
</body>
    </html>';
} else {
    // No error, redirect immediately
    header("Location: " . $redirectUrl);
}
exit; 