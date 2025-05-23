<?php
/**
 * User Sidebar for CompanyA
 * 
 * Provides navigation for user pages in CompanyA TechTrend Innovations
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current page for active links
$current_page = basename($_SERVER['PHP_SELF']);

// Utility function to check if the current page is active
function isActive($page) {
    global $current_page;
    return ($current_page === $page) ? 'active' : '';
}
?>

<div class="user-sidebar mb-4">
    <h5 class="sidebar-heading mb-3">User Menu</h5>
    <div class="nav flex-column">
        <a href="profile.php" class="nav-link <?php echo isActive('profile.php'); ?>">
            <i class="fas fa-user"></i> Profile
        </a>
        <a href="my_reviews.php" class="nav-link <?php echo isActive('my_reviews.php'); ?>">
            <i class="fas fa-star"></i> My Reviews
        </a>
        <a href="visit_history.php" class="nav-link <?php echo isActive('visit_history.php'); ?>">
            <i class="fas fa-history"></i> Visit History
        </a>
        <a href="activity.php" class="nav-link <?php echo isActive('activity.php'); ?>">
            <i class="fas fa-chart-line"></i> Activity
        </a>
    </div>
    
    <h5 class="sidebar-heading mt-4 mb-3">Account</h5>
    <div class="nav flex-column">
        <a href="../settings.php" class="nav-link">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="../logout.php" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </div>
</div> 