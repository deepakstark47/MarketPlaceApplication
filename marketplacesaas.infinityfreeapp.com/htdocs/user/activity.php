<?php
/**
 * User Activity Dashboard Page
 * 
 * Shows user activity statistics and summaries
 */

// Include necessary files
require_once '../config/site_config.php';
require_once '../config/db_config.php';
require_once '../includes/tracking_helper.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header('Location: ' . getSiteUrl('auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'])));
    exit;
}

// Get user info
$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

// Get database connection
$db = getDBConnection();

// Get time period from query parameters or default to 30 days
$days = isset($_GET['days']) ? (int)$_GET['days'] : 30;
$valid_periods = [7, 30, 90, 365];
if (!in_array($days, $valid_periods)) {
    $days = 30;
}

// Calculate date for filtering
$date_filter = date('Y-m-d H:i:s', strtotime("-$days days"));

// Get visit statistics
try {
    // Total visits
    $stmt = $db->prepare("
        SELECT COUNT(*) as total_visits
        FROM user_page_visits
        WHERE user_id = ? AND visited_at >= ?
    ");
    $stmt->execute([$user_id, $date_filter]);
    $total_visits = $stmt->fetchColumn();
    
    // Company visit breakdown
    $stmt = $db->prepare("
        SELECT 
            c.company_id,
            c.company_name,
            COUNT(*) as visit_count,
            MAX(v.visited_at) as last_visit
        FROM user_page_visits v
        JOIN companies c ON v.company_id = c.company_id
        WHERE v.user_id = ? AND v.visited_at >= ?
        GROUP BY c.company_id, c.company_name
        ORDER BY visit_count DESC
    ");
    $stmt->execute([$user_id, $date_filter]);
    $company_stats = $stmt->fetchAll();
    
    // Most viewed products
    $stmt = $db->prepare("
        SELECT 
            v.product_id,
            v.company_id,
            c.company_name,
            COUNT(*) as view_count,
            MAX(v.visited_at) as last_viewed,
            CASE 
                WHEN v.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = v.product_id)
                WHEN v.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = v.product_id)
                WHEN v.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = v.product_id)
                ELSE NULL
            END AS product_name
        FROM user_page_visits v
        JOIN companies c ON v.company_id = c.company_id
        WHERE v.user_id = ? AND v.product_id IS NOT NULL AND v.visited_at >= ?
        GROUP BY v.product_id, v.company_id, c.company_name
        ORDER BY view_count DESC
        LIMIT 10
    ");
    $stmt->execute([$user_id, $date_filter]);
    $product_stats = $stmt->fetchAll();
    
    // Recent activity
    $stmt = $db->prepare("
        SELECT v.*, 
               c.company_name,
               CASE 
                   WHEN v.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = v.product_id)
                   WHEN v.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = v.product_id)
                   WHEN v.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = v.product_id)
                   ELSE NULL
               END AS product_name
        FROM user_page_visits v
        LEFT JOIN companies c ON v.company_id = c.company_id
        WHERE v.user_id = ?
        ORDER BY v.visited_at DESC
        LIMIT 10
    ");
    $stmt->execute([$user_id]);
    $recent_activity = $stmt->fetchAll();
    
    // Get monthly visit trend
    $stmt = $db->prepare("
        SELECT 
            DATE_FORMAT(visited_at, '%Y-%m') as month,
            COUNT(*) as visit_count
        FROM user_page_visits
        WHERE user_id = ? AND visited_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(visited_at, '%Y-%m')
        ORDER BY month
    ");
    $stmt->execute([$user_id]);
    $monthly_trend = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error getting activity stats: " . $e->getMessage());
    $error_message = "An error occurred while retrieving activity statistics.";
}

/**
 * Get user information by ID
 *
 * @param int $user_id The user ID
 * @return array|false User data or false if not found
 */
function getUserById($user_id) {
    $db = getDBConnection();
    
    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting user by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Get URL with proper site path
 *
 * @param string $path Path to append to URL
 * @return string Full URL
 */
function getUrl($path = '') {
    return getSiteUrl($path);
}

// Page title
$page_title = "My Activity Dashboard";

// Include header
include_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <!-- User sidebar -->
            <?php include_once 'user_sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <!-- Time Period Filter -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Activity Time Period</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group w-100" role="group">
                        <a href="?days=7" class="btn <?php echo $days == 7 ? 'btn-primary' : 'btn-outline-primary'; ?>">Last 7 Days</a>
                        <a href="?days=30" class="btn <?php echo $days == 30 ? 'btn-primary' : 'btn-outline-primary'; ?>">Last 30 Days</a>
                        <a href="?days=90" class="btn <?php echo $days == 90 ? 'btn-primary' : 'btn-outline-primary'; ?>">Last 90 Days</a>
                        <a href="?days=365" class="btn <?php echo $days == 365 ? 'btn-primary' : 'btn-outline-primary'; ?>">Last Year</a>
                    </div>
                </div>
            </div>
            
            <!-- Activity Overview -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Activity Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="display-4"><?php echo number_format($total_visits ?? 0); ?></div>
                            <p class="text-muted">Total Page Visits</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="display-4"><?php echo count($company_stats ?? []); ?></div>
                            <p class="text-muted">Companies Visited</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="display-4"><?php echo count($product_stats ?? []); ?></div>
                            <p class="text-muted">Products Viewed</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Company Visits -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Company Visits</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($company_stats)): ?>
                        <div class="alert alert-info">No company visits recorded in the selected time period.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Company</th>
                                        <th>Visit Count</th>
                                        <th>Last Visit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($company_stats as $company): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($company['company_name']); ?></td>
                                            <td><?php echo number_format($company['visit_count']); ?></td>
                                            <td><?php echo date('M d, Y g:i A', strtotime($company['last_visit'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Most Viewed Products -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Most Viewed Products</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($product_stats)): ?>
                        <div class="alert alert-info">No product views recorded in the selected time period.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Company</th>
                                        <th>Views</th>
                                        <th>Last Viewed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($product_stats as $product): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product['product_name'] ?: 'Product #' . $product['product_id']); ?></td>
                                            <td><?php echo htmlspecialchars($product['company_name']); ?></td>
                                            <td><?php echo number_format($product['view_count']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($product['last_viewed'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_activity)): ?>
                        <div class="alert alert-info">No recent activity recorded.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Time</th>
                                        <th>Page</th>
                                        <th>Company</th>
                                        <th>Product</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_activity as $activity): ?>
                                        <tr>
                                            <td><?php echo date('M d, g:i A', strtotime($activity['visited_at'])); ?></td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($activity['page_url']); ?>">
                                                    <?php echo htmlspecialchars($activity['page_title'] ?: basename($activity['page_url'])); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($activity['company_id']): ?>
                                                    <?php echo htmlspecialchars($activity['company_name']); ?>
                                                <?php else: ?>
                                                    MarketPlace
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($activity['product_id']): ?>
                                                    <?php echo htmlspecialchars($activity['product_name'] ?: 'Product #' . $activity['product_id']); ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="visit_history.php" class="btn btn-outline-primary">View Full History</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include_once '../includes/footer.php';
?> 