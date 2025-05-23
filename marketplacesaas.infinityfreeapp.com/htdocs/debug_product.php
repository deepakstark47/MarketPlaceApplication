<?php
// Debug script to test product details view

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get parameters from URL
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 1;
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 1;

echo "<h1>Product Details Debug View</h1>";
echo "<p>Testing Company ID: $companyId, Product ID: $productId</p>";

// Show product table name
try {
    $tableName = getProductTableForCompany($companyId);
    echo "<p>Table name: <code>$tableName</code></p>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error getting table name: " . $e->getMessage() . "</p>";
}

// Get company info
$company = getCompanyInfo($companyId);
if ($company) {
    echo "<h2>Company Info</h2>";
    echo "<pre>" . print_r($company, true) . "</pre>";
} else {
    echo "<p style='color:red'>Company not found with ID: $companyId</p>";
}

// Test getProductById function directly
echo "<h2>Product Details</h2>";

// Step 1: Get the database connection
$conn = getDBConnection();

// Step 2: Get the appropriate table name
$productTable = getProductTableForCompany($companyId);

// Step 3: Try a simple query first
try {
    echo "<h3>Simple Query Test</h3>";
    $stmt = $conn->prepare("SELECT * FROM $productTable WHERE product_id = ?");
    $stmt->execute([$productId]);
    $simpleProduct = $stmt->fetch();
    
    if ($simpleProduct) {
        echo "<p style='color:green'>✓ Basic product query successful</p>";
        echo "<pre>" . print_r($simpleProduct, true) . "</pre>";
    } else {
        echo "<p style='color:red'>No product found with ID $productId in table $productTable</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error with simple query: " . $e->getMessage() . "</p>";
}

// Step 4: Try the full query
try {
    echo "<h3>Full Query Test</h3>";
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            c.company_url,
            AVG(r.rating) as average_rating,
            COUNT(r.review_id) as review_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        WHERE p.product_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id, c.company_url
    ";
    
    echo "<p>Query: <code>" . htmlspecialchars($query) . "</code></p>";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$companyId, $companyId, $productId]);
    $fullProduct = $stmt->fetch();
    
    if ($fullProduct) {
        echo "<p style='color:green'>✓ Full product query successful</p>";
        echo "<pre>" . print_r($fullProduct, true) . "</pre>";
    } else {
        echo "<p style='color:red'>No product found with full query</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error with full query: " . $e->getMessage() . "</p>";
}

// Step 5: Test the actual function
try {
    echo "<h3>Function Test</h3>";
    $product = getProductById($productId, $companyId);
    
    if ($product) {
        echo "<p style='color:green'>✓ getProductById function successful</p>";
        echo "<pre>" . print_r($product, true) . "</pre>";
    } else {
        echo "<p style='color:red'>getProductById function returned no result</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error with getProductById function: " . $e->getMessage() . "</p>";
}

// Link to actual product page
echo "<p><a href='product_details.php?company_id=$companyId&product_id=$productId'>View actual product page</a></p>";

// Navigation to test other products
echo "<h3>Test Other Products</h3>";
echo "<form method='get'>";
echo "Company ID: <select name='company_id'>";
for ($i = 1; $i <= 3; $i++) {
    $selected = ($i == $companyId) ? 'selected' : '';
    echo "<option value='$i' $selected>Company $i</option>";
}
echo "</select> ";
echo "Product ID: <input type='number' name='product_id' value='$productId' min='1' max='20'> ";
echo "<button type='submit'>Test</button>";
echo "</form>";

echo "<p><a href='index.php'>Back to Home</a></p>";
?> 