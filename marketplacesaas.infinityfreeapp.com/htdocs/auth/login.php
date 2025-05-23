<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db_config.php';
require_once '../includes/helpers.php';

// If user is already logged in, redirect to home page
if (isset($_SESSION['user_id'])) {
    header("Location: " . getUrl('index.php'));
    exit;
}

// Save the referring page if it exists
if (isset($_SERVER['HTTP_REFERER'])) {
    $referrer = $_SERVER['HTTP_REFERER'];
    // Only store the referrer if it's part of our site (to prevent open redirect)
    if (strpos($referrer, getUrl('')) !== false) {
        $_SESSION['redirect_after_login'] = $referrer;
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
$appId = 'marketplace';
$redirectUrl = getAuthServiceUrl('login.php') . '?app=' . urlencode($appId);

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

 