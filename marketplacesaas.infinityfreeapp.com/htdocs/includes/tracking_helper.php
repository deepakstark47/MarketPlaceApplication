<?php
/**
 * Tracking Helper Functions
 * 
 * Provides functions to track user page visits across the marketplace
 */

// Include database connection
require_once __DIR__ . '/../config/db_config.php';

// Define the company ID for the Marketplace (0 means it's the marketplace itself, not null)
define('COMPANY_ID', 0);

/**
 * Track a user's visit to a page
 * 
 * @param int|null $user_id The ID of the logged-in user, or null for guests
 * @param string $page_url The URL of the page being visited
 * @param string|null $page_title The title of the page being visited
 * @param int|null $product_id The ID of the product being viewed, if applicable
 * @param int $company_id The ID of the company being viewed, if applicable
 * @return bool True if tracking was successful, false otherwise
 */
function trackPageVisit($user_id = null, $page_url = null, $page_title = null, $product_id = null, $company_id = COMPANY_ID) {
    try {
        // Get database connection
        $db = getDBConnection();
        
        // If page_url is not provided, get it from the current URL
        if ($page_url === null) {
            $page_url = $_SERVER['REQUEST_URI'];
        }
        
        // Get guest identifier from cookie or create new one
        $guest_identifier = null;
        if ($user_id === null) {
            if (isset($_COOKIE['guest_tracking_id'])) {
                $guest_identifier = $_COOKIE['guest_tracking_id'];
            } else {
                $guest_identifier = bin2hex(random_bytes(16)); // 32 character hex string
                setcookie('guest_tracking_id', $guest_identifier, time() + (86400 * 30), '/'); // 30 days
            }
        }
        
        // Get referrer URL if available
        $referrer_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
        
        // Get user agent
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null;
        
        // Get IP address (considering privacy)
        $ip_address = $_SERVER['REMOTE_ADDR'];
        
        // Prepare and execute the SQL statement
        $stmt = $db->prepare("
            INSERT INTO user_page_visits (
                user_id, 
                guest_identifier, 
                page_url, 
                page_title, 
                company_id, 
                product_id, 
                referrer_url, 
                user_agent, 
                ip_address
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");
        
        $stmt->execute([
            $user_id, 
            $guest_identifier, 
            $page_url, 
            $page_title, 
            $company_id, 
            $product_id, 
            $referrer_url, 
            $user_agent, 
            $ip_address
        ]);
        
        return true;
    } catch (PDOException $e) {
        // Log the error but don't interrupt the user experience
        error_log("Error tracking page visit: " . $e->getMessage());
        return false;
    }
}

/**
 * Get recent page visits for a user
 * 
 * @param int $user_id The ID of the user
 * @param int $limit The maximum number of visits to return
 * @return array An array of visit records
 */
function getUserRecentVisits($user_id, $limit = 20) {
    try {
        $db = getDBConnection();
        
        $stmt = $db->prepare("
            SELECT v.*, COALESCE(c.company_name, 'MarketPlace') as company_name 
            FROM user_page_visits v
            LEFT JOIN companies c ON v.company_id = c.company_id
            WHERE v.user_id = ?
            ORDER BY v.visited_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error retrieving user visits: " . $e->getMessage());
        return [];
    }
}

/**
 * Get recent product visits for a user
 * 
 * @param int $user_id The ID of the user
 * @param int $limit The maximum number of visits to return
 * @return array An array of product visit records
 */
function getUserRecentProductVisits($user_id, $limit = 10) {
    try {
        $db = getDBConnection();
        
        $stmt = $db->prepare("
            SELECT v.*, COALESCE(c.company_name, 'MarketPlace') as company_name,
                   CASE 
                       WHEN v.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = v.product_id)
                       WHEN v.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = v.product_id)
                       WHEN v.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = v.product_id)
                       WHEN v.product_id IS NOT NULL THEN CONCAT('Product #', v.product_id)
                       ELSE NULL
                   END AS product_name
            FROM user_page_visits v
            LEFT JOIN companies c ON v.company_id = c.company_id
            WHERE v.user_id = ? AND v.product_id IS NOT NULL
            ORDER BY v.visited_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error retrieving user product visits: " . $e->getMessage());
        return [];
    }
}

/**
 * Get site-wide tracking stats
 * 
 * @param int $days Number of days to look back
 * @return array Statistics about page visits
 */
function getSiteVisitStats($days = 7) {
    try {
        $db = getDBConnection();
        
        // Calculate date for filtering
        $date = new DateTime();
        $date->modify("-$days days");
        $dateStr = $date->format('Y-m-d H:i:s');
        
        // Get total visits
        $stmt = $db->prepare("
            SELECT COUNT(*) as total_visits,
                   COUNT(DISTINCT user_id) as unique_users,
                   COUNT(DISTINCT CASE WHEN user_id IS NULL THEN guest_identifier ELSE NULL END) as unique_guests
            FROM user_page_visits
            WHERE visited_at >= ?
        ");
        $stmt->execute([$dateStr]);
        $totalStats = $stmt->fetch();
        
        // Get company visits
        $stmt = $db->prepare("
            SELECT c.company_name, COUNT(*) as visit_count
            FROM user_page_visits v
            JOIN companies c ON v.company_id = c.company_id
            WHERE v.visited_at >= ?
            GROUP BY v.company_id
            ORDER BY visit_count DESC
        ");
        $stmt->execute([$dateStr]);
        $companyStats = $stmt->fetchAll();
        
        // Get popular products
        $stmt = $db->prepare("
            SELECT 
                v.company_id,
                c.company_name,
                v.product_id,
                CASE 
                    WHEN v.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = v.product_id)
                    WHEN v.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = v.product_id)
                    WHEN v.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = v.product_id)
                    ELSE NULL
                END AS product_name,
                COUNT(*) as view_count
            FROM user_page_visits v
            JOIN companies c ON v.company_id = c.company_id
            WHERE v.visited_at >= ? AND v.product_id IS NOT NULL
            GROUP BY v.company_id, v.product_id
            ORDER BY view_count DESC
            LIMIT 10
        ");
        $stmt->execute([$dateStr]);
        $productStats = $stmt->fetchAll();
        
        return [
            'total' => $totalStats,
            'companies' => $companyStats,
            'products' => $productStats
        ];
    } catch (PDOException $e) {
        error_log("Error retrieving site visit stats: " . $e->getMessage());
        return [
            'total' => ['total_visits' => 0, 'unique_users' => 0, 'unique_guests' => 0],
            'companies' => [],
            'products' => []
        ];
    }
}
?> 