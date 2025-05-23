<?php
/**
 * Common functions for the Enterprise Marketplace
 * FIXED VERSION - removed duplicate getAllCompanies function
 */

// Track user visit to a product
function trackProductVisit($userId, $productId, $companyId) {
    try {
    $conn = getDBConnection();
    
    // If user is logged in, record the visit
    if ($userId) {
        $stmt = $conn->prepare("
            INSERT INTO product_visits (user_id, product_id, company_id) 
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$userId, $productId, $companyId]);
    }
    
    // If user is not logged in, still record the visit but without user_id
    $stmt = $conn->prepare("
        INSERT INTO product_visits (product_id, company_id) 
        VALUES (?, ?)
    ");
    return $stmt->execute([$productId, $companyId]);
    } catch (PDOException $e) {
        error_log("Error tracking product visit: " . $e->getMessage());
        return false;
    }
}

// Track user activity
function trackUserActivity($userId, $companyId, $pageUrl) {
    if (!$userId) return false; // Only track for logged in users
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        INSERT INTO user_activity (user_id, company_id, page_url) 
        VALUES (?, ?, ?)
    ");
    return $stmt->execute([$userId, $companyId, $pageUrl]);
}

// Get top rated products across all companies
function getTopProducts($limit = 5) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN reviews r ON p.product_id = r.product_id AND p.company_id = r.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        HAVING COUNT(DISTINCT r.review_id) > 0
        ORDER BY average_rating DESC, review_count DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get top visited products across all companies
function getTopVisitedProducts($limit = 5) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            COUNT(pv.visit_id) as visit_count
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN product_visits pv ON p.product_id = pv.product_id AND p.company_id = pv.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        ORDER BY visit_count DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get newest products across all companies
function getNewestProducts($limit = 5) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        ORDER BY p.created_at DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get fastest growing (trending) products across all companies - most visits in last 30 days
function getFastestGrowingProducts($limit = 5) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            COUNT(pv.visit_id) as total_visits,
            COUNT(CASE WHEN pv.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN pv.visit_id END) as recent_visits,
            (COUNT(CASE WHEN pv.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN pv.visit_id END) / 
             GREATEST(COUNT(CASE WHEN pv.visit_date < DATE_SUB(NOW(), INTERVAL 30 DAY) 
                            AND pv.visit_date IS NOT NULL THEN pv.visit_id END), 1)) * 100 as growth_percentage
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN product_visits pv ON p.product_id = pv.product_id AND p.company_id = pv.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        HAVING recent_visits > 0
        ORDER BY recent_visits DESC, growth_percentage DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get most recommended products across all companies (combination of ratings and visits)
function getMostRecommendedProducts($limit = 5) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            COUNT(DISTINCT r.review_id) as review_count,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT pv.visit_id) as total_visits,
            COUNT(DISTINCT CASE WHEN pv.visit_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN pv.visit_id END) as recent_visits,
            (COALESCE(AVG(r.rating), 0) * 15) + 
            (COUNT(DISTINCT r.review_id) * 5) + 
            (COUNT(DISTINCT pv.visit_id) * 0.5) as recommendation_score
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN reviews r ON p.product_id = r.product_id AND p.company_id = r.company_id
        LEFT JOIN product_visits pv ON p.product_id = pv.product_id AND p.company_id = pv.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        HAVING review_count > 0 OR total_visits > 0
        ORDER BY recommendation_score DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get top products for a specific company
function getTopProductsByCompany($companyId, $limit = 5) {
    $conn = getDBConnection();
    
    // Determine which product table to use
    $productTable = getProductTableForCompany($companyId);
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id
        HAVING COUNT(DISTINCT r.review_id) > 0
        ORDER BY average_rating DESC, review_count DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$companyId, $companyId, $limit]);
    return $stmt->fetchAll();
}

// Get most visited products for a specific company
function getMostVisitedProductsByCompany($companyId, $limit = 5) {
    $conn = getDBConnection();
    
    // Determine which product table to use
    $productTable = getProductTableForCompany($companyId);
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            COUNT(pv.visit_id) as visit_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN product_visits pv ON p.product_id = pv.product_id AND pv.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id
        ORDER BY visit_count DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$companyId, $companyId, $limit]);
    return $stmt->fetchAll();
}

// Get product details by ID and company
function getProductById($productId, $companyId) {
    $conn = getDBConnection();
    
    // Determine which product table to use
    $productTable = getProductTableForCompany($companyId);
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            c.company_url,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        WHERE p.product_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id, c.company_url
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$companyId, $companyId, $productId]);
    return $stmt->fetch();
}

// Get all products from a specific company
function getProductsByCompany($companyId) {
    $conn = getDBConnection();
    
    // Determine which product table to use
    $productTable = getProductTableForCompany($companyId);
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id
        ORDER BY p.name
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$companyId, $companyId]);
    return $stmt->fetchAll();
}

// Get all products across all companies
function getAllProducts() {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN reviews r ON p.product_id = r.product_id AND p.company_id = r.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        ORDER BY p.name
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get all unique categories across all companies
function getAllCategories() {
    $conn = getDBConnection();
    
    $query = "
        SELECT DISTINCT category 
        FROM (
            SELECT category FROM company_a_products WHERE category IS NOT NULL AND category != ''
            UNION 
            SELECT category FROM company_b_products WHERE category IS NOT NULL AND category != ''
            UNION
            SELECT category FROM company_c_products WHERE category IS NOT NULL AND category != ''
        ) categories
        ORDER BY category
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Get all products filtered by company, category, and sorted
function getFilteredProducts($companyId = null, $category = null, $sortBy = 'name', $sortDir = 'asc') {
    $conn = getDBConnection();
    
    $params = [];
    $whereClause = [];
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count,
            COUNT(DISTINCT pv.visit_id) as visit_count
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN reviews r ON p.product_id = r.product_id AND p.company_id = r.company_id
        LEFT JOIN product_visits pv ON p.product_id = pv.product_id AND p.company_id = pv.company_id
    ";
    
    // Add company filter if specified
    if ($companyId) {
        $whereClause[] = "p.company_id = ?";
        $params[] = $companyId;
    }
    
    // Add category filter if specified
    if ($category) {
        $whereClause[] = "p.category = ?";
        $params[] = $category;
    }
    
    // Add WHERE clause if we have conditions
    if (!empty($whereClause)) {
        $query .= " WHERE " . implode(" AND ", $whereClause);
    }
    
    // Add GROUP BY
    $query .= " GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id";
    
    // Add ORDER BY based on sorting parameters
    switch ($sortBy) {
        case 'name':
            $query .= " ORDER BY p.name " . ($sortDir === 'desc' ? 'DESC' : 'ASC');
            break;
        case 'price':
            $query .= " ORDER BY p.price " . ($sortDir === 'desc' ? 'DESC' : 'ASC');
            break;
        case 'rating':
            $query .= " ORDER BY average_rating " . ($sortDir === 'desc' ? 'DESC' : 'ASC');
            break;
        case 'visits':
            $query .= " ORDER BY visit_count " . ($sortDir === 'desc' ? 'DESC' : 'ASC');
            break;
        case 'newest':
            $query .= " ORDER BY p.created_at " . ($sortDir === 'desc' ? 'DESC' : 'ASC');
            break;
        default:
            $query .= " ORDER BY p.name ASC";
    }
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Add a review for a product
function addReview($userId, $productId, $companyId, $rating, $reviewText) {
    $conn = getDBConnection();
    
    // Check if the user has already reviewed this product
    $checkStmt = $conn->prepare("
        SELECT review_id FROM reviews 
        WHERE user_id = ? AND product_id = ? AND company_id = ?
    ");
    $checkStmt->execute([$userId, $productId, $companyId]);
    $existingReview = $checkStmt->fetch();
    
    // If the user has already reviewed this product, update the review
    if ($existingReview) {
        $stmt = $conn->prepare("
            UPDATE reviews 
            SET rating = ?, review_text = ?, updated_at = NOW() 
            WHERE review_id = ?
        ");
        return $stmt->execute([$rating, $reviewText, $existingReview['review_id']]);
    }
    
    // Otherwise, insert a new review
    $stmt = $conn->prepare("
        INSERT INTO reviews (user_id, product_id, company_id, rating, review_text) 
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $productId, $companyId, $rating, $reviewText]);
}

// Get reviews for a product
function getProductReviews($productId, $companyId) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            r.*,
            u.username,
            u.first_name,
            u.last_name
        FROM reviews r
        INNER JOIN users u ON r.user_id = u.user_id
        WHERE r.product_id = ? AND r.company_id = ?
        ORDER BY r.created_at DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$productId, $companyId]);
    return $stmt->fetchAll();
}

// Get a user's visit history (products they've viewed)
function getUserVisitHistory($userId) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            pv.visit_id,
            pv.visit_date,
            pv.company_id,
            c.company_name,
            pv.product_id,
            CASE 
                WHEN pv.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = pv.product_id)
                WHEN pv.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = pv.product_id)
                WHEN pv.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = pv.product_id)
            END as product_name
        FROM product_visits pv
        INNER JOIN companies c ON pv.company_id = c.company_id
        WHERE pv.user_id = ?
        ORDER BY pv.visit_date DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Get a user's reviews
function getUserReviews($userId) {
    $conn = getDBConnection();
    
    $query = "
        SELECT 
            r.*,
            c.company_name,
            CASE 
                WHEN r.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = r.product_id)
                WHEN r.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = r.product_id)
                WHEN r.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = r.product_id)
            END as product_name
        FROM reviews r
        INNER JOIN companies c ON r.company_id = c.company_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Search products across all companies
function searchProducts($searchTerm) {
    $conn = getDBConnection();
    $searchTerm = '%' . $searchTerm . '%';
    
    $query = "
        SELECT 
            p.*, 
            c.company_name,
            c.company_id,
            AVG(r.rating) as average_rating,
            COUNT(DISTINCT r.review_id) as review_count
        FROM (
            SELECT product_id, name, description, price, image_url, category, created_at, 1 as company_id FROM company_a_products
            WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 2 as company_id FROM company_b_products
            WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
            UNION ALL
            SELECT product_id, name, description, price, image_url, category, created_at, 3 as company_id FROM company_c_products
            WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
        ) p
        INNER JOIN companies c ON p.company_id = c.company_id
        LEFT JOIN reviews r ON p.product_id = r.product_id AND p.company_id = r.company_id
        GROUP BY p.product_id, p.company_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, c.company_name, c.company_id
        ORDER BY p.name
    ";
    
    $stmt = $conn->prepare($query);
    $params = array_fill(0, 9, $searchTerm); // 9 placeholders (3 for each company table)
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get a user by ID
function getUserById($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Update user profile
function updateUserProfile($userId, $firstName, $lastName, $email, $homeAddress, $homePhone, $cellPhone) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        UPDATE users 
        SET first_name = ?, last_name = ?, email = ?, home_address = ?, home_phone = ?, cell_phone = ?
        WHERE user_id = ?
    ");
    return $stmt->execute([$firstName, $lastName, $email, $homeAddress, $homePhone, $cellPhone, $userId]);
}

// Change user password
function changeUserPassword($userId, $newPasswordHash) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        UPDATE users 
        SET password_hash = ?
        WHERE user_id = ?
    ");
    return $stmt->execute([$newPasswordHash, $userId]);
}

// Facebook Products Functions

// Helper function to ensure category exists (used to replace trigger functionality)
function ensureFacebookCategoryExists($category) {
    if ($category === null || $category === '') {
        return true; // No category to check
    }
    
    try {
        $conn = getDBConnection();
        
        // Check if category exists
        $catStmt = $conn->prepare("SELECT 1 FROM facebook_product_categories WHERE category_name = ?");
        $catStmt->execute([$category]);
        
        // If category doesn't exist, add it
        if ($catStmt->rowCount() === 0) {
            $addCatStmt = $conn->prepare("INSERT INTO facebook_product_categories (category_name) VALUES (?)");
            return $addCatStmt->execute([$category]);
        }
        
        return true; // Category already exists
    } catch (PDOException $e) {
        error_log("Error ensuring Facebook category exists: " . $e->getMessage());
        return false;
    }
}

// Add a new Facebook product
function addFacebookProduct($userId, $productUrl, $imageUrl, $productTitle, $productDescription, $price = null, $condition = null, $category = null) {
    try {
        $conn = getDBConnection();
        
        // Handle category insertion (previously done by trigger)
        ensureFacebookCategoryExists($category);
        
        // Now insert the product
        $stmt = $conn->prepare("
            INSERT INTO facebook_products 
            (user_id, product_url, image_url, product_title, product_description, price, product_condition, category) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$userId, $productUrl, $imageUrl, $productTitle, $productDescription, $price, $condition, $category]);
    } catch (PDOException $e) {
        error_log("Error adding Facebook product: " . $e->getMessage());
        return false;
    }
}

// Get all Facebook products for a specific user
function getUserFacebookProducts($userId) {
    try {
    $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT fp.*, 
                  (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                  (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating
            FROM facebook_products fp
        WHERE user_id = ?
        ORDER BY created_at DESC
        ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting user's Facebook products: " . $e->getMessage());
        return [];
    }
}

// Get a specific Facebook product by ID
function getFacebookProductById($fbProductId) {
    try {
    $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT fp.*, 
                  u.username,
                  (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                  (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating
            FROM facebook_products fp
            JOIN users u ON fp.user_id = u.user_id
        WHERE fb_product_id = ?
        ");
    $stmt->execute([$fbProductId]);
    return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting Facebook product by ID: " . $e->getMessage());
        return null;
    }
}

// Update an existing Facebook product
function updateFacebookProduct($fbProductId, $productUrl, $imageUrl, $productTitle, $productDescription, $price = null, $condition = null, $category = null) {
    try {
        $conn = getDBConnection();
        
        // Handle category insertion (previously done by trigger)
        ensureFacebookCategoryExists($category);
        
        // Update the product
        $stmt = $conn->prepare("
            UPDATE facebook_products 
            SET product_url = ?, 
                image_url = ?, 
                product_title = ?, 
                product_description = ?,
                price = ?,
                product_condition = ?,
                category = ?,
                is_new_to_marketplace = FALSE
            WHERE fb_product_id = ?
        ");
        return $stmt->execute([$productUrl, $imageUrl, $productTitle, $productDescription, $price, $condition, $category, $fbProductId]);
    } catch (PDOException $e) {
        error_log("Error updating Facebook product: " . $e->getMessage());
        return false;
    }
}

// Delete a Facebook product
function deleteFacebookProduct($fbProductId, $userId) {
    try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        DELETE FROM facebook_products 
        WHERE fb_product_id = ? AND user_id = ?
    ");
    return $stmt->execute([$fbProductId, $userId]);
    } catch (PDOException $e) {
        error_log("Error deleting Facebook product: " . $e->getMessage());
        return false;
    }
}

// Get all Facebook products
function getAllFacebookProducts($sortBy = 'newest', $category = null) {
    try {
        $conn = getDBConnection();
        
        $whereClause = "";
        $params = [];
        
        if ($category) {
            $whereClause = "WHERE fp.category = ?";
            $params[] = $category;
        }
        
        $orderClause = "ORDER BY fp.created_at DESC"; // Default to newest first
        
        if ($sortBy === 'name_asc') {
            $orderClause = "ORDER BY fp.product_title ASC";
        } elseif ($sortBy === 'name_desc') {
            $orderClause = "ORDER BY fp.product_title DESC";
        } elseif ($sortBy === 'price_asc') {
            $orderClause = "ORDER BY fp.price ASC";
        } elseif ($sortBy === 'price_desc') {
            $orderClause = "ORDER BY fp.price DESC";
        } elseif ($sortBy === 'oldest') {
            $orderClause = "ORDER BY fp.created_at ASC";
        }
        
        $stmt = $conn->prepare("
            SELECT fp.*, 
                  u.username,
                  (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                  (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating
            FROM facebook_products fp
            JOIN users u ON fp.user_id = u.user_id
            $whereClause
            $orderClause
        ");
        
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting all Facebook products: " . $e->getMessage());
        return [];
    }
}

// Get Facebook product categories
function getFacebookProductCategories() {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT * FROM facebook_product_categories
            ORDER BY category_name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting Facebook product categories: " . $e->getMessage());
        return [];
    }
}

// Add Facebook product review
function addFacebookProductReview($fbProductId, $userId, $rating, $reviewText) {
    try {
        $conn = getDBConnection();
        
        // Check if user already reviewed this product
        $checkStmt = $conn->prepare("
            SELECT review_id FROM facebook_product_reviews
            WHERE fb_product_id = ? AND user_id = ?
        ");
        $checkStmt->execute([$fbProductId, $userId]);
        $existingReview = $checkStmt->fetch();
        
        if ($existingReview) {
            // Update existing review
            $stmt = $conn->prepare("
                UPDATE facebook_product_reviews
                SET rating = ?, review_text = ?
                WHERE fb_product_id = ? AND user_id = ?
            ");
            return $stmt->execute([$rating, $reviewText, $fbProductId, $userId]);
        } else {
            // Add new review
            $stmt = $conn->prepare("
                INSERT INTO facebook_product_reviews 
                (fb_product_id, user_id, rating, review_text) 
                VALUES (?, ?, ?, ?)
            ");
            return $stmt->execute([$fbProductId, $userId, $rating, $reviewText]);
        }
    } catch (PDOException $e) {
        error_log("Error adding Facebook product review: " . $e->getMessage());
        return false;
    }
}

// Get Facebook product reviews
function getFacebookProductReviews($fbProductId) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT fpr.*, u.username, u.first_name, u.last_name
            FROM facebook_product_reviews fpr
            JOIN users u ON fpr.user_id = u.user_id
            WHERE fpr.fb_product_id = ?
            ORDER BY fpr.created_at DESC
        ");
        $stmt->execute([$fbProductId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting Facebook product reviews: " . $e->getMessage());
        return [];
    }
}

// Toggle thumbs up for a Facebook product
function toggleFacebookProductThumb($fbProductId, $userId) {
    try {
        $conn = getDBConnection();
        
        // Check if user already thumbed up this product
        $checkStmt = $conn->prepare("
            SELECT thumb_id FROM facebook_product_thumbs
            WHERE fb_product_id = ? AND user_id = ?
        ");
        $checkStmt->execute([$fbProductId, $userId]);
        $existingThumb = $checkStmt->fetch();
        
        if ($existingThumb) {
            // Remove thumb
            $stmt = $conn->prepare("
                DELETE FROM facebook_product_thumbs
                WHERE fb_product_id = ? AND user_id = ?
            ");
            $success = $stmt->execute([$fbProductId, $userId]);
            
            // Update count in facebook_products table
            if ($success) {
                $updateStmt = $conn->prepare("
                    UPDATE facebook_products
                    SET thumbs_up_count = (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = ?)
                    WHERE fb_product_id = ?
                ");
                $updateStmt->execute([$fbProductId, $fbProductId]);
            }
            
            return $success;
        } else {
            // Add thumb
            $stmt = $conn->prepare("
                INSERT INTO facebook_product_thumbs 
                (fb_product_id, user_id) 
                VALUES (?, ?)
            ");
            $success = $stmt->execute([$fbProductId, $userId]);
            
            // Update count in facebook_products table
            if ($success) {
                $updateStmt = $conn->prepare("
                    UPDATE facebook_products
                    SET thumbs_up_count = (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = ?)
                    WHERE fb_product_id = ?
                ");
                $updateStmt->execute([$fbProductId, $fbProductId]);
            }
            
            return $success;
        }
    } catch (PDOException $e) {
        error_log("Error toggling Facebook product thumb: " . $e->getMessage());
        return false;
    }
}

// Check if user has thumbed up a Facebook product
function hasUserThumbedFacebookProduct($fbProductId, $userId) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT 1 FROM facebook_product_thumbs
            WHERE fb_product_id = ? AND user_id = ?
        ");
        $stmt->execute([$fbProductId, $userId]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Error checking if user thumbed Facebook product: " . $e->getMessage());
        return false;
    }
}

// Get most recommended Facebook products (highest thumbs up count)
function getMostRecommendedFacebookProducts($limit = 5) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("
            SELECT fp.*, 
                  u.username,
                  (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                  (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating
            FROM facebook_products fp
            JOIN users u ON fp.user_id = u.user_id
            ORDER BY thumbs_up_count DESC, avg_rating DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting most recommended Facebook products: " . $e->getMessage());
        return [];
    }
}

// Get trending Facebook products (based on recent activity)
function getTrendingFacebookProducts($limit = 5, $days = 7, $category = null) {
    try {
        $conn = getDBConnection();
        
        // Create a temporary table to track product activity if it doesn't exist
        $conn->exec("
            CREATE TABLE IF NOT EXISTS facebook_product_activity (
                activity_id INT AUTO_INCREMENT PRIMARY KEY,
                fb_product_id INT NOT NULL,
                activity_type ENUM('view', 'thumb', 'review') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (fb_product_id) REFERENCES facebook_products(fb_product_id) ON DELETE CASCADE
            )
        ");
        
        // Build WHERE clause if category filter is applied
        $whereClause = "";
        $params = [$days, $days, $days];
        
        if ($category) {
            $whereClause = "WHERE fp.category = ?";
            $params[] = $category;
        }
        
        // Query for trending products based on thumbs, reviews, and view activity
        $stmt = $conn->prepare("
            SELECT 
                fp.*,
                u.username,
                (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating,
                (
                    -- Recent thumbs (most weight)
                    (SELECT COUNT(*) FROM facebook_product_thumbs 
                     WHERE fb_product_id = fp.fb_product_id 
                     AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)) * 10 +
                    
                    -- Recent reviews (medium weight)
                    (SELECT COUNT(*) FROM facebook_product_reviews 
                     WHERE fb_product_id = fp.fb_product_id 
                     AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)) * 5 +
                    
                    -- Recent views (lowest weight)
                    (SELECT COUNT(*) FROM facebook_product_activity 
                     WHERE fb_product_id = fp.fb_product_id 
                     AND activity_type = 'view'
                     AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY))
                ) as trending_score
            FROM facebook_products fp
            JOIN users u ON fp.user_id = u.user_id
            $whereClause
            ORDER BY trending_score DESC, fp.created_at DESC
            LIMIT ?
        ");
        
        $params[] = $limit;
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting trending Facebook products: " . $e->getMessage());
        return [];
    }
}

// Record Facebook product view in activity tracking
function recordFacebookProductView($fbProductId) {
    try {
    $conn = getDBConnection();
    
        // Create table if it doesn't exist
        $conn->exec("
            CREATE TABLE IF NOT EXISTS facebook_product_activity (
                activity_id INT AUTO_INCREMENT PRIMARY KEY,
                fb_product_id INT NOT NULL,
                activity_type ENUM('view', 'thumb', 'review') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (fb_product_id) REFERENCES facebook_products(fb_product_id) ON DELETE CASCADE
            )
        ");
        
        // Record the view
        $stmt = $conn->prepare("
            INSERT INTO facebook_product_activity (fb_product_id, activity_type)
            VALUES (?, 'view')
        ");
        return $stmt->execute([$fbProductId]);
    } catch (PDOException $e) {
        error_log("Error recording Facebook product view: " . $e->getMessage());
        return false;
    }
}

// Search Facebook products
function searchFacebookProducts($searchTerm) {
    try {
        $conn = getDBConnection();
        $searchTerm = "%$searchTerm%";
        $stmt = $conn->prepare("
            SELECT fp.*, 
                  u.username,
                  (SELECT COUNT(*) FROM facebook_product_thumbs WHERE fb_product_id = fp.fb_product_id) as thumbs_up_count,
                  (SELECT AVG(rating) FROM facebook_product_reviews WHERE fb_product_id = fp.fb_product_id) as avg_rating
        FROM facebook_products fp
        JOIN users u ON fp.user_id = u.user_id
            WHERE fp.product_title LIKE ? OR fp.product_description LIKE ?
        ORDER BY fp.created_at DESC
        ");
        $stmt->execute([$searchTerm, $searchTerm]);
    return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching Facebook products: " . $e->getMessage());
        return [];
    }
}
?> 