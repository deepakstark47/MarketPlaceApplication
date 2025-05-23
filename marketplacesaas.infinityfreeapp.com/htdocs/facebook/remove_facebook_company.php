<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database configuration
require_once '../config/db_config.php';

echo "<h1>Remove Facebook from Companies Table</h1>";

try {
    $conn = getDBConnection();
    
    // Check if Facebook exists in companies table
    $stmt = $conn->query("SELECT * FROM companies WHERE company_name LIKE '%Facebook%'");
    $facebookCompany = $stmt->fetch();
    
    if ($facebookCompany) {
        echo "<h2>Found Facebook company</h2>";
        echo "<p>Company ID: " . $facebookCompany['company_id'] . "</p>";
        echo "<p>Company Name: " . $facebookCompany['company_name'] . "</p>";
        
        // Delete associated records from various tables
        echo "<h3>Removing Facebook data...</h3>";
        
        // Begin transaction
        $conn->beginTransaction();
        
        try {
            // Delete any product visits
            $stmt = $conn->prepare("DELETE FROM product_visits WHERE company_id = ?");
            $stmt->execute([$facebookCompany['company_id']]);
            echo "<p>Removed product visits</p>";
            
            // Delete any reviews
            $stmt = $conn->prepare("DELETE FROM reviews WHERE company_id = ?");
            $stmt->execute([$facebookCompany['company_id']]);
            echo "<p>Removed reviews</p>";
            
            // Delete the company
            $stmt = $conn->prepare("DELETE FROM companies WHERE company_id = ?");
            $stmt->execute([$facebookCompany['company_id']]);
            echo "<p>Removed Facebook company</p>";
            
            // Commit transaction
            $conn->commit();
            echo "<h3 style='color: green;'>Successfully removed Facebook company and related data</h3>";
        } catch (Exception $e) {
            $conn->rollBack();
            echo "<h3 style='color: red;'>Error: Failed to remove Facebook data</h3>";
            echo "<p>" . $e->getMessage() . "</p>";
        }
    } else {
        echo "<h2>No Facebook company found in database</h2>";
    }
    
    // Show all companies after operation
    $stmt = $conn->query("SELECT company_id, company_name FROM companies ORDER BY company_id");
    echo "<h3>Current Companies:</h3>";
    echo "<ul>";
    while ($company = $stmt->fetch()) {
        echo "<li>ID: " . $company['company_id'] . " - " . $company['company_name'] . "</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<h2>Database Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}

echo "<p><a href='facebook_products.php'>Go to Facebook Products Page</a></p>";
?> 