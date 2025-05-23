<?php
/**
 * User Activity Page for FutureEdge Health (CompanyC)
 * 
 * Shows activity statistics for the logged-in user specific to CompanyC
 */

// Include necessary files
require_once '../db_config.php';
require_once '../product_service.php';
require_once '../user_service.php';
require_once '../tracking_helper.php';
require_once '../config/site_config.php';

// Get user service instance
$userService = new UserService();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!$userService->isLoggedIn()) {
    // Redirect to login page
    header('Location: ../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Get user info
$currentUser = $userService->getCurrentUser();
$user_id = $currentUser['user_id'];

// Get Company ID from configuration
$company_id = getCompanyId();

// Function to get user activity statistics for this company
function getUserCompanyStats($user_id, $company_id) {
    try {
        $db = getDBConnection();
        
        // Get total page visits
        $pageVisitsStmt = $db->prepare("
            SELECT COUNT(*) as total_page_visits 
            FROM user_activity 
            WHERE user_id = ? AND company_id = ?
        ");
        $pageVisitsStmt->execute([$user_id, $company_id]);
        $pageVisits = $pageVisitsStmt->fetch(PDO::FETCH_ASSOC);
        
        // Get total product views
        $productViewsStmt = $db->prepare("
            SELECT COUNT(*) as total_product_views 
            FROM product_visits 
            WHERE user_id = ? AND company_id = ?
        ");
        $productViewsStmt->execute([$user_id, $company_id]);
        $productViews = $productViewsStmt->fetch(PDO::FETCH_ASSOC);
        
        // Get total reviews submitted
        $reviewsStmt = $db->prepare("
            SELECT COUNT(*) as total_reviews 
            FROM reviews 
            WHERE user_id = ? AND company_id = ?
        ");
        $reviewsStmt->execute([$user_id, $company_id]);
        $reviews = $reviewsStmt->fetch(PDO::FETCH_ASSOC);
        
        // Get recent product visits
        $recentVisitsStmt = $db->prepare("
            SELECT 
                pv.visit_date,
                pv.product_id,
                (SELECT name FROM company_c_products WHERE product_id = pv.product_id) AS product_name,
                CONCAT('/products/product.php?id=', pv.product_id) AS product_url
            FROM product_visits pv
            WHERE pv.user_id = ? AND pv.company_id = ?
            ORDER BY pv.visit_date DESC
            LIMIT 5
        ");
        $recentVisitsStmt->execute([$user_id, $company_id]);
        $recentVisits = $recentVisitsStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get recent page visits
        $recentPagesStmt = $db->prepare("
            SELECT page_url, visit_time
            FROM user_activity
            WHERE user_id = ? AND company_id = ?
            ORDER BY visit_time DESC
            LIMIT 5
        ");
        $recentPagesStmt->execute([$user_id, $company_id]);
        $recentPages = $recentPagesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'total_page_visits' => $pageVisits['total_page_visits'] ?? 0,
            'total_product_views' => $productViews['total_product_views'] ?? 0,
            'total_reviews' => $reviews['total_reviews'] ?? 0,
            'recent_visits' => $recentVisits,
            'recent_pages' => $recentPages
        ];
    } catch (PDOException $e) {
        error_log("Error retrieving user activity stats: " . $e->getMessage());
        return [
            'total_page_visits' => 0,
            'total_product_views' => 0,
            'total_reviews' => 0,
            'recent_visits' => [],
            'recent_pages' => []
        ];
    }
}

// Get user activity statistics
$stats = getUserCompanyStats($user_id, $company_id);

// Page title
$page_title = "My Activity";
$company_name = getConfig('company_name', 'FutureEdge Health');

// Include header
include_once '../navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - <?php echo htmlspecialchars($company_name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .user-sidebar {
            background-color: #f8f9fa;
            border-radius: 0.25rem;
            padding: 1rem;
        }
        .user-sidebar .nav-link {
            color: #495057;
            padding: 0.5rem 1rem;
        }
        .user-sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
            border-radius: 0.25rem;
        }
        .user-sidebar .nav-link:hover:not(.active) {
            background-color: #e9ecef;
            border-radius: 0.25rem;
        }
        .stat-card {
            background-color: #fff;
            border-radius: 0.25rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: bold;
            color: #0d6efd;
        }
        .stat-card .stat-label {
            color: #6c757d;
            font-size: 0.875rem;
        }
        .stat-card .stat-icon {
            font-size: 2.5rem;
            color: #e9ecef;
            margin-bottom: 0.75rem;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <!-- User sidebar -->
            <?php include_once 'user_sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Activity - <?php echo htmlspecialchars($company_name); ?></h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-icon">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div class="stat-value"><?php echo number_format($stats['total_product_views']); ?></div>
                                <div class="stat-label">Products Viewed</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="stat-value"><?php echo number_format($stats['total_reviews']); ?></div>
                                <div class="stat-label">Reviews Submitted</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card text-center">
                                <div class="stat-icon">
                                    <i class="fas fa-file"></i>
                                </div>
                                <div class="stat-value"><?php echo number_format($stats['total_page_visits']); ?></div>
                                <div class="stat-label">Pages Visited</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Recent Product Views</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($stats['recent_visits'])): ?>
                                <div class="alert alert-info">
                                    You haven't viewed any products yet.
                                </div>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($stats['recent_visits'] as $visit): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <a href="<?php echo htmlspecialchars($visit['product_url']); ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($visit['product_name']); ?>
                                                </a>
                                                <br>
                                                <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($visit['visit_date'])); ?></small>
                                            </div>
                                            <a href="<?php echo htmlspecialchars($visit['product_url']); ?>" class="btn btn-sm btn-outline-primary">View</a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Recent Page Visits</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($stats['recent_pages'])): ?>
                                <div class="alert alert-info">
                                    No page visit activity recorded yet.
                                </div>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($stats['recent_pages'] as $page): ?>
                                        <li class="list-group-item">
                                            <div>
                                                <?php 
                                                $pageName = basename($page['page_url']);
                                                $pageName = str_replace(['_', '.php'], [' ', ''], $pageName);
                                                $pageName = ucwords($pageName);
                                                echo htmlspecialchars($pageName); 
                                                ?>
                                                <br>
                                                <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($page['visit_time'])); ?></small>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include_once '../footer.php'; ?> 