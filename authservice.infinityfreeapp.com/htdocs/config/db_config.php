<?php
/**
 * Database Configuration for Auth Service
 * 
 * Provides database connectivity for the Auth Service
 */

// Include site configuration
require_once __DIR__ . '/site_config.php';

// Database connection parameters - load from site config
$db_host = getConfig('database.host');
$db_name = getConfig('database.name');
$db_user = getConfig('database.user');
$db_pass = getConfig('database.pass');
$db_port = getConfig('database.port');
$db_charset = 'utf8mb4';

// Create DSN (Data Source Name)
$dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=$db_charset";

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

/**
 * Get a database connection
 * 
 * @return PDO The database connection
 * @throws PDOException When connection fails
 */
function getDBConnection() {
    global $dsn, $db_user, $db_pass, $options;
    
    try {
        return new PDO($dsn, $db_user, $db_pass, $options);
    } catch (PDOException $e) {
        // Handle connection error
        $errorMessage = "Database connection failed: " . $e->getMessage();
        
        // In development mode, show detailed error
        if (getConfig('dev_mode', false)) {
            die($errorMessage);
        } else {
            // In production, log the error and show a generic message
            error_log($errorMessage);
            die("Database connection error. Please try again later or contact support.");
        }
    }
} 