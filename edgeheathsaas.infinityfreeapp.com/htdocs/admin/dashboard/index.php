<?php
// Start the session
session_start();

// Include necessary files
require_once '../../db_config.php';
require_once '../../user_service.php';
require_once '../../product_service.php';
require_once '../../config/site_config.php';

// Create services
$userService = new UserService();
$productService = new ProductService();

// Check if user is logged in and is admin
if (!$userService->isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: ../../login.php");
    exit;
}

$currentUser = $userService->getCurrentUser();
if (!isset($currentUser['is_admin']) || !$currentUser['is_admin']) {
    // Redirect to home page if not an admin
    header("Location: ../../index.php");
    exit;
}

// Get analytics data
$totalProducts = count($productService->getAllProducts());
$topRatedProducts = $productService->getTopRatedProducts(5);
$mostVisitedProducts = $productService->getMostVisitedProducts(5);
$recentSalesInquiries = $productService->getSalesInquiries(5);

// Get monthly sales data for charts
function getMonthlyDataStats() {
    $conn = getDBConnection();
    
    // This is a placeholder query - in a real application, you would query actual sales/visitor data
    $monthlyData = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        'visitors' => [1200, 1900, 2100, 2500, 2800, 3100, 3400, 3700, 3900, 4200, 4500, 4800],
        'inquiries' => [85, 120, 140, 160, 185, 190, 210, 220, 240, 250, 270, 290],
        'conversions' => [28, 40, 45, 52, 60, 65, 72, 78, 82, 88, 95, 105]
    ];
    
    return $monthlyData;
}

$monthlyStats = getMonthlyDataStats();

// Get product category distribution for pie chart
function getProductCategoryDistribution() {
    $conn = getDBConnection();
    
    try {
        $stmt = $conn->query("
            SELECT category, COUNT(*) as count 
            FROM company_b_products 
            GROUP BY category 
            ORDER BY count DESC
        ");
        
        $categories = [];
        $counts = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = $row['category'] ?: 'Uncategorized';
            $counts[] = $row['count'];
        }
        
        return [
            'categories' => $categories,
            'counts' => $counts
        ];
    } catch (PDOException $e) {
        // Return placeholder data if query fails
        return [
            'categories' => ['Analytics', 'Visualization', 'Integration', 'AI/ML', 'Consulting'],
            'counts' => [12, 8, 6, 5, 4]
        ];
    }
}

$categoryData = getProductCategoryDistribution();

// Page title
$pageTitle = "Admin Dashboard - " . getConfig('site_title', 'FutureEdge Health');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: calc(100vh - 60px);
        }
        
        .sidebar {
            background-color: var(--primary-color);
            color: white;
            padding: 30px 0;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h3 {
            color: white;
            margin: 0;
            font-size: 1.2rem;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a.active,
        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--secondary-color);
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .dashboard-content {
            padding: 30px;
            background-color: var(--body-bg);
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .dashboard-header h1 {
            margin: 0;
            font-size: 2rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .dashboard-header h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background-color: var(--secondary-color);
        }
        
        .dashboard-actions {
            display: flex;
            gap: 10px;
        }
        
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
        }
        
        .products-icon {
            background-color: rgba(90, 40, 125, 0.1);
            color: var(--primary-color);
        }
        
        .users-icon {
            background-color: rgba(11, 188, 208, 0.1);
            color: var(--secondary-color);
        }
        
        .reviews-icon {
            background-color: rgba(160, 79, 251, 0.1);
            color: var(--accent-color);
        }
        
        .sales-icon {
            background-color: rgba(0, 186, 136, 0.1);
            color: var(--success-color);
        }
        
        .stat-info h3 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            margin: 0;
            color: var(--text-color-light);
            font-size: 0.9rem;
        }
        
        .chart-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-header h2 {
            margin: 0;
            font-size: 1.3rem;
        }
        
        .chart-header .chart-actions {
            display: flex;
            gap: 10px;
        }
        
        .chart-filter {
            padding: 6px 12px;
            font-size: 0.9rem;
            border-radius: var(--border-radius);
            border: 1px solid rgba(0, 0, 0, 0.1);
            background-color: white;
            font-family: var(--font-main);
        }
        
        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .table-header h2 {
            margin: 0;
            font-size: 1.3rem;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .data-table th {
            font-weight: 600;
            color: var(--primary-color);
            background-color: rgba(90, 40, 125, 0.05);
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover td {
            background-color: rgba(90, 40, 125, 0.02);
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-new {
            background-color: rgba(11, 188, 208, 0.1);
            color: var(--secondary-color);
        }
        
        .status-in-progress {
            background-color: rgba(245, 183, 0, 0.1);
            color: var(--warning-color);
        }
        
        .status-completed {
            background-color: rgba(0, 186, 136, 0.1);
            color: var(--success-color);
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-btn {
            padding: 4px 8px;
            border-radius: var(--border-radius);
            border: none;
            background-color: var(--primary-color-light);
            color: var(--primary-color);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        @media (max-width: 992px) {
            .stat-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .stat-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../../navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="../products.php"><i class="fas fa-cube"></i> Products</a></li>
                <li><a href="../users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="../inquiries.php"><i class="fas fa-envelope"></i> Inquiries</a></li>
                <li><a href="../reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
                <li><a href="../settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>
        
        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Analytics Dashboard</h1>
                <div class="dashboard-actions">
                    <button class="btn btn-small"><i class="fas fa-download"></i> Export Report</button>
                    <button class="btn btn-small btn-primary"><i class="fas fa-sync-alt"></i> Refresh Data</button>
                </div>
            </div>
            
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-icon products-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalProducts; ?></h3>
                        <p>Total Products</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon users-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>245</h3>
                        <p>Active Users</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon reviews-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>128</h3>
                        <p>New Reviews</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon sales-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="stat-info">
                        <h3>432</h3>
                        <p>Sales Inquiries</p>
                    </div>
                </div>
            </div>
            
            <div class="charts-row">
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Monthly Performance</h2>
                        <div class="chart-actions">
                            <select class="chart-filter" id="performance-chart-type">
                                <option value="visitors">Visitors</option>
                                <option value="inquiries">Inquiries</option>
                                <option value="conversions">Conversions</option>
                            </select>
                            <select class="chart-filter" id="performance-time-period">
                                <option value="12">Last 12 Months</option>
                                <option value="6">Last 6 Months</option>
                                <option value="3">Last 3 Months</option>
                            </select>
                        </div>
                    </div>
                    <canvas id="performanceChart" height="300"></canvas>
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Product Categories</h2>
                        <div class="chart-actions">
                            <select class="chart-filter" id="category-chart-type">
                                <option value="doughnut">Doughnut</option>
                                <option value="pie">Pie</option>
                            </select>
                        </div>
                    </div>
                    <canvas id="categoryChart" height="300"></canvas>
                </div>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h2>Recent Sales Inquiries</h2>
                    <a href="../inquiries.php" class="btn btn-small">View All</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Product</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentSalesInquiries as $inquiry): ?>
                        <tr>
                            <td>#<?php echo $inquiry['inquiry_id']; ?></td>
                            <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                            <td><?php echo htmlspecialchars($inquiry['product_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                            <td>
                                <?php 
                                $statusClass = '';
                                switch($inquiry['status']) {
                                    case 'new':
                                        $statusClass = 'status-new';
                                        break;
                                    case 'in_progress':
                                        $statusClass = 'status-in-progress';
                                        break;
                                    case 'completed':
                                        $statusClass = 'status-completed';
                                        break;
                                }
                                ?>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $inquiry['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn"><i class="fas fa-eye"></i></button>
                                    <button class="action-btn"><i class="fas fa-edit"></i></button>
                                    <button class="action-btn"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h2>Top Products</h2>
                    <a href="../products.php" class="btn btn-small">Manage Products</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Rating</th>
                            <th>Visits</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topRatedProducts as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <?php 
                                $rating = isset($product['average_rating']) ? $product['average_rating'] : 0;
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $rating) {
                                        echo '<i class="fas fa-star" style="color: #f5b700;"></i>';
                                    } else if ($i - 0.5 <= $rating) {
                                        echo '<i class="fas fa-star-half-alt" style="color: #f5b700;"></i>';
                                    } else {
                                        echo '<i class="far fa-star" style="color: #f5b700;"></i>';
                                    }
                                }
                                ?>
                                <span style="margin-left: 5px;"><?php echo isset($product['review_count']) ? "({$product['review_count']})" : "(0)"; ?></span>
                            </td>
                            <td><?php echo isset($product['visit_count']) ? $product['visit_count'] : 0; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn"><i class="fas fa-eye"></i></button>
                                    <button class="action-btn"><i class="fas fa-edit"></i></button>
                                    <button class="action-btn"><i class="fas fa-chart-line"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php include '../../footer.php'; ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            
            const monthlyData = <?php echo json_encode($monthlyStats); ?>;
            
            const performanceChart = new Chart(performanceCtx, {
                type: 'line',
                data: {
                    labels: monthlyData.labels,
                    datasets: [{
                        label: 'Visitors',
                        data: monthlyData.visitors,
                        borderColor: '#5a287d',
                        backgroundColor: 'rgba(90, 40, 125, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
            
            // Category Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            
            const categoryData = <?php echo json_encode($categoryData); ?>;
            
            const categoryChart = new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryData.categories,
                    datasets: [{
                        data: categoryData.counts,
                        backgroundColor: [
                            '#5a287d',
                            '#0bbcd0',
                            '#a04ffb',
                            '#00ba88',
                            '#f5b700',
                            '#ff5a5a'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                }
            });
            
            // Handle performance chart type change
            document.getElementById('performance-chart-type').addEventListener('change', function() {
                const chartType = this.value;
                let newData;
                let newLabel;
                
                switch(chartType) {
                    case 'visitors':
                        newData = monthlyData.visitors;
                        newLabel = 'Visitors';
                        break;
                    case 'inquiries':
                        newData = monthlyData.inquiries;
                        newLabel = 'Inquiries';
                        break;
                    case 'conversions':
                        newData = monthlyData.conversions;
                        newLabel = 'Conversions';
                        break;
                }
                
                performanceChart.data.datasets[0].data = newData;
                performanceChart.data.datasets[0].label = newLabel;
                performanceChart.update();
            });
            
            // Handle performance time period change
            document.getElementById('performance-time-period').addEventListener('change', function() {
                const months = parseInt(this.value);
                const newLabels = monthlyData.labels.slice(-months);
                const chartType = document.getElementById('performance-chart-type').value;
                
                let newData;
                switch(chartType) {
                    case 'visitors':
                        newData = monthlyData.visitors.slice(-months);
                        break;
                    case 'inquiries':
                        newData = monthlyData.inquiries.slice(-months);
                        break;
                    case 'conversions':
                        newData = monthlyData.conversions.slice(-months);
                        break;
                }
                
                performanceChart.data.labels = newLabels;
                performanceChart.data.datasets[0].data = newData;
                performanceChart.update();
            });
            
            // Handle category chart type change
            document.getElementById('category-chart-type').addEventListener('change', function() {
                categoryChart.config.type = this.value;
                categoryChart.update();
            });
        });
    </script>
</body>
</html> 