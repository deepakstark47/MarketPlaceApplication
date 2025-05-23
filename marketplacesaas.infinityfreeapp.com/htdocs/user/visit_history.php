<?php
/**
 * User Visit History Page for MarketPlace
 * 
 * Shows the user's visit history across all companies and the marketplace
 */

// Include necessary files
require_once '../config/site_config.php';
require_once '../config/db_config.php';
require_once '../includes/functions.php';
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

// Get user's visit history - focused on product visits
$product_visits = getUserRecentProductVisits($user_id, 100); // Get up to 100 recent product visits

// Get all page visits
$page_visits = getUserRecentVisits($user_id, 100); // Get up to 100 recent page visits

// Get all companies for filtering
$companies = getAllCompanies();

// Filter visits by company for company-specific sections
$company_visits = [];
foreach ($page_visits as $visit) {
    $company_id = isset($visit['company_id']) && $visit['company_id'] > 0 ? $visit['company_id'] : 0;
    $company_name = isset($visit['company_name']) && !empty($visit['company_name']) ? $visit['company_name'] : 'MarketPlace';
    
    if (!isset($company_visits[$company_id])) {
        $company_visits[$company_id] = [
            'company_name' => $company_name,
                'visits' => []
            ];
        }
    $company_visits[$company_id]['visits'][] = $visit;
}

// Handle filter selection
$company_filter = isset($_GET['company']) ? (int)$_GET['company'] : -1;
$filtered_visits = ($company_filter >= 0) 
    ? ($company_filter > 0 && isset($company_visits[$company_filter]) ? $company_visits[$company_filter]['visits'] : [])
    : $page_visits;

/**
 * Check if user is logged in
 *
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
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
$page_title = "My Visit History";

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
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">My Visit History</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="companyFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php 
                                if ($company_filter > 0 && isset($company_visits[$company_filter])) {
                                    echo 'Filter: ' . $company_visits[$company_filter]['company_name'];
                                } elseif ($company_filter === 0) {
                                    echo 'Filter: MarketPlace';
                                } else {
                                    echo 'All Visits';
                                }
                            ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="companyFilterDropdown">
                            <li><a class="dropdown-item <?php echo $company_filter === -1 ? 'active' : ''; ?>" href="?">All Visits</a></li>
                            <li><a class="dropdown-item <?php echo $company_filter === 0 ? 'active' : ''; ?>" href="?company=0">MarketPlace</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach ($companies as $company): ?>
                                <li><a class="dropdown-item <?php echo $company_filter === $company['company_id'] ? 'active' : ''; ?>" 
                                       href="?company=<?php echo $company['company_id']; ?>"><?php echo htmlspecialchars($company['company_name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Product Visits Section -->
                    <h6 class="mb-3">Products I've Viewed</h6>
                    <?php if (empty($product_visits)): ?>
                        <div class="alert alert-info">
                            You haven't viewed any products yet. Start exploring products in the marketplace!
                        </div>
                    <?php else: ?>
                        <div class="table-responsive mb-4">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Company</th>
                                        <th>Visited On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $filtered_products = [];
                                    foreach ($product_visits as $visit) {
                                        $visit_company_id = isset($visit['company_id']) ? (int)$visit['company_id'] : 0;
                                        if ($company_filter === -1 || $visit_company_id === $company_filter) {
                                            $filtered_products[] = $visit;
                                        }
                                    }
                                    
                                    if (empty($filtered_products)): 
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No product visits found for this filter.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($filtered_products as $visit): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($visit['product_name'] ?: 'Product #' . $visit['product_id']); ?></td>
                                                <td><?php echo htmlspecialchars($visit['company_name'] ?: 'MarketPlace'); ?></td>
                                                <td><?php echo date('M d, Y g:i A', strtotime($visit['visited_at'])); ?></td>
                                                <td>
                                                    <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $visit['company_id'] . '&product_id=' . $visit['product_id']); ?>" class="btn btn-sm btn-outline-primary">
                                                        View Again
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Page Visits Section -->
                    <h6 class="mb-3">Pages I've Visited</h6>
                    <?php if (empty($filtered_visits)): ?>
                        <div class="alert alert-info">
                            No page visits found for this filter.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Page</th>
                                        <th>Company</th>
                                        <th>Visited On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($filtered_visits as $visit): ?>
                                        <tr>
                                            <td>
                                                <?php echo htmlspecialchars($visit['page_title'] ?: basename($visit['page_url'])); ?>
                                            </td>
                                            <td>
                                                <?php 
                                                if (isset($visit['company_id']) && $visit['company_id'] > 0 && isset($visit['company_name'])) {
                                                    echo htmlspecialchars($visit['company_name']);
                                                } else {
                                                    echo 'MarketPlace';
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

<?php
// Include footer
include_once '../includes/footer.php';
?> 