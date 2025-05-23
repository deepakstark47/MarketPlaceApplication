<?php
/**
 * Tracking Helper Functions
 * 
 * Provides functions for tracking user activity on CompanyA site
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
        $company_id = getCompanyId(); // Get company ID (should be 1 for CompanyA)
        
        // Get guest identifier from cookie or create new one if user is not logged in
        $guest_identifier = null;
        if (!$user_id) {
            if (isset($_COOKIE['guest_tracking_id'])) {
                $guest_identifier = $_COOKIE['guest_tracking_id'];
            } else {
                $guest_identifier = bin2hex(random_bytes(16)); // 32 character hex string
                setcookie('guest_tracking_id', $guest_identifier, time() + (86400 * 30), '/'); // 30 days
            }
        }
        
        $stmt = $db->prepare("
            INSERT INTO product_visits (user_id, product_id, company_id, guest_identifier)
            VALUES (?, ?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $product_id, $company_id, $guest_identifier]);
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
 * @return bool Success status
 */
function trackPageVisit($user_id, $page_url) {
    try {
        $db = getDBConnection();
        $company_id = getCompanyId(); // Get company ID (should be 1 for CompanyA)
        
        // Get guest identifier from cookie or create new one if user is not logged in
        $guest_identifier = null;
        if (!$user_id) {
            if (isset($_COOKIE['guest_tracking_id'])) {
                $guest_identifier = $_COOKIE['guest_tracking_id'];
            } else {
                $guest_identifier = bin2hex(random_bytes(16)); // 32 character hex string
                setcookie('guest_tracking_id', $guest_identifier, time() + (86400 * 30), '/'); // 30 days
            }
        }
        
        $stmt = $db->prepare("
            INSERT INTO user_activity (user_id, company_id, page_url, guest_identifier)
            VALUES (?, ?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $company_id, $page_url, $guest_identifier]);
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
function autoTrackPageVisit($user_id = null) {
    // Skip tracking for certain pages
    $skip_pages = ['login.php', 'logout.php', 'register.php', 'user_test.php'];
    $current_page = basename($_SERVER['PHP_SELF']);
    
    if (in_array($current_page, $skip_pages)) {
        return null;
    }
    
    // Get the current page URL
    $page_url = $_SERVER['REQUEST_URI'];
    
    // Track the page visit
    return trackPageVisit($user_id, $page_url);
}

/**
 * Check if a user has visited a product
 * 
 * @param int $user_id User ID
 * @param int $product_id Product ID
 * @return bool True if user has visited the product
 */
function hasVisitedProduct($user_id, $product_id) {
    try {
        $db = getDBConnection();
        $company_id = getCompanyId();
        
        // If user is logged in, check by user_id
        if ($user_id) {
            $stmt = $db->prepare("
                SELECT COUNT(*) FROM product_visits
                WHERE user_id = ? AND product_id = ? AND company_id = ?
            ");
            $stmt->execute([$user_id, $product_id, $company_id]);
        } 
        // Otherwise check by guest_identifier
        else if (isset($_COOKIE['guest_tracking_id'])) {
            $guest_identifier = $_COOKIE['guest_tracking_id'];
            $stmt = $db->prepare("
                SELECT COUNT(*) FROM product_visits
                WHERE guest_identifier = ? AND product_id = ? AND company_id = ?
            ");
            $stmt->execute([$guest_identifier, $product_id, $company_id]);
        }
        // No way to identify the user
        else {
            return false;
        }
        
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

// Auto-track page visit for all users (logged in and guests)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get user ID if logged in, otherwise it will be null
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
autoTrackPageVisit($user_id);
?> 