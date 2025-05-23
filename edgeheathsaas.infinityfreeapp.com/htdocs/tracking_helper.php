<?php
/**
 * Tracking Helper Functions
 * 
 * Provides functions for tracking user activity on CompanyC site
 */

require_once 'db_config.php';
require_once 'config/site_config.php';

/**
 * Track a product visit by a user
 * 
 * @param int $user_id User ID (null for anonymous users)
 * @param int $product_id Product ID
 * @return bool Success status
 */
function trackProductVisit($user_id, $product_id) {
    try {
        $db = getDBConnection();
        $company_id = getCompanyId(); // Get company ID (should be 3 for CompanyC)
        
        $stmt = $db->prepare("
            INSERT INTO product_visits (user_id, product_id, company_id)
            VALUES (?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $product_id, $company_id]);
    } catch (PDOException $e) {
        error_log("Failed to track product visit: " . $e->getMessage());
        return false;
    }
}

/**
 * Track a page visit by a user
 * 
 * @param int $user_id User ID (null for anonymous users)
 * @param string $page_url Page URL
 * @param string $page_title Page title (optional)
 * @param int|null $product_id Product ID if visiting a product page (optional)
 * @return bool Success status
 */
function trackPageVisit($user_id, $page_url, $page_title = '', $product_id = null) {
    try {
        $db = getDBConnection();
        $company_id = getCompanyId(); // Get company ID (should be 3 for CompanyC)
        
        $stmt = $db->prepare("
            INSERT INTO user_activity (user_id, company_id, page_url, page_title, product_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $company_id, $page_url, $page_title, $product_id]);
    } catch (PDOException $e) {
        error_log("Failed to track page visit: " . $e->getMessage());
        return false;
    }
}

/**
 * Automatically track the current page visit
 * 
 * @param int $user_id User ID (null for anonymous users)
 * @return bool Success status or null if not applicable
 */
function autoTrackPageVisit($user_id) {
    // Get skip pages from config or use default if not set
    $skip_pages = getSetting('tracking_skip_pages', ['login.php', 'logout.php', 'register.php', 'user_test.php']);
    $current_page = basename($_SERVER['PHP_SELF']);
    
    if (in_array($current_page, $skip_pages)) {
        return null;
    }
    
    // Get the current page URL and title
    $page_url = $_SERVER['REQUEST_URI'];
    $page_title = isset($GLOBALS['page_title']) ? $GLOBALS['page_title'] : '';
    
    // Check if this is a product page
    $product_id = null;
    if (strpos($current_page, 'product.php') !== false && isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
    }
    
    // Track the page visit
    return trackPageVisit($user_id, $page_url, $page_title, $product_id);
}

/**
 * Check if a user has visited a product
 * 
 * @param int $user_id User ID
 * @param int $product_id Product ID
 * @return bool True if user has visited the product
 */
function hasVisitedProduct($user_id, $product_id) {
    if (!$user_id) return false;
    
    try {
        $db = getDBConnection();
        $company_id = getCompanyId();
        
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM product_visits
            WHERE user_id = ? AND product_id = ? AND company_id = ?
        ");
        
        $stmt->execute([$user_id, $product_id, $company_id]);
        return ($stmt->fetchColumn() > 0);
    } catch (PDOException $e) {
        error_log("Failed to check product visits: " . $e->getMessage());
        return false;
    }
}

/**
 * Get visit count for a product
 * 
 * @param int $product_id Product ID
 * @return int Visit count
 */
function getProductVisitCount($product_id) {
    try {
        $db = getDBConnection();
        $company_id = getCompanyId();
        
        $stmt = $db->prepare("
            SELECT COUNT(*) FROM product_visits
            WHERE product_id = ? AND company_id = ?
        ");
        
        $stmt->execute([$product_id, $company_id]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Failed to get product visit count: " . $e->getMessage());
        return 0;
    }
}

// Auto-track page visit if user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only track visits if tracking is enabled in the config
if (getSetting('enable_tracking', true) && isset($_SESSION['user_id'])) {
    autoTrackPageVisit($_SESSION['user_id']);
}
?> 