<?php
/**
 * User Page Test Script
 * Tests database connectivity and functionality of user pages
 */

// Include necessary files
require_once '../db_config.php';
require_once '../product_service.php';
require_once '../user_service.php';

// Get user service instance
$userService = new UserService();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Test database connection
function testDatabaseConnection() {
    try {
        $db = getDBConnection();
        echo "<p class='success'>✓ Database connection successful</p>";
        return $db;
    } catch (Exception $e) {
        echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
        return null;
    }
}

// Test company ID function
function testCompanyId() {
    try {
        $companyId = getCompanyId();
        echo "<p class='success'>✓ Company ID function returned: " . $companyId . "</p>";
    } catch (Exception $e) {
        echo "<p class='error'>✗ Company ID function failed: " . $e->getMessage() . "</p>";
    }
}

// Test tables existence
function testTablesExistence($db) {
    if (!$db) return;
    
    $tables = ['users', 'reviews', 'product_visits', 'user_activity', 'company_a_products'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$table]);
            if ($stmt->rowCount() > 0) {
                echo "<p class='success'>✓ Table '{$table}' exists</p>";
            } else {
                echo "<p class='error'>✗ Table '{$table}' does not exist</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='error'>✗ Error checking table '{$table}': " . $e->getMessage() . "</p>";
        }
    }
}

// Test reviews query
function testReviewsQuery($db, $userId = null) {
    if (!$db) return;
    
    try {
        $company_id = 1; // Company A
        
        // If no user ID provided, just test the query structure
        if (!$userId) {
            $stmt = $db->prepare("
                EXPLAIN SELECT r.*, 
                       (SELECT name FROM company_a_products WHERE product_id = r.product_id) AS product_name
                FROM reviews r
                WHERE r.user_id = ? AND r.company_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([1, $company_id]);
            echo "<p class='success'>✓ Reviews query syntax is valid</p>";
        } else {
            // Test with actual user ID
            $stmt = $db->prepare("
                SELECT r.*, 
                       (SELECT name FROM company_a_products WHERE product_id = r.product_id) AS product_name
                FROM reviews r
                WHERE r.user_id = ? AND r.company_id = ?
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([$userId, $company_id]);
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<p class='success'>✓ Reviews query executed successfully</p>";
            echo "<p>Found " . count($reviews) . " reviews for user ID " . $userId . "</p>";
            
            // Display review data if available
            if (count($reviews) > 0) {
                echo "<table border='1' cellpadding='5'>
                        <tr>
                            <th>Review ID</th>
                            <th>Product Name</th>
                            <th>Rating</th>
                            <th>Review Text</th>
                            <th>Created At</th>
                        </tr>";
                
                foreach ($reviews as $review) {
                    echo "<tr>
                            <td>{$review['review_id']}</td>
                            <td>{$review['product_name']}</td>
                            <td>{$review['rating']}</td>
                            <td>" . substr($review['review_text'], 0, 50) . "...</td>
                            <td>{$review['created_at']}</td>
                          </tr>";
                }
                
                echo "</table>";
            }
        }
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Reviews query failed: " . $e->getMessage() . "</p>";
    }
}

// Test visits query
function testVisitsQuery($db, $userId = null) {
    if (!$db) return;
    
    try {
        $company_id = 1; // Company A
        
        // If no user ID provided, just test the query structure
        if (!$userId) {
            $stmt = $db->prepare("
                EXPLAIN SELECT 
                    pv.visit_id,
                    pv.visit_date,
                    pv.product_id,
                    (SELECT name FROM company_a_products WHERE product_id = pv.product_id) AS product_name
                FROM product_visits pv
                WHERE pv.user_id = ? AND pv.company_id = ?
                ORDER BY pv.visit_date DESC
            ");
            $stmt->execute([1, $company_id]);
            echo "<p class='success'>✓ Visits query syntax is valid</p>";
        } else {
            // Test with actual user ID
            $stmt = $db->prepare("
                SELECT 
                    pv.visit_id,
                    pv.visit_date,
                    pv.product_id,
                    (SELECT name FROM company_a_products WHERE product_id = pv.product_id) AS product_name
                FROM product_visits pv
                WHERE pv.user_id = ? AND pv.company_id = ?
                ORDER BY pv.visit_date DESC
            ");
            $stmt->execute([$userId, $company_id]);
            $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<p class='success'>✓ Visits query executed successfully</p>";
            echo "<p>Found " . count($visits) . " visits for user ID " . $userId . "</p>";
            
            // Display visit data if available
            if (count($visits) > 0) {
                echo "<table border='1' cellpadding='5'>
                        <tr>
                            <th>Visit ID</th>
                            <th>Product Name</th>
                            <th>Visit Date</th>
                        </tr>";
                
                foreach ($visits as $visit) {
                    echo "<tr>
                            <td>{$visit['visit_id']}</td>
                            <td>{$visit['product_name']}</td>
                            <td>{$visit['visit_date']}</td>
                          </tr>";
                }
                
                echo "</table>";
            }
        }
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Visits query failed: " . $e->getMessage() . "</p>";
    }
}

// Test activity query
function testActivityQuery($db, $userId = null) {
    if (!$db) return;
    
    try {
        $company_id = 1; // Company A
        
        // If no user ID provided, just test the query structure
        if (!$userId) {
            $stmt = $db->prepare("
                EXPLAIN SELECT page_url, visit_time
                FROM user_activity
                WHERE user_id = ? AND company_id = ?
                ORDER BY visit_time DESC
            ");
            $stmt->execute([1, $company_id]);
            echo "<p class='success'>✓ Activity query syntax is valid</p>";
        } else {
            // Test with actual user ID
            $stmt = $db->prepare("
                SELECT page_url, visit_time
                FROM user_activity
                WHERE user_id = ? AND company_id = ?
                ORDER BY visit_time DESC
            ");
            $stmt->execute([$userId, $company_id]);
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<p class='success'>✓ Activity query executed successfully</p>";
            echo "<p>Found " . count($activities) . " activity records for user ID " . $userId . "</p>";
            
            // Display activity data if available
            if (count($activities) > 0) {
                echo "<table border='1' cellpadding='5'>
                        <tr>
                            <th>Page URL</th>
                            <th>Visit Time</th>
                        </tr>";
                
                foreach ($activities as $activity) {
                    echo "<tr>
                            <td>{$activity['page_url']}</td>
                            <td>{$activity['visit_time']}</td>
                          </tr>";
                }
                
                echo "</table>";
            }
        }
    } catch (PDOException $e) {
        echo "<p class='error'>✗ Activity query failed: " . $e->getMessage() . "</p>";
    }
}

// Check if we can get user info
function testUserQuery($db) {
    if (!$db) return;
    
    try {
        $stmt = $db->prepare("SELECT * FROM users LIMIT 1");
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "<p class='success'>✓ User query successful. Test user found: " . $user['username'] . " (ID: " . $user['user_id'] . ")</p>";
            return $user['user_id'];
        } else {
            echo "<p class='warning'>⚠ User query successful but no users found in database</p>";
            return null;
        }
    } catch (PDOException $e) {
        echo "<p class='error'>✗ User query failed: " . $e->getMessage() . "</p>";
        return null;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page Functionality Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .warning {
            color: orange;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #f2f2f2;
        }
        .test-section {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>User Page Functionality Test</h1>
    
    <div class="test-section">
        <h2>1. Database Connection Test</h2>
        <?php $db = testDatabaseConnection(); ?>
    </div>
    
    <div class="test-section">
        <h2>2. Company ID Function Test</h2>
        <?php testCompanyId(); ?>
    </div>
    
    <div class="test-section">
        <h2>3. Database Tables Test</h2>
        <?php testTablesExistence($db); ?>
    </div>
    
    <div class="test-section">
        <h2>4. User Query Test</h2>
        <?php $testUserId = testUserQuery($db); ?>
    </div>
    
    <div class="test-section">
        <h2>5. Reviews Query Test</h2>
        <?php 
        // First test the query syntax
        testReviewsQuery($db);
        
        // Then test with a real user if we have one
        if ($testUserId) {
            echo "<h3>Testing with user ID: $testUserId</h3>";
            testReviewsQuery($db, $testUserId);
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>6. Visits Query Test</h2>
        <?php 
        // First test the query syntax
        testVisitsQuery($db);
        
        // Then test with a real user if we have one
        if ($testUserId) {
            echo "<h3>Testing with user ID: $testUserId</h3>";
            testVisitsQuery($db, $testUserId);
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>7. Activity Query Test</h2>
        <?php 
        // First test the query syntax
        testActivityQuery($db);
        
        // Then test with a real user if we have one
        if ($testUserId) {
            echo "<h3>Testing with user ID: $testUserId</h3>";
            testActivityQuery($db, $testUserId);
        }
        ?>
    </div>
</body>
</html> 