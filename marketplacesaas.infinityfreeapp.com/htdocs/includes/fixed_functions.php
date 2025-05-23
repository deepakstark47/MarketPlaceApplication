<?php
/**
 * Common functions for the Enterprise Marketplace
 * FIXED VERSION - removed duplicate getAllCompanies function
 */

// Track user visit to a product
function trackProductVisit($userId, $productId, $companyId) {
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
            COUNT(r.review_id) as review_count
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
        HAVING COUNT(r.review_id) > 0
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
            COUNT(r.review_id) as review_count
        FROM $productTable p
        INNER JOIN companies c ON c.company_id = ?
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.company_id = ?
        GROUP BY p.product_id, p.name, p.description, p.price, p.image_url, p.category, p.created_at, p.updated_at, c.company_name, c.company_id
        HAVING COUNT(r.review_id) > 0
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
            COUNT(r.review_id) as review_count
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
            COUNT(r.review_id) as review_count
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
            COUNT(r.review_id) as review_count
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
    
    $stmt = $conn->query($query);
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
            COUNT(r.review_id) as review_count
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

// Add a new Facebook product
function addFacebookProduct($userId, $productUrl, $imageUrl, $productTitle, $productDescription) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        INSERT INTO facebook_products (user_id, product_url, image_url, product_title, product_description) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([$userId, $productUrl, $imageUrl, $productTitle, $productDescription]);
}

// Get all Facebook products for a specific user
function getUserFacebookProducts($userId) {
    $conn = getDBConnection();
    
    $query = "
        SELECT fb_product_id, product_url, image_url, product_title, product_description, created_at, updated_at
        FROM facebook_products 
        WHERE user_id = ?
        ORDER BY created_at DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Get a specific Facebook product by ID
function getFacebookProductById($fbProductId) {
    $conn = getDBConnection();
    
    $query = "
        SELECT fb_product_id, user_id, product_url, image_url, product_title, product_description, created_at, updated_at
        FROM facebook_products 
        WHERE fb_product_id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$fbProductId]);
    return $stmt->fetch();
}

// Update an existing Facebook product
function updateFacebookProduct($fbProductId, $productUrl, $imageUrl, $productTitle, $productDescription) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        UPDATE facebook_products 
        SET product_url = ?, image_url = ?, product_title = ?, product_description = ?, updated_at = CURRENT_TIMESTAMP
        WHERE fb_product_id = ?
    ");
    
    return $stmt->execute([$productUrl, $imageUrl, $productTitle, $productDescription, $fbProductId]);
}

// Delete a Facebook product
function deleteFacebookProduct($fbProductId, $userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        DELETE FROM facebook_products 
        WHERE fb_product_id = ? AND user_id = ?
    ");
    
    return $stmt->execute([$fbProductId, $userId]);
}

// Get all Facebook products
function getAllFacebookProducts() {
    // Only for admins to see all products
    $conn = getDBConnection();
    
    $query = "
        SELECT fp.*, u.username 
        FROM facebook_products fp
        JOIN users u ON fp.user_id = u.user_id
        ORDER BY fp.created_at DESC
    ";
    
    $stmt = $conn->query($query);
    return $stmt->fetchAll();
}
?> 