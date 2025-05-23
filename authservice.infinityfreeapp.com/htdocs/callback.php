<?php
/**
 * Auth Service Token Validation API
 * 
 * This script validates SSO tokens and returns user information.
 * It's meant to be called by applications via API, not directly by users.
 */

require_once 'config/site_config.php';
require_once 'includes/token.php';

// Set content type to JSON
header('Content-Type: application/json');

// Get the token and application ID from the request
$token = isset($_GET['token']) ? $_GET['token'] : null;
$appId = isset($_GET['app']) ? $_GET['app'] : null;

// Validate parameters
if (!$token || !$appId) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters'
    ]);
    exit;
}

// Validate the token
$userData = validateSSOToken($token, $appId);

if ($userData) {
    // Token is valid, return user information
    echo json_encode([
        'success' => true,
        'user' => [
            'user_id' => $userData['user_id'],
            'username' => $userData['username'],
            'email' => $userData['email'],
            'first_name' => $userData['first_name'] ?? null,
            'last_name' => $userData['last_name'] ?? null,
            'is_admin' => (bool)($userData['is_admin'] ?? 0)
        ]
    ]);
} else {
    // Token is invalid
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or expired token'
    ]);
} 