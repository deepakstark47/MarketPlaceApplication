<?php
/**
 * Test Data Generator
 * 
 * This script adds sample data to the database for testing user tracking functionality
 */

// Include necessary files
require_once 'db_config.php';
require_once 'config/site_config.php';

// Configuration
$company_id = getCompanyId(); // Should be 2 for CompanyB
$num_users = 5; // How many test users to use
$num_products_per_company = 10; // How many products to use for each company
$num_visits_per_user = 15; // How many product visits to create per user
$num_reviews_per_user = 5; // How many reviews to create per user
$num_activities_per_user = 20; // How many page activities to create per user

// Get database connection
$db = getDBConnection();

// Helper to get a random user
function getRandomUser($db, $limit) {
    $stmt = $db->prepare("SELECT user_id FROM users ORDER BY RAND() LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Helper to get company products
function getCompanyProducts($db, $company_id, $limit) {
    $table = 'company_a_products';
    if ($company_id == 2) {
        $table = 'company_b_products';
    } elseif ($company_id == 3) {
        $table = 'company_c_products';
    }
    
    $stmt = $db->prepare("SELECT product_id FROM $table ORDER BY RAND() LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Helper to generate a random page URL
function getRandomPageUrl() {
    $pages = [
        '/index.php',
        '/products.php',
        '/about.php',
        '/contact.php',
        '/services.php',
        '/products/product.php?id=1',
        '/products/product.php?id=2',
        '/products/product.php?id=3',
        '/products/category.php?cat=software',
        '/products/category.php?cat=mobile',
        '/products/category.php?cat=cloud',
        '/products/category.php?cat=ai',
        '/products/search.php?q=software',
        '/blog/index.php',
        '/blog/post.php?id=1'
    ];
    
    return $pages[array_rand($pages)];
}

// Helper to generate a random review text
function getRandomReviewText() {
    $reviews = [
        "Great product, exactly what I needed for my business.",
        "This software has saved me hours of work each week. Highly recommended!",
        "Excellent quality and support team is very responsive.",
        "Good product overall, but could use some improvements in the user interface.",
        "I've been using this for months and it's been reliable and efficient.",
        "Very intuitive design. Easy to learn and use effectively.",
        "The pricing is fair for the value this provides to our team.",
        "We've tried several similar products and this one stands out as the best.",
        "Meets all our requirements and the documentation is comprehensive.",
        "Powerful features and excellent scalability for growing businesses."
    ];
    
    return $reviews[array_rand($reviews)];
}

// Function to add test product visits
function addTestProductVisits($db, $users, $products, $company_id, $num_visits_per_user) {
    try {
        $db->beginTransaction();
        
        // Prepare statement
        $stmt = $db->prepare("
            INSERT INTO product_visits (user_id, product_id, company_id, visit_date) 
            VALUES (?, ?, ?, DATE_SUB(NOW(), INTERVAL ? HOUR))
        ");
        
        $count = 0;
        foreach ($users as $user_id) {
            // Each user visits multiple products
            for ($i = 0; $i < $num_visits_per_user; $i++) {
                $product_id = $products[array_rand($products)];
                $hours_ago = rand(1, 720); // Random time within last 30 days
                
                $stmt->execute([$user_id, $product_id, $company_id, $hours_ago]);
                $count++;
            }
        }
        
        $db->commit();
        return $count;
    } catch (PDOException $e) {
        $db->rollBack();
        throw $e;
    }
}

// Function to add test reviews
function addTestReviews($db, $users, $products, $company_id, $num_reviews_per_user) {
    try {
        $db->beginTransaction();
        
        // Prepare statement
        $stmt = $db->prepare("
            INSERT INTO reviews (user_id, product_id, company_id, rating, review_text, created_at) 
            VALUES (?, ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL ? HOUR))
        ");
        
        $count = 0;
        foreach ($users as $user_id) {
            // Shuffle products to avoid duplicates
            $shuffled_products = $products;
            shuffle($shuffled_products);
            $user_products = array_slice($shuffled_products, 0, min($num_reviews_per_user, count($shuffled_products)));
            
            // Each user reviews several products
            foreach ($user_products as $product_id) {
                $rating = rand(3, 5); // Random rating between 3-5
                $review_text = getRandomReviewText();
                $hours_ago = rand(1, 720); // Random time within last 30 days
                
                $stmt->execute([$user_id, $product_id, $company_id, $rating, $review_text, $hours_ago]);
                $count++;
            }
        }
        
        $db->commit();
        return $count;
    } catch (PDOException $e) {
        $db->rollBack();
        throw $e;
    }
}

// Function to add test user activity
function addTestUserActivity($db, $users, $company_id, $num_activities_per_user) {
    try {
        $db->beginTransaction();
        
        // Prepare statement
        $stmt = $db->prepare("
            INSERT INTO user_activity (user_id, company_id, page_url, visit_time) 
            VALUES (?, ?, ?, DATE_SUB(NOW(), INTERVAL ? HOUR))
        ");
        
        $count = 0;
        foreach ($users as $user_id) {
            // Each user has multiple page activities
            for ($i = 0; $i < $num_activities_per_user; $i++) {
                $page_url = getRandomPageUrl();
                $hours_ago = rand(1, 720); // Random time within last 30 days
                
                $stmt->execute([$user_id, $company_id, $page_url, $hours_ago]);
                $count++;
            }
        }
        
        $db->commit();
        return $count;
    } catch (PDOException $e) {
        $db->rollBack();
        throw $e;
    }
}

// Main execution
try {
    // Get random users
    $users = getRandomUser($db, $num_users);
    if (empty($users)) {
        die("No users found in the database. Please make sure users are created first.");
    }
    
    // Get random products for this company
    $products = getCompanyProducts($db, $company_id, $num_products_per_company);
    if (empty($products)) {
        die("No products found for company ID $company_id. Please make sure products are created first.");
    }
    
    // Add test data
    $visit_count = addTestProductVisits($db, $users, $products, $company_id, $num_visits_per_user);
    $review_count = addTestReviews($db, $users, $products, $company_id, $num_reviews_per_user);
    $activity_count = addTestUserActivity($db, $users, $company_id, $num_activities_per_user);
    
    // Output results
    echo "<h1>Test Data Generation Complete</h1>";
    echo "<p>Company ID: $company_id</p>";
    echo "<p>Users: " . implode(', ', $users) . "</p>";
    echo "<p>Added $visit_count product visits</p>";
    echo "<p>Added $review_count product reviews</p>";
    echo "<p>Added $activity_count page activities</p>";
    
    echo "<p><a href='user/user_test.php'>Run Tests</a> | <a href='user/my_reviews.php'>View My Reviews</a></p>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?> 