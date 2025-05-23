<?php
/**
 * Token Utility for Auth Service
 * 
 * Provides functions for creating and validating secure tokens
 */

require_once __DIR__ . '/../config/site_config.php';
require_once __DIR__ . '/../config/db_config.php';

/**
 * Generate a secure random token
 * 
 * @param int $length The length of the token
 * @return string The generated token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Create a new SSO token for a user
 * 
 * @param int $userId The user ID
 * @param string $appId The application ID (e.g., 'marketplace', 'company_b')
 * @return string The generated token
 */
function createSSOToken($userId, $appId) {
    // Generate a random token
    $token = generateToken();
    
    // Token expiration time
    $expiresAt = time() + getConfig('token.expiration', 120); // Default: 2 minutes
    
    try {
        $conn = getDBConnection();
        
        // First, invalidate any existing tokens for this user and application
        $stmt = $conn->prepare("UPDATE sso_tokens SET is_used = 1 WHERE user_id = ? AND app_id = ? AND is_used = 0");
        $stmt->execute([$userId, $appId]);
        
        // Insert the new token
        $stmt = $conn->prepare("
            INSERT INTO sso_tokens (token, user_id, app_id, expires_at, created_at) 
            VALUES (?, ?, ?, FROM_UNIXTIME(?), NOW())
        ");
        $stmt->execute([$token, $userId, $appId, $expiresAt]);
        
        return $token;
    } catch (PDOException $e) {
        error_log("Error creating SSO token: " . $e->getMessage());
        return false;
    }
}

/**
 * Validate an SSO token
 * 
 * @param string $token The token to validate
 * @param string $appId The application ID (e.g., 'marketplace', 'company_b')
 * @return array|false User data if token is valid, false otherwise
 */
function validateSSOToken($token, $appId) {
    try {
        $conn = getDBConnection();
        
        // Get the token information
        $stmt = $conn->prepare("
            SELECT t.*, u.* 
            FROM sso_tokens t
            JOIN users u ON t.user_id = u.user_id
            WHERE t.token = ? 
            AND t.app_id = ? 
            AND t.is_used = 0 
            AND t.expires_at > NOW()
        ");
        $stmt->execute([$token, $appId]);
        
        $result = $stmt->fetch();
        
        if ($result) {
            // Mark the token as used
            $updateStmt = $conn->prepare("UPDATE sso_tokens SET is_used = 1 WHERE token = ?");
            $updateStmt->execute([$token]);
            
            // Update last login time
            $updateUserStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
            $updateUserStmt->execute([$result['user_id']]);
            
            return $result;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Error validating SSO token: " . $e->getMessage());
        return false;
    }
}

/**
 * Invalidate all tokens for a user
 * 
 * @param int $userId The user ID
 * @return bool Success status
 */
function invalidateAllTokens($userId) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE sso_tokens SET is_used = 1 WHERE user_id = ? AND is_used = 0");
        $stmt->execute([$userId]);
        return true;
    } catch (PDOException $e) {
        error_log("Error invalidating tokens: " . $e->getMessage());
        return false;
    }
} 