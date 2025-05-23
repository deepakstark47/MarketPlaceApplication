<?php
/**
 * User Database Configuration
 * 
 * This file provides database connectivity for user management functions.
 * All database settings are loaded from environment variables via site_config.php
 */

// Include the centralized site configuration
require_once __DIR__ . '/config/site_config.php';

// Get database settings from site_config without hardcoded fallbacks
$db_host = getConfig('database.host');
$db_name = getConfig('database.name');
$db_user = getConfig('database.user');
$db_pass = getConfig('database.pass');
$db_port = getConfig('database.port');
$dev_mode = getConfig('dev_mode', false);

// Define constants for backward compatibility
define('USER_DB_HOST', $db_host);
define('USER_DB_USER', $db_user);
define('USER_DB_PASS', $db_pass);
define('USER_DB_NAME', $db_name);
define('USER_DB_PORT', $db_port);

// Create connection
function getUserDBConnection() {
    // Use mysqli with error handling based on environment
    global $dev_mode;
    
    try {
        $conn = new mysqli(USER_DB_HOST, USER_DB_USER, USER_DB_PASS, USER_DB_NAME, USER_DB_PORT);
        
        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        return $conn;
    } catch(Exception $e) {
        $errorMessage = $e->getMessage();
        
        // In development mode, show detailed error
        if ($dev_mode) {
            die($errorMessage);
        } else {
            // In production, log the error and show a generic message
            error_log($errorMessage);
            die("Database connection error. Please try again later or contact support.");
        }
    }
}
?> 

