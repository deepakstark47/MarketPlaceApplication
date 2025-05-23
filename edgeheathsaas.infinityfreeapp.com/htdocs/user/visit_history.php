<?php
/**
 * User Visit History Page for CompanyC
 * 
 * Shows visit history for the logged-in user for CompanyC Health products and pages
 */

// Include necessary files
require_once '../db_config.php';
require_once '../product_service.php';
require_once '../user_service.php';
require_once '../config/site_config.php';
require_once '../includes/tracking_helper.php';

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

// Company ID for CompanyC
$company_id = getCompanyId();

// Get product visits from the tracking helper
$product_visits = getUserRecentProductVisits($user_id, 20);

// Get page visits from the tracking helper
$page_visits = getUserRecentVisits($user_id, 30);

// Combine visits into a structured format
$visits = [
    'product_visits' => $product_visits,
    'page_visits' => $page_visits
];

// Page title
$page_title = "Visit History";

// Include header
include_once '../navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - FutureEdge Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/user_pages.css">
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
                    <h5 class="mb-0">My Visit History - FutureEdge Health</h5>
                </div>
                <div class="card-body">
                    <!-- Product Visits Section -->
                    <h6 class="mb-3">Healthcare Products I've Viewed</h6>
                    <?php if (empty($visits['product_visits'])): ?>
                        <div class="alert alert-info">
                            You haven't viewed any healthcare products yet. Start exploring our products to see your history here!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive mb-4">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Healthcare Product</th>
                                        <th>Visited On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($visits['product_visits'] as $visit): ?>
                                        <?php if($visit['company_id'] == 3): // Only show CompanyC visits ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($visit['product_name'] ?: 'Product #' . $visit['product_id']); ?></td>
                                            <td><?php echo date('M d, Y g:i A', strtotime($visit['visited_at'])); ?></td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($visit['page_url']); ?>" class="btn btn-sm btn-outline-primary">
                                                    View Again
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Page Visits Section -->
                    <h6 class="mb-3">Pages I've Visited</h6>
                    <?php if (empty($visits['page_visits'])): ?>
                        <div class="alert alert-info">
                            No page visits recorded yet.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Page</th>
                                        <th>Visited On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($visits['page_visits'] as $visit): ?>
                                        <?php if($visit['company_id'] == 3): // Only show CompanyC visits ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                if (!empty($visit['page_title'])) {
                                                    echo htmlspecialchars($visit['page_title']);
                                                } else {
                                                    $pageName = basename($visit['page_url']);
                                                    $pageName = str_replace(['_', '.php'], [' ', ''], $pageName);
                                                    echo htmlspecialchars(ucwords($pageName));
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo date('M d, Y g:i A', strtotime($visit['visited_at'])); ?></td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($visit['page_url']); ?>" class="btn btn-sm btn-outline-primary">
                                                    Visit Again
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include_once '../footer.php'; ?> 