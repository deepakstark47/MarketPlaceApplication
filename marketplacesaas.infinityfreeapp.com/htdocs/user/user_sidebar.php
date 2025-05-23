<?php
/**
 * User Sidebar Navigation
 * 
 * Provides consistent navigation for user account pages
 */

// Include the site configuration
require_once __DIR__ . '/../config/site_config.php';

// Get the current page for highlighting the active link
$current_page = basename($_SERVER['SCRIPT_NAME']);

// If the getUrl function isn't defined (may happen if included directly), define it
if (!function_exists('getUrl')) {
    function getUrl($path = '') {
        if (function_exists('getSiteUrl')) {
            return getSiteUrl($path);
        }
        
        // Fallback if getSiteUrl doesn't exist
        return $path;
    }
}
?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">My Account</h5>
    </div>
    <div class="list-group list-group-flush">
        <a href="profile.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($current_page === 'profile.php') ? 'active' : ''; ?>">
            <span><i class="fas fa-user-circle me-2"></i> My Profile</span>
        </a>
        <a href="activity.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($current_page === 'activity.php') ? 'active' : ''; ?>">
            <span><i class="fas fa-chart-line me-2"></i> Activity Dashboard</span>
        </a>
        <a href="visit_history.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($current_page === 'visit_history.php') ? 'active' : ''; ?>">
            <span><i class="fas fa-history me-2"></i> Visit History</span>
        </a>
        <a href="my_reviews.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($current_page === 'my_reviews.php') ? 'active' : ''; ?>">
            <span><i class="fas fa-star me-2"></i> My Reviews</span>
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Company Sites</h5>
    </div>
    <div class="list-group list-group-flush">
        <?php foreach ($config['companies'] as $companyId => $company): ?>
            <a href="<?php echo $company['url']; ?>" class="list-group-item list-group-item-action">
                <i class="fas fa-building me-2"></i> <?php echo $company['name']; ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Quick Links</h5>
    </div>
    <div class="list-group list-group-flush">
        <a href="<?php echo getSiteUrl('all_products.php'); ?>" class="list-group-item list-group-item-action">
            <i class="fas fa-box me-2"></i> All Products
        </a>
        <a href="<?php echo getSiteUrl('top_products.php'); ?>" class="list-group-item list-group-item-action">
            <i class="fas fa-trophy me-2"></i> Top Products
        </a>
        <a href="<?php echo getSiteUrl('search.php'); ?>" class="list-group-item list-group-item-action">
            <i class="fas fa-search me-2"></i> Search
        </a>
        <a href="<?php echo getSiteUrl('auth/logout.php'); ?>" class="list-group-item list-group-item-action text-danger">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div> 