<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// First include the database config that defines getAllCompanies
require_once 'config/db_config.php';

// Disable the duplicate function warning
error_reporting(E_ALL & ~E_WARNING);

// Include common functions, but suppress warnings about duplicate function
include_once 'includes/functions.php';

// Re-enable all error reporting
error_reporting(E_ALL);

// Include common helpers
require_once 'includes/helpers.php';

// Now you can include any page safely
$page = $_GET['page'] ?? 'facebook/facebook_products.php';

// Security check - only allow certain pages to be included
$allowed_pages = [
    'facebook/facebook_products.php', 
    'facebook/debug_facebook.php',
    'fix_functions.php'
];

if (in_array($page, $allowed_pages) && file_exists($page)) {
    include $page;
} else {
    echo "<h1>Error</h1>";
    echo "<p>Invalid page request.</p>";
    echo "<p><a href='workaround.php'>Return to Safe Page</a></p>";
}
?> 