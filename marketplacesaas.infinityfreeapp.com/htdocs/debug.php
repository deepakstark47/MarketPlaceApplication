<?php
// Debug script to test database connectivity and table existence

// Include database configuration
require_once 'config/db_config.php';

echo "<h1>MarketPlace Debug Info</h1>";

// Test database connection
try {
    $conn = getDBConnection();
    echo "<p style='color:green'>✓ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    die();
}

// Check if companies table exists and has data
try {
    $companies = getAllCompanies();
    echo "<h2>Companies Table</h2>";
    if (count($companies) > 0) {
        echo "<p style='color:green'>✓ Companies table exists with " . count($companies) . " records</p>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Name</th><th>URL</th></tr>";
        foreach ($companies as $company) {
            echo "<tr>";
            echo "<td>" . $company['company_id'] . "</td>";
            echo "<td>" . $company['company_name'] . "</td>";
            echo "<td>" . $company['company_url'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red'>✗ Companies table exists but has no records</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Companies table error: " . $e->getMessage() . "</p>";
}

// Check product tables
$productTables = [
    1 => 'company_a_products',
    2 => 'company_b_products',
    3 => 'company_c_products'
];

echo "<h2>Product Tables</h2>";

foreach ($productTables as $companyId => $tableName) {
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM $tableName");
        $stmt->execute();
        $result = $stmt->fetch();
        $count = $result['count'];
        
        echo "<p>Table $tableName: ";
        if ($count > 0) {
            echo "<span style='color:green'>✓ Exists with $count products</span>";
            
            // Get sample products
            $stmt = $conn->query("SELECT product_id, name, price FROM $tableName LIMIT 3");
            $products = $stmt->fetchAll();
            
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Name</th><th>Price</th></tr>";
            foreach ($products as $product) {
                echo "<tr>";
                echo "<td>" . $product['product_id'] . "</td>";
                echo "<td>" . $product['name'] . "</td>";
                echo "<td>$" . number_format($product['price'], 2) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<span style='color:orange'>⚠ Exists but has no products</span>";
        }
        echo "</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>✗ Table $tableName error: " . $e->getMessage() . "</p>";
    }
}

// Test getProductById function
echo "<h2>Test getProductById Function</h2>";

// Include common functions
require_once 'includes/functions.php';

function testGetProductById($companyId, $productId) {
    try {
        $product = getProductById($productId, $companyId);
        echo "<p>Company $companyId, Product $productId: ";
        if ($product) {
            echo "<span style='color:green'>✓ Found product: " . $product['name'] . " ($" . number_format($product['price'], 2) . ")</span>";
        } else {
            echo "<span style='color:orange'>⚠ No product found with this ID</span>";
        }
        echo "</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>✗ Error retrieving product: " . $e->getMessage() . "</p>";
    }
}

// Test with each company and product ID 1
testGetProductById(1, 1);
testGetProductById(2, 1);
testGetProductById(3, 1);

echo "<p><a href='index.php'>Back to Home</a></p>";
?> 