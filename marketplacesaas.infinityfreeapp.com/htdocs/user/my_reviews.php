<?php
/**
 * User Reviews Page
 * 
 * Shows all reviews submitted by the user across all companies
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

// Using the getUserReviews function from functions.php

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

// Get all user reviews
$reviews = getUserReviews($user_id);

// Filter by company if requested
$company_filter = isset($_GET['company']) ? (int)$_GET['company'] : 0;

// Group reviews by company for filtering
$company_reviews = [];
foreach ($reviews as $review) {
    $company_id = $review['company_id'];
    if (!isset($company_reviews[$company_id])) {
        $company_reviews[$company_id] = [
            'company_name' => $review['company_name'],
            'reviews' => []
        ];
    }
    $company_reviews[$company_id]['reviews'][] = $review;
}

// Apply filter if needed
$filtered_reviews = ($company_filter > 0 && isset($company_reviews[$company_filter])) 
    ? $company_reviews[$company_filter]['reviews'] 
    : $reviews;

// Page title
$page_title = "My Reviews";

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
                    <h5 class="mb-0">My Product Reviews</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="companyFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo $company_filter > 0 ? 'Filter: ' . $company_reviews[$company_filter]['company_name'] : 'All Companies'; ?>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="companyFilterDropdown">
                            <li><a class="dropdown-item <?php echo $company_filter === 0 ? 'active' : ''; ?>" href="?">All Companies</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach ($company_reviews as $company_id => $company): ?>
                                <li><a class="dropdown-item <?php echo $company_filter === $company_id ? 'active' : ''; ?>" 
                                       href="?company=<?php echo $company_id; ?>"><?php echo htmlspecialchars($company['company_name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($filtered_reviews)): ?>
                        <div class="alert alert-info">
                            <?php if ($company_filter > 0): ?>
                                You haven't reviewed any products from <?php echo htmlspecialchars($company_reviews[$company_filter]['company_name']); ?> yet.
                            <?php else: ?>
                                You haven't reviewed any products yet. Visit product pages to leave reviews!
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($filtered_reviews as $review): ?>
                                <div class="col">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0"><?php echo htmlspecialchars($review['product_name']); ?></h6>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= $review['rating']): ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php else: ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($review['company_name']); ?> | 
                                                <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0">
                                            <a href="<?php echo htmlspecialchars($review['product_url']); ?>" class="btn btn-sm btn-outline-primary">
                                                View Product
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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