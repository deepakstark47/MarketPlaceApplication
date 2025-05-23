<?php
/**
 * Premium Tracking Statistics Dashboard
 * 
 * Netflix-inspired premium design with luxury red and black theme
 */

// Initialize admin portal
require_once __DIR__ . '/admin_init.php';

// Include tracking helper
require_once '../includes/tracking_helper.php';

// Set the page title
$page_title = "Premium Tracking Analytics";

// Get time period from query parameters or default to 7 days
$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
$valid_periods = [1, 7, 30, 90];
if (!in_array($days, $valid_periods)) {
    $days = 7;
}

// Get tracking statistics
$stats = getSiteVisitStats($days);

// Get company logos
$company_logos = [
    1 => '../images/logos/techtrend_logo.png',
    2 => '../images/logos/datasphere_logo.png',
    3 => '../images/logos/cloudpeak_logo.png'
];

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

// Include only the necessary CSS for this premium page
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
    
    <!-- Premium Tracking CSS -->
    <link rel="stylesheet" href="css/tracking-premium.css">
</head>
<body class="premium-tracking">
    <!-- Premium Navigation Bar -->
    <div class="premium-container">
        <div class="premium-nav">
            <div class="brand">
                <a href="dashboard.php" class="premium-btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <h2>Premium Analytics</h2>
            </div>
            <div class="user-info">
                <span class="text-muted">Logged in as: </span>
                <span><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
            </div>
        </div>
        
        <!-- Header With Title -->
        <div class="premium-header">
            <h1><i class="fas fa-chart-line"></i> User Tracking Analytics</h1>
            <div class="premium-actions">
                <a href="#" class="premium-btn-outline" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </a>
                <a href="user_tracking_report.php" class="premium-btn">
                    <i class="fas fa-file-export"></i> Export Data
                </a>
            </div>
        </div>
        
        <!-- Time Period Selector -->
        <div class="period-selector">
            <a href="?days=1" class="<?php echo $days == 1 ? 'active' : ''; ?>">Today</a>
            <a href="?days=7" class="<?php echo $days == 7 ? 'active' : ''; ?>">7 Days</a>
            <a href="?days=30" class="<?php echo $days == 30 ? 'active' : ''; ?>">30 Days</a>
            <a href="?days=90" class="<?php echo $days == 90 ? 'active' : ''; ?>">90 Days</a>
        </div>
        
        <!-- Stats Overview Cards -->
        <div class="stat-cards">
            <div class="stat-card">
                <h3>Total Visits</h3>
                <p class="value"><?php echo number_format($stats['total']['total_visits'] ?? 0); ?></p>
                <p class="period">Past <?php echo $days; ?> days</p>
                <div class="icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <h3>Logged-in Users</h3>
                <p class="value"><?php echo number_format($stats['total']['unique_users'] ?? 0); ?></p>
                <p class="period">Unique users</p>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <h3>Guest Visitors</h3>
                <p class="value"><?php echo number_format($stats['total']['unique_guests'] ?? 0); ?></p>
                <p class="period">Anonymous visitors</p>
                <div class="icon">
                    <i class="fas fa-user-secret"></i>
                </div>
            </div>
        </div>
        
        <!-- Company Visits Panel -->
        <div class="data-panel">
            <div class="panel-header">
                <h3><i class="fas fa-building"></i> Company Visit Statistics</h3>
            </div>
            <div class="panel-body">
                <?php if (empty($stats['companies'])): ?>
                    <div style="padding: 20px; color: var(--netflix-light-gray);">No company visit data available for this time period.</div>
                <?php else: ?>
                    <table class="premium-table">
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
                                $percentage = ($company['visit_count'] / $total_company_visits) * 100;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($company['company_name']); ?></td>
                                    <td><?php echo number_format($company['visit_count']); ?></td>
                                    <td>
                                        <?php echo round($percentage, 1) . '%'; ?>
                                        <div class="progress-thin">
                                            <div class="progress-bar" style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Popular Products Panel -->
        <div class="data-panel">
            <div class="panel-header">
                <h3><i class="fas fa-box-open"></i> Most Viewed Products</h3>
            </div>
            <div class="panel-body">
                <?php if (empty($stats['products'])): ?>
                    <div style="padding: 20px; color: var(--netflix-light-gray);">No product visit data available for this time period.</div>
                <?php else: ?>
                    <table class="premium-table">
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
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Activity Panel -->
        <div class="data-panel">
            <div class="panel-header">
                <h3><i class="fas fa-history"></i> Recent User Activity</h3>
            </div>
            <div class="panel-body">
                <?php if (empty($recent_activity)): ?>
                    <div style="padding: 20px; color: var(--netflix-light-gray);">No recent activity data available.</div>
                <?php else: ?>
                    <div class="activity-list">
                        <?php foreach ($recent_activity as $activity): ?>
                            <div class="activity-item">
                                <div class="time">
                                    <?php echo date('M d, g:i A', strtotime($activity['visited_at'])); ?>
                                </div>
                                <div class="activity-user">
                                    <?php if ($activity['user_id']): ?>
                                        <a href="user_details.php?id=<?php echo $activity['user_id']; ?>">
                                            <?php echo htmlspecialchars($activity['username']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Guest</span>
                                    <?php endif; ?>
                                </div>
                                <div class="activity-page">
                                    <?php echo htmlspecialchars($activity['page_title'] ?: basename($activity['page_url'])); ?>
                                </div>
                                <div class="activity-company">
                                    <?php if ($activity['company_id']): ?>
                                        <?php echo htmlspecialchars($activity['company_name']); ?>
                                    <?php else: ?>
                                        MarketPlace
                                    <?php endif; ?>
                                </div>
                                <div class="activity-product">
                                    <?php if ($activity['product_id']): ?>
                                        <?php echo htmlspecialchars($activity['product_name'] ?: 'Product #' . $activity['product_id']); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Simple Footer -->
    <div style="background-color: var(--netflix-black); text-align: center; padding: 20px; color: var(--netflix-light-gray); font-size: 12px;">
        <p>Premium Tracking Analytics Dashboard &copy; <?php echo date('Y'); ?> Marketplace Admin</p>
    </div>
    
    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Add any additional JavaScript for interactivity here
        
        // Example: Animated entrance for stat cards
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    
                    // Trigger reflow
                    void card.offsetWidth;
                    
                    // Apply transition
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html> 