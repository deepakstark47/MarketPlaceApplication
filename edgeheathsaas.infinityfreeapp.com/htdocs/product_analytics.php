<?php
// Start session
session_start();

// Include necessary files
require_once 'db_config.php';
require_once 'product_service.php';
require_once 'user_service.php';

// Initialize services
$productService = new ProductService();
$userService = new UserService();

// Check if user is logged in
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get product ID from URL parameter
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Redirect if no product ID provided
if ($productId === 0) {
    header("Location: products.php");
    exit;
}

// Get product data
$product = $productService->getProductById($productId);

// Redirect if product not found
if (!$product) {
    header("Location: products.php");
    exit;
}

// Track product visit for all users (logged in and guests)
$user_id = $isLoggedIn ? $currentUser['user_id'] : null;
$productService->trackProductVisit($productId, $user_id);

// Get product reviews
$reviews = $productService->getProductReviews($productId);
$ratingStats = $productService->getProductAverageRating($productId);

// Mock analytics data for the product - in a real application, this would come from the database
function getProductAnalytics($productId) {
    // Placeholder function to generate analytics data
    // In a real application, this would query the actual data from the database
    
    $currentMonth = date('n');
    $currentYear = date('Y');
    
    // Generate 12 months of data
    $months = [];
    $views = [];
    $inquiries = [];
    $conversionRate = [];
    
    // Go back 11 months from current month
    for ($i = 11; $i >= 0; $i--) {
        $monthNum = ($currentMonth - $i > 0) ? $currentMonth - $i : $currentMonth - $i + 12;
        $yearNum = ($currentMonth - $i > 0) ? $currentYear : $currentYear - 1;
        $monthName = date('M', mktime(0, 0, 0, $monthNum, 1, $yearNum));
        
        $months[] = $monthName;
        
        // Generate some random but plausible data, with an upward trend
        $baseViews = 50 + (10 * (12 - $i)); // Base views with growth trend
        $randomViews = rand(-10, 20); // Random variations
        $monthViews = max(5, $baseViews + $randomViews);
        $views[] = $monthViews;
        
        $baseInquiries = max(2, intval($monthViews * (rand(8, 15) / 100))); // 8-15% of views become inquiries
        $inquiries[] = $baseInquiries;
        
        $conversionRate[] = round(($baseInquiries / $monthViews) * 100, 1); // Calculate conversion rate
    }
    
    // Demographics data - age groups
    $ageGroups = ['18-24', '25-34', '35-44', '45-54', '55-64', '65+'];
    $ageDistribution = [15, 32, 28, 15, 7, 3]; // Percentages
    
    // Geographic data - top regions
    $regions = ['North America', 'Europe', 'Asia Pacific', 'Latin America', 'Africa', 'Middle East'];
    $regionDistribution = [45, 25, 15, 8, 4, 3]; // Percentages
    
    // Device usage
    $devices = ['Desktop', 'Mobile', 'Tablet'];
    $deviceDistribution = [58, 36, 6]; // Percentages
    
    // Related products interest
    $relatedProductsData = [
        ['label' => 'Data Visualization Suite', 'value' => 42],
        ['label' => 'Analytics Dashboard Pro', 'value' => 38],
        ['label' => 'Machine Learning Platform', 'value' => 25],
        ['label' => 'Data Integration Tools', 'value' => 22],
        ['label' => 'Real-time Analytics API', 'value' => 18]
    ];
    
    return [
        'monthly' => [
            'labels' => $months,
            'views' => $views,
            'inquiries' => $inquiries,
            'conversionRate' => $conversionRate
        ],
        'demographics' => [
            'age' => [
                'labels' => $ageGroups,
                'data' => $ageDistribution
            ],
            'regions' => [
                'labels' => $regions,
                'data' => $regionDistribution
            ],
            'devices' => [
                'labels' => $devices,
                'data' => $deviceDistribution
            ]
        ],
        'relatedProducts' => $relatedProductsData,
        'keyMetrics' => [
            'totalViews' => array_sum($views),
            'avgViewsPerMonth' => round(array_sum($views) / count($views)),
            'totalInquiries' => array_sum($inquiries),
            'avgConversionRate' => round(array_sum($conversionRate) / count($conversionRate), 1),
            'peakMonth' => $months[array_search(max($views), $views)],
            'growthRate' => round(((end($views) - $views[0]) / $views[0]) * 100, 1)
        ]
    ];
}

$analytics = getProductAnalytics($productId);

// Page title
$pageTitle = "Product Analytics: " . htmlspecialchars($product['name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - DataSphere Solutions</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .analytics-container {
            padding: 40px 0;
        }
        
        .analytics-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .analytics-header h1 {
            margin: 0;
        }
        
        .product-info {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .product-image {
            width: 300px;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        
        .product-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .product-details {
            flex: 1;
        }
        
        .product-category {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 10px;
            display: inline-block;
            background-color: var(--secondary-color-light);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 15px 0;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .product-rating .stars {
            color: #f5b700;
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .product-rating .count {
            color: var(--text-color-light);
            font-size: 0.9rem;
        }
        
        .metrics-row {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin-bottom: 40px;
        }
        
        .metric-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }
        
        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        
        .metric-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
            line-height: 1.2;
        }
        
        .metric-label {
            font-size: 0.85rem;
            color: var(--text-color-light);
            font-weight: 500;
        }
        
        .metric-badge {
            display: inline-flex;
            align-items: center;
            background-color: var(--success-color);
            color: white;
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 12px;
            margin-top: 5px;
            font-weight: 600;
        }
        
        .metric-badge.negative {
            background-color: var(--danger-color);
        }
        
        .metric-badge i {
            font-size: 0.7rem;
            margin-right: 3px;
        }
        
        .charts-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .chart-container {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            padding: 20px;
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
        
        .demographics-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .related-products {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            padding: 20px;
            margin-bottom: 40px;
        }
        
        .related-product-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .related-product-item:last-child {
            border-bottom: none;
        }
        
        .related-product-name {
            font-weight: 500;
            color: var(--primary-color);
        }
        
        .related-product-bar {
            flex: 1;
            margin: 0 20px;
            height: 10px;
            background-color: var(--primary-color-light);
            border-radius: 5px;
            position: relative;
            overflow: hidden;
        }
        
        .related-product-bar-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background-color: var(--primary-color);
            border-radius: 5px;
        }
        
        .related-product-value {
            font-weight: 600;
            color: var(--primary-color);
            min-width: 50px;
            text-align: right;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        @media (max-width: 992px) {
            .metrics-row {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .charts-row {
                grid-template-columns: 1fr;
            }
            
            .demographics-row {
                grid-template-columns: 1fr;
            }
            
            .product-info {
                flex-direction: column;
            }
            
            .product-image {
                width: 100%;
                max-width: 400px;
            }
        }
        
        @media (max-width: 768px) {
            .metrics-row {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <main class="analytics-container">
        <div class="container">
            <div class="analytics-header">
                <h1>Product Analytics</h1>
                <div class="header-actions">
                    <button class="btn btn-small"><i class="fas fa-download"></i> Export</button>
                    <button class="btn btn-small btn-primary"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
            </div>
            
            <div class="product-info">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-details">
                    <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <div class="product-rating">
                        <div class="stars">
                            <?php
                            $rating = isset($ratingStats['average_rating']) ? $ratingStats['average_rating'] : 0;
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } else if ($i - 0.5 <= $rating) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                        <div class="count"><?php echo isset($ratingStats['review_count']) ? $ratingStats['review_count'] : 0; ?> reviews</div>
                    </div>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    
                    <div class="action-buttons">
                        <a href="product_data.php?id=<?php echo $productId; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Product</a>
                        <?php if ($isLoggedIn && isset($currentUser['is_admin']) && $currentUser['is_admin']): ?>
                        <a href="admin/products/edit.php?id=<?php echo $productId; ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Product</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="metrics-row">
                <div class="metric-card">
                    <div class="metric-value"><?php echo number_format($analytics['keyMetrics']['totalViews']); ?></div>
                    <div class="metric-label">Total Views</div>
                </div>
                
                <div class="metric-card">
                    <div class="metric-value"><?php echo number_format($analytics['keyMetrics']['avgViewsPerMonth']); ?></div>
                    <div class="metric-label">Avg Monthly Views</div>
                </div>
                
                <div class="metric-card">
                    <div class="metric-value"><?php echo number_format($analytics['keyMetrics']['totalInquiries']); ?></div>
                    <div class="metric-label">Total Inquiries</div>
                </div>
                
                <div class="metric-card">
                    <div class="metric-value"><?php echo $analytics['keyMetrics']['avgConversionRate']; ?>%</div>
                    <div class="metric-label">Conversion Rate</div>
                    <?php if ($analytics['keyMetrics']['avgConversionRate'] > 10): ?>
                    <div class="metric-badge"><i class="fas fa-arrow-up"></i> Above Avg</div>
                    <?php else: ?>
                    <div class="metric-badge negative"><i class="fas fa-arrow-down"></i> Below Avg</div>
                    <?php endif; ?>
                </div>
                
                <div class="metric-card">
                    <div class="metric-value"><?php echo $analytics['keyMetrics']['peakMonth']; ?></div>
                    <div class="metric-label">Peak Month</div>
                </div>
                
                <div class="metric-card">
                    <div class="metric-value"><?php echo $analytics['keyMetrics']['growthRate']; ?>%</div>
                    <div class="metric-label">Growth Rate</div>
                    <?php if ($analytics['keyMetrics']['growthRate'] > 0): ?>
                    <div class="metric-badge"><i class="fas fa-arrow-up"></i> Positive</div>
                    <?php else: ?>
                    <div class="metric-badge negative"><i class="fas fa-arrow-down"></i> Negative</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="charts-row">
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Performance Trends</h2>
                        <div class="chart-actions">
                            <select class="chart-filter" id="performance-metric">
                                <option value="views">Views</option>
                                <option value="inquiries">Inquiries</option>
                                <option value="conversion">Conversion Rate</option>
                            </select>
                            <select class="chart-filter" id="time-period">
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
                        <h2>Related Products Interest</h2>
                    </div>
                    <div class="related-products">
                        <?php foreach ($analytics['relatedProducts'] as $relatedProduct): ?>
                        <div class="related-product-item">
                            <div class="related-product-name"><?php echo htmlspecialchars($relatedProduct['label']); ?></div>
                            <div class="related-product-bar">
                                <div class="related-product-bar-fill" style="width: <?php echo $relatedProduct['value'] * 2; ?>%"></div>
                            </div>
                            <div class="related-product-value"><?php echo $relatedProduct['value']; ?>%</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="demographics-row">
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Age Demographics</h2>
                    </div>
                    <canvas id="ageChart" height="260"></canvas>
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Geographic Distribution</h2>
                    </div>
                    <canvas id="regionChart" height="260"></canvas>
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h2>Device Usage</h2>
                    </div>
                    <canvas id="deviceChart" height="260"></canvas>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get analytics data from PHP
            const analyticsData = <?php echo json_encode($analytics); ?>;
            
            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            
            const performanceChart = new Chart(performanceCtx, {
                type: 'line',
                data: {
                    labels: analyticsData.monthly.labels,
                    datasets: [{
                        label: 'Product Views',
                        data: analyticsData.monthly.views,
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
            
            // Age Demographics Chart
            const ageCtx = document.getElementById('ageChart').getContext('2d');
            
            const ageChart = new Chart(ageCtx, {
                type: 'bar',
                data: {
                    labels: analyticsData.demographics.age.labels,
                    datasets: [{
                        label: 'Age Distribution',
                        data: analyticsData.demographics.age.data,
                        backgroundColor: [
                            'rgba(90, 40, 125, 0.7)',
                            'rgba(90, 40, 125, 0.8)',
                            'rgba(90, 40, 125, 0.9)',
                            'rgba(90, 40, 125, 1)',
                            'rgba(90, 40, 125, 0.6)',
                            'rgba(90, 40, 125, 0.5)'
                        ],
                        borderColor: 'rgba(90, 40, 125, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
            
            // Geographic Distribution Chart
            const regionCtx = document.getElementById('regionChart').getContext('2d');
            
            const regionChart = new Chart(regionCtx, {
                type: 'pie',
                data: {
                    labels: analyticsData.demographics.regions.labels,
                    datasets: [{
                        data: analyticsData.demographics.regions.data,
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
                            labels: {
                                boxWidth: 12,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
            
            // Device Usage Chart
            const deviceCtx = document.getElementById('deviceChart').getContext('2d');
            
            const deviceChart = new Chart(deviceCtx, {
                type: 'doughnut',
                data: {
                    labels: analyticsData.demographics.devices.labels,
                    datasets: [{
                        data: analyticsData.demographics.devices.data,
                        backgroundColor: [
                            '#5a287d',
                            '#0bbcd0',
                            '#a04ffb'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
            
            // Handle performance metric change
            document.getElementById('performance-metric').addEventListener('change', function() {
                const metric = this.value;
                let newData;
                let newLabel;
                
                switch(metric) {
                    case 'views':
                        newData = analyticsData.monthly.views;
                        newLabel = 'Product Views';
                        break;
                    case 'inquiries':
                        newData = analyticsData.monthly.inquiries;
                        newLabel = 'Product Inquiries';
                        break;
                    case 'conversion':
                        newData = analyticsData.monthly.conversionRate;
                        newLabel = 'Conversion Rate (%)';
                        break;
                }
                
                performanceChart.data.datasets[0].data = newData;
                performanceChart.data.datasets[0].label = newLabel;
                performanceChart.update();
            });
            
            // Handle time period change
            document.getElementById('time-period').addEventListener('change', function() {
                const months = parseInt(this.value);
                const newLabels = analyticsData.monthly.labels.slice(-months);
                const metric = document.getElementById('performance-metric').value;
                
                let newData;
                switch(metric) {
                    case 'views':
                        newData = analyticsData.monthly.views.slice(-months);
                        break;
                    case 'inquiries':
                        newData = analyticsData.monthly.inquiries.slice(-months);
                        break;
                    case 'conversion':
                        newData = analyticsData.monthly.conversionRate.slice(-months);
                        break;
                }
                
                performanceChart.data.labels = newLabels;
                performanceChart.data.datasets[0].data = newData;
                performanceChart.update();
            });
        });
    </script>
</body>
</html> 