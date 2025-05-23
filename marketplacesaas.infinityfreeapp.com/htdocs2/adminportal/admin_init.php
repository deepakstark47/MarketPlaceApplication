<?php
/**
 * Admin Initialization File
 * 
 * This file initializes the admin portal, handles authentication,
 * and includes necessary files.
 */

// Start the session
session_start();

// Check if admin is logged in, redirect to login page if not
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Save the current URL for redirection after login
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    
    // Redirect to login page
    header('Location: index.php');
    exit;
}

// Include database configuration
require_once '../config/db_config.php';

// Include common functions
require_once '../includes/functions.php';

// Admin-specific functions

/**
 * Get the base URL for the admin portal
 * 
 * @param string $path Path to append to base URL
 * @return string Full URL
 */
function getAdminUrl($path = '') {
    global $config;
    
    // Base URL without trailing slash
    $baseUrl = $config['base_url'] ?? '';
    
    // Make sure baseUrl doesn't have a trailing slash
    $baseUrl = rtrim($baseUrl, '/');
    
    // Clean the path by removing leading/trailing slashes
    if (!empty($path)) {
        $path = trim($path, '/');
        return $baseUrl . '/adminportal/' . $path;
    }
    
    return $baseUrl . '/adminportal';
}

/**
 * Check if the current user has a specific admin permission
 * 
 * @param string $permission Permission to check
 * @return bool True if the user has the permission, false otherwise
 */
function hasPermission($permission) {
    // For now, all admins have all permissions
    // This can be expanded later with a more sophisticated permission system
    return true;
}

// Set default timezone
date_default_timezone_set('UTC'); 