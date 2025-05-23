<?php
/**
 * Token Validation Script
 * 
 * This script validates SSO tokens and returns user information
 * Used by connected applications to verify tokens received from the auth service
 */

// Include configuration
require_once __DIR__ . '/config/site_config.php';

// Function to verify token
function verifyToken($token) {
    $tokenSecret = getConfig('token.secret');
    
    // Split token into data and signature
    $parts = explode('.', $token);
    if (count($parts) != 2) {
        return ['success' => false, 'message' => 'Invalid token format'];
    }
    
    $data = $parts[0];
    $signature = $parts[1];
    
    // Verify signature
    $expectedSignature = hash_hmac('sha256', $data, $tokenSecret);
    if (!hash_equals($expectedSignature, $signature)) {
        return ['success' => false, 'message' => 'Invalid token signature'];
    }
    
    // Decode payload
    $payload = json_decode(base64_decode($data), true);
    if (!$payload) {
        return ['success' => false, 'message' => 'Invalid token payload'];
    }
    
    // Check expiration
    if (isset($payload['exp']) && $payload['exp'] < time()) {
        return ['success' => false, 'message' => 'Token expired'];
    }
    
    return ['success' => true, 'payload' => $payload];
}

// Get token from request
$token = isset($_GET['token']) ? $_GET['token'] : '';
if (empty($token)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No token provided']);
    exit;
}

// Verify token
$result = verifyToken($token);
if (!$result['success']) {
    header('Content-Type: application/json');
    echo json_encode($result);
    exit;
}

// Mock database function - in a real implementation, this would query the database
function getUserById($userId) {
    // In a real implementation, this would query the database
    // For this example, we'll return mock user data
    return [
        'user_id' => $userId,
        'username' => 'user' . $userId,
        'email' => 'user' . $userId . '@example.com',
        'is_admin' => ($userId == 1) // User 1 is admin
    ];
}

// Get user from database
$userId = $result['payload']['user_id'];
$user = getUserById($userId);

// Generate a new token for the user
$newTokenPayload = [
    'user_id' => $userId,
    'exp' => time() + getConfig('token.expiration', 3600) // 1 hour by default
];
$newTokenData = base64_encode(json_encode($newTokenPayload));
$newTokenSignature = hash_hmac('sha256', $newTokenData, getConfig('token.secret'));
$newToken = $newTokenData . '.' . $newTokenSignature;

// Prepare response
$response = [
    'success' => true,
    'user_id' => $user['user_id'],
    'username' => $user['username'],
    'email' => $user['email'],
    'is_admin' => $user['is_admin'],
    'new_token' => $newToken
];

// Send response
header('Content-Type: application/json');
echo json_encode($response);
?> 