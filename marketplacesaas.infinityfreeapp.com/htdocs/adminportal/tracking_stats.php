<?php
/**
 * Admin Tracking Statistics
 * 
 * Shows visitor tracking statistics across the marketplace and partner companies
 */

// Initialize admin portal
require_once __DIR__ . '/admin_init.php';

// Include tracking helper
require_once '../includes/tracking_helper.php';

// Set the page title
$page_title = "User Tracking Statistics";

// Get time period from query parameters or default to 7 days
$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
$valid_periods = [1, 7, 30, 90];
if (!in_array($days, $valid_periods)) {
    $days = 7;
}

// Get tracking statistics
$stats = getSiteVisitStats($days);

// Include header
include __DIR__ . '/admin_header.php';
?>

<div class="container-fluid px-4">
    <!-- Premium Version Banner -->
    <div class="alert alert-danger mb-4" style="background-color: #E50914; border-color: #E50914; color: white;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-crown me-2"></i> 
                <strong>Experience our new premium analytics dashboard!</strong> 
                <span class="ms-2">Get a luxury Netflix-inspired design with enhanced visualization.</span>
            </div>
            <a href="premium_tracking.php?days=<?php echo $days; ?>" class="btn btn-outline-light btn-sm">
                <i class="fas fa-external-link-alt me-1"></i> Try Premium Version
            </a>
        </div>
    </div>

    <h1 class="mt-4 mb-4">User Tracking Statistics</h1>
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Time Period</h5>
                        <div class="btn-group" role="group">
                            <a href="?days=1" class="btn btn-outline-primary <?php echo $days == 1 ? 'active' : ''; ?>">Today</a>
                            <a href="?days=7" class="btn btn-outline-primary <?php echo $days == 7 ? 'active' : ''; ?>">7 Days</a>
                            <a href="?days=30" class="btn btn-outline-primary <?php echo $days == 30 ? 'active' : ''; ?>">30 Days</a>
                            <a href="?days=90" class="btn btn-outline-primary <?php echo $days == 90 ? 'active' : ''; ?>">90 Days</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Overview Statistics -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Visits</h6>
                            <h2 class="mb-0"><?php echo number_format($stats['total']['total_visits'] ?? 0); ?></h2>
                        </div>
                        <div class="fa-3x">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <small>Past <?php echo $days; ?> days</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Logged-in Users</h6>
                            <h2 class="mb-0"><?php echo number_format($stats['total']['unique_users'] ?? 0); ?></h2>
                        </div>
                        <div class="fa-3x">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <small>Unique logged-in users</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Guest Visitors</h6>
                            <h2 class="mb-0"><?php echo number_format($stats['total']['unique_guests'] ?? 0); ?></h2>
                        </div>
                        <div class="fa-3x">
                            <i class="fas fa-user-secret"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <small>Unique anonymous visitors</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Company Visits Statistics -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-building me-1"></i>
                    Company Visit Statistics
                </div>
                <div class="card-body">
                    <?php if (empty($stats['companies'])): ?>
                        <div class="alert alert-info">No company visit data available for this time period.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Company</th>
                                        <th>Visits</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_company_visits = array_sum(array_column($stats['companies'], 'visit_count'));
                                    foreach ($stats['companies'] as $company): 
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($company['company_name']); ?></td>
                                            <td><?php echo number_format($company['visit_count']); ?></td>
                                            <td>
                                                <?php 
                                                $percentage = ($company['visit_count'] / $total_company_visits) * 100;
                                                echo round($percentage, 1) . '%';
                                                ?>
                                                <div class="progress mt-1" style="height: 6px;">
                                                    <div class="progress-bar" role="progressbar" style="width: <?php echo $percentage; ?>%" 
                                                         aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-box-open me-1"></i>
                    Most Viewed Products
                </div>
                <div class="card-body">
                    <?php if (empty($stats['products'])): ?>
                        <div class="alert alert-info">No product visit data available for this time period.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Company</th>
                                        <th>Views</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['products'] as $product): ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                if ($product['product_name']) {
                                                    echo htmlspecialchars($product['product_name']);
                                                } else {
                                                    echo 'Product #' . $product['product_id'];
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($product['company_name']); ?></td>
                                            <td><?php echo number_format($product['view_count']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Activity Tracking -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-history me-1"></i>
                        Recent User Activity
                    </div>
                    <a href="user_tracking_report.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-export me-1"></i> Generate Report
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <?php
                        // Get recent user activity
                        try {
                            $db = getDBConnection();
                            $stmt = $db->prepare("
                                SELECT v.*, 
                                    u.username, 
                                    c.company_name,
                                    CASE 
                                        WHEN v.company_id = 1 THEN (SELECT name FROM company_a_products WHERE product_id = v.product_id)
                                        WHEN v.company_id = 2 THEN (SELECT name FROM company_b_products WHERE product_id = v.product_id)
                                        WHEN v.company_id = 3 THEN (SELECT name FROM company_c_products WHERE product_id = v.product_id)
                                        ELSE NULL
                                    END AS product_name
                                FROM user_page_visits v
                                LEFT JOIN users u ON v.user_id = u.user_id
                                LEFT JOIN companies c ON v.company_id = c.company_id
                                ORDER BY v.visited_at DESC
                                LIMIT 50
                            ");
                            $stmt->execute();
                            $recent_activity = $stmt->fetchAll();
                        } catch (PDOException $e) {
                            error_log("Error retrieving recent activity: " . $e->getMessage());
                            $recent_activity = [];
                        }
                        ?>
                        
                        <?php if (empty($recent_activity)): ?>
                            <div class="alert alert-info">No recent activity data available.</div>
                        <?php else: ?>
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>User</th>
                                        <th>Page</th>
                                        <th>Company</th>
                                        <th>Product</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_activity as $activity): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y g:i:s A', strtotime($activity['visited_at'])); ?></td>
                                            <td>
                                                <?php if ($activity['user_id']): ?>
                                                    <a href="user_details.php?id=<?php echo $activity['user_id']; ?>">
                                                        <?php echo htmlspecialchars($activity['username']); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">Guest</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($activity['page_title'] ?: basename($activity['page_url'])); ?>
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
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include __DIR__ . '/admin_footer.php';
?> 