<?php
/**
 * Database Configuration
 * 
 * This file provides centralized database connectivity for the application.
 * All database settings are loaded from environment variables via site_config.php
 */

// Include the centralized site configuration
require_once __DIR__ . '/config/site_config.php';

// Database configuration - get values from site config
$db_host = getConfig('database.host');
$db_name = getConfig('database.name');
$db_user = getConfig('database.user');
$db_pass = getConfig('database.pass');
$db_port = getConfig('database.port');
$dev_mode = getConfig('dev_mode', false);

// Get the company ID from site_config
$company_id = getConfig('company_id');

// Create a database connection
function getDBConnection() {
    global $db_host, $db_name, $db_user, $db_pass, $db_port, $dev_mode;
    
    try {
        $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4";
        
        // PDO options
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        
        $conn = new PDO($dsn, $db_user, $db_pass, $options);
        return $conn;
    } catch(PDOException $e) {
        $errorMessage = "Database connection failed: " . $e->getMessage();
        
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

// The getCompanyId function is now provided by site_config.php
?> 