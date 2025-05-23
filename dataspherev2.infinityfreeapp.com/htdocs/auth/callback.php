<?php
/**
 * SSO Callback Handler for Company B
 * 
 * This script processes tokens received from the Auth Service and logs in the user.
 */

// Include user service and config
require_once '../user_service.php';
require_once '../config/site_config.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get the token from the query string
$token = isset($_GET['token']) ? $_GET['token'] : null;

if (!$token) {
    // No token provided, redirect to login page
    header("Location: ../login.php?error=invalid_token");
    exit;
}

// Validate the token with the Auth Service
$authService = getConfig('auth_service_url');
$appId = 'company_b';
$validationUrl = $authService . '/callback.php?token=' . urlencode($token) . '&app=' . urlencode($appId);

// Make HTTP request to validate token using file_get_contents instead of cURL
$httpResponse = false;
$httpcode = 0;
$response = '';

// Create stream context with timeout and other options
$opts = [
    'http' => [
        'method' => 'GET',
        'timeout' => 30,
        'ignore_errors' => true
    ],
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false
    ]
];

$context = stream_context_create($opts);

try {
    // Make the request
    $response = @file_get_contents($validationUrl, false, $context);
    
    // Get response status code
    if (isset($http_response_header)) {
        $httpcode = 0;
        foreach ($http_response_header as $header) {
            if (preg_match('/^HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
                $httpcode = intval($matches[1]);
                break;
            }
        }
    }
    
    $httpResponse = ($response !== false);
} catch (Exception $e) {
    // Handle exception
    error_log('Error validating token: ' . $e->getMessage());
    $httpResponse = false;
}

if (!$httpResponse || $httpcode != 200) {
    // Error validating token
    header("Location: ../login.php?error=validation_failed");
    exit;
}

// Parse the JSON response
$data = json_decode($response, true);

if ($data && isset($data['success']) && $data['success'] && isset($data['user'])) {
    // Token is valid, set up the user session
    $user = $data['user'];
    
    // Set session variables
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    
    // Redirect to home page or a previously requested page
    if (isset($_SESSION['redirect_after_login']) && !empty($_SESSION['redirect_after_login'])) {
        $redirect = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: " . $redirect);
    } else {
        header("Location: ../index.php");
    }
    exit;
} else {
    // Token validation failed
    header("Location: ../login.php?error=invalid_token");
    exit;
} 