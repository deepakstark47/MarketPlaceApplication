<?php
/**
 * Premium Admin Layout
 * 
 * Netflix-inspired luxury admin template for all admin pages
 * Include this file at the top of all admin pages to use the premium layout
 */

// Initialize admin portal if not already initialized
if (!isset($_SESSION['admin_id'])) {
    require_once __DIR__ . '/admin_init.php';
}

// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);

// Define page variable if not set
if (!isset($page_title)) {
    $page_title = "Admin Dashboard";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Marketplace Admin</title>
    
    <!-- Fonts and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    
    <!-- Premium Admin CSS -->
    <link rel="stylesheet" href="css/premium-admin.css">
    
    <?php if (isset($extra_css) && is_array($extra_css)): ?>
        <?php foreach($extra_css as $css_file): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($css_file); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="premium-admin">
    <div class="premium-layout">
        <!-- Sidebar -->
        <div class="premium-sidebar">
            <div class="premium-sidebar-brand">
                <h2>Marketplace Admin</h2>
            </div>
            <div class="premium-sidebar-nav">
                <a href="dashboard.php" class="premium-sidebar-item <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="premium-sidebar-heading">Products</div>
                <a href="company_products.php?company_id=1" class="premium-sidebar-item <?php echo ($current_page === 'company_products.php' && isset($_GET['company_id']) && $_GET['company_id'] == 1) ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>TechTrend Products</span>
                </a>
                <a href="company_products.php?company_id=2" class="premium-sidebar-item <?php echo ($current_page === 'company_products.php' && isset($_GET['company_id']) && $_GET['company_id'] == 2) ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>DataSphere Products</span>
                </a>
                <a href="company_products.php?company_id=3" class="premium-sidebar-item <?php echo ($current_page === 'company_products.php' && isset($_GET['company_id']) && $_GET['company_id'] == 3) ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>CloudPeak Products</span>
                </a>
                
                <div class="premium-sidebar-heading">Users & Sales</div>
                <a href="users.php" class="premium-sidebar-item <?php echo $current_page === 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="sales_inquiries.php" class="premium-sidebar-item <?php echo $current_page === 'sales_inquiries.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Sales Inquiries</span>
                </a>
                
                <div class="premium-sidebar-heading">Analytics</div>
                <a href="reports.php" class="premium-sidebar-item <?php echo $current_page === 'reports.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-area"></i>
                    <span>Reports</span>
                </a>
                <a href="premium_tracking.php" class="premium-sidebar-item <?php echo $current_page === 'premium_tracking.php' || $current_page === 'tracking_stats.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>User Tracking</span>
                </a>
                
                <?php if (isset($_SESSION['admin_level']) && $_SESSION['admin_level'] >= 2): // Advanced options for higher-level admins ?>
                <div class="premium-sidebar-heading">Advanced</div>
                <a href="settings.php" class="premium-sidebar-item <?php echo $current_page === 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <?php endif; ?>
            </div>
            <div class="premium-sidebar-footer">
                <div>Logged in as: <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="premium-content">
            <!-- Top Navigation Bar -->
            <div class="premium-topbar">
                <button id="sidebar-toggle" class="premium-toggle-btn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="premium-topbar-title">
                    <?php echo $page_title; ?>
                </div>
                
                <div class="premium-user-menu">
                    <div class="premium-user-info">
                        <div class="premium-user-name"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></div>
                        <div class="premium-user-role">Administrator</div>
                    </div>
                    
                    <a href="logout.php" class="premium-btn-outline premium-btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Main Content Area -->
            <div class="premium-main">
                <!-- Content will be inserted here -->
            </div>
        </div>
    </div>
</body>
</html> 