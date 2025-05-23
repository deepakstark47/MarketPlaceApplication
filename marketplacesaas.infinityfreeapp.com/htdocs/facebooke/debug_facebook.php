<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database configuration
require_once 'config/db_config.php';

// Start the session
session_start();

echo "<h1>Facebook Products Debug</h1>";

try {
    // Check if table exists
    $conn = getDBConnection();
    $stmt = $conn->query("SHOW TABLES LIKE 'facebook_products'");
    $tableExists = $stmt->rowCount() > 0;
    
    echo "<p>Facebook products table exists: " . ($tableExists ? "Yes" : "No") . "</p>";
    
    if ($tableExists) {
        // Count records in the table
        $stmt = $conn->query("SELECT COUNT(*) as count FROM facebook_products");
        $result = $stmt->fetch();
        echo "<p>Number of Facebook products in the database: " . $result['count'] . "</p>";
        
        // Show table structure
        $stmt = $conn->query("DESCRIBE facebook_products");
        echo "<h3>Table Structure:</h3>";
        echo "<pre>";
        while ($row = $stmt->fetch()) {
            print_r($row);
        }
        echo "</pre>";
    }
    
    // Check for Facebook as a company
    $stmt = $conn->query("SELECT * FROM companies WHERE company_name LIKE '%Facebook%'");
    $facebookCompany = $stmt->fetch();
    
    echo "<p>Facebook as a company in database: " . ($facebookCompany ? "Yes (ID: " . $facebookCompany['company_id'] . ")" : "No") . "</p>";
    
    if ($facebookCompany) {
        echo "<h3>Facebook Company Data:</h3>";
        echo "<pre>";
        print_r($facebookCompany);
        echo "</pre>";
    }
    
    // Show all companies
    $stmt = $conn->query("SELECT company_id, company_name FROM companies ORDER BY company_id");
    echo "<h3>All Companies:</h3>";
    echo "<ul>";
    while ($company = $stmt->fetch()) {
        echo "<li>ID: " . $company['company_id'] . " - " . $company['company_name'] . "</li>";
    }
    echo "</ul>";
    
    // Test Facebook product functions if user is logged in
    if (isset($_SESSION['user_id'])) {
        echo "<h3>Testing Facebook Product Functions:</h3>";
        echo "<p>Logged in user ID: " . $_SESSION['user_id'] . "</p>";
        
        // Include functions file
        require_once 'includes/functions.php';
        
        // Try to get Facebook products for current user
        try {
            $products = getUserFacebookProducts($_SESSION['user_id']);
            echo "<p>getUserFacebookProducts function returned: " . count($products) . " products</p>";
        } catch (Exception $e) {
            echo "<p>Error in getUserFacebookProducts: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p>No user logged in to test user-specific functions</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Database Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?> 