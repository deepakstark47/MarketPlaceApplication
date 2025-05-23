<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_config.php';
require_once 'product_service.php';

echo "<h1>Debugging Database Connection</h1>";

// Test database connection
try {
    $conn = getDBConnection();
    echo "<p>Database connection successful</p>";
    
    // Get company ID
    $companyId = getCompanyId();
    echo "<p>Company ID: " . $companyId . "</p>";
    
    // Test direct database query for most visited products
    echo "<h2>Direct Query - Most Visited Products:</h2>";
    $stmt = $conn->prepare("
        SELECT p.*, COUNT(v.product_id) as visit_count
        FROM company_b_products p
        LEFT JOIN product_visits v ON p.product_id = v.product_id AND v.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at
        ORDER BY visit_count DESC
        LIMIT 5
    ");
    $stmt->execute([$companyId]);
    $directResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($directResults);
    echo "</pre>";
    
    // Test direct database query for top rated products
    echo "<h2>Direct Query - Top Rated Products:</h2>";
    $stmt = $conn->prepare("
        SELECT p.*, AVG(r.rating) as average_rating, COUNT(r.review_id) as review_count
        FROM company_b_products p
        JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at
        HAVING COUNT(r.review_id) > 0
        ORDER BY average_rating DESC, review_count DESC
        LIMIT 5
    ");
    $stmt->execute([$companyId]);
    $directTopRated = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($directTopRated);
    echo "</pre>";
    
    // Test the ProductService methods
    echo "<h2>ProductService - Most Visited Products:</h2>";
    $productService = new ProductService();
    $mostVisited = $productService->getMostVisitedProducts(5);
    
    echo "<pre>";
    print_r($mostVisited);
    echo "</pre>";
    
    echo "<h2>ProductService - Top Rated Products:</h2>";
    $topRated = $productService->getTopRatedProducts(5);
    
    echo "<pre>";
    print_r($topRated);
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "<p>Database error: " . $e->getMessage() . "</p>";
}
?> 