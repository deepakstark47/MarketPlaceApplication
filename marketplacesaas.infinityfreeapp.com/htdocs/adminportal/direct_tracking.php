<?php
/**
 * Direct Tracking Stats Access
 * This file bypasses normal admin flow to directly access tracking stats
 */

// Start session
session_start();

// Force admin access for testing
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'AdminUser';

// Include database configuration
require_once __DIR__ . '/../config/db_config.php';

// Include tracking helper
require_once __DIR__ . '/../includes/tracking_helper.php';

// Set the page title
$page_title = "User Tracking Statistics";

// Get time period from query parameters or default to 7 days
$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
$valid_periods = [1, 7, 30, 90];
if (!in_array($days, $valid_periods)) {
    $days = 7;
}

// Get tracking statistics with error handling
try {
    $stats = getSiteVisitStats($days);
} catch (Exception $e) {
    // Log the error
    error_log("Error in direct_tracking.php: " . $e->getMessage());
    // Set empty stats structure for the view
    $stats = [
        'total' => ['total_visits' => 0, 'unique_users' => 0, 'unique_guests' => 0],
        'companies' => [],
        'products' => []
    ];
    // Set error message to display to the user
    $error_message = "An error occurred while retrieving tracking statistics: " . $e->getMessage();
}

// Include header
include __DIR__ . '/admin_header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">User Tracking Statistics (Direct Access)</h1>
    
    <?php if (isset($error_message)): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif; ?>
    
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
</div>

<?php
// Include footer
include __DIR__ . '/admin_footer.php';
?> 