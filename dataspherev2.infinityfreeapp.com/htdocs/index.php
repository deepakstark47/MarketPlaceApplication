<?php
// Start the session for product tracking
session_start();

// Include product service for products display and site config
require_once 'config/site_config.php';
require_once 'product_service.php';
$productService = new ProductService();

// Get most visited and top rated products
$mostVisitedProducts = $productService->getMostVisitedProducts(3);
$topRatedProducts = $productService->getTopRatedProducts(3);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $config['company_name']; ?> - <?php echo $config['company_description']; ?></title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/theme-enhancements.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Hero section */
        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
            color: white;
            padding: 100px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            z-index: 0;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            z-index: 0;
        }
        
        .hero .container {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 30px;
            color: white;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .hero-btn {
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .hero-btn i {
            margin-right: 10px;
        }
        
        .hero-btn-primary {
            background-color: var(--secondary-color);
            color: white;
            border: none;
        }
        
        .hero-btn-primary:hover {
            background-color: var(--secondary-color-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .hero-btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.7);
        }
        
        .hero-btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Features section */
        .features-section {
            padding: 80px 0;
            background-color: var(--light-color);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }
        
        .section-title h2 {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: var(--text-color-light);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 30px;
            position: relative;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background-color: var(--primary-color-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: var(--primary-color);
            font-size: 30px;
            transition: var(--transition);
        }
        
        .feature-card:hover .feature-icon {
            background-color: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }
        
        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .feature-description {
            color: var(--text-color-light);
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        /* Products section */
        .products-section {
            padding: 80px 0;
            background-color: var(--body-bg);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .product-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .product-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transition: var(--transition);
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-info h3 {
            margin-top: 0;
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .product-info p {
            color: var(--text-color-light);
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        /* Call to action section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-color-dark) 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: white;
            font-weight: 700;
        }
        
        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .cta-btn {
            background-color: white;
            color: var(--secondary-color);
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--border-radius);
            transition: var(--transition);
            display: inline-block;
            border: 2px solid white;
        }
        
        .cta-btn:hover {
            background-color: transparent;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-btn {
                width: 100%;
            }
            
            .features-grid, .products-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .cta-content h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>Transform Your Data into Strategic Insights</h1>
            <p>Advanced analytics solutions to unlock the hidden value in your enterprise data</p>
            
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-secondary">
                    <i class="fas fa-chart-pie"></i> Explore Products
                </a>
                <a href="contact_sales.php" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Contact Sales
                </a>
            </div>
        </div>
    </header>
    
    <!-- Key Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="data-grid">
                <div class="data-card">
                    <div class="data-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="data-value">97%</div>
                    <div class="data-label">Client ROI Improvement</div>
                </div>
                
                <div class="data-card">
                    <div class="data-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="data-value">15PB+</div>
                    <div class="data-label">Data Processed Monthly</div>
                </div>
                
                <div class="data-card">
                    <div class="data-icon">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="data-value">99.99%</div>
                    <div class="data-label">Platform Uptime</div>
                </div>
                
                <div class="data-card">
                    <div class="data-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="data-value">250+</div>
                    <div class="data-label">Enterprise Clients</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Solutions Section -->
    <section class="solutions-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Data Solutions</h2>
                <p>Comprehensive end-to-end data analytics solutions for modern enterprises</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Real-time Analytics</h3>
                    <p>Monitor business performance with live data streams and real-time analysis. Respond instantly to emerging trends and make timely decisions with up-to-the-second insights.</p>
                    <a href="services.php#analytics" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h3>Predictive Modeling</h3>
                    <p>Anticipate future trends and outcomes using advanced statistical models and machine learning algorithms that analyze historical patterns to forecast business performance.</p>
                    <a href="services.php#analytics" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <h3>Data Warehousing</h3>
                    <p>Consolidate data from disparate sources into a centralized repository optimized for analytics and reporting, creating a single source of truth for your organization.</p>
                    <a href="services.php#integration" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Intelligent Automation</h3>
                    <p>Automate complex analytical workflows and business processes using AI-driven solutions that adapt and improve over time, increasing efficiency and reducing operational costs.</p>
                    <a href="services.php#ai" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3>Custom Dashboards</h3>
                    <p>Access intuitive, interactive visualizations tailored to your specific business needs, providing stakeholders with clear insights into KPIs and performance metrics.</p>
                    <a href="services.php#visualization" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Data Strategy Consulting</h3>
                    <p>Work with our expert consultants to develop a comprehensive data strategy aligned with your business objectives, ensuring maximum value from your data investments.</p>
                    <a href="services.php#consulting" class="btn btn-small">Learn More</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Featured Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Explore our most popular data analytics solutions</p>
            </div>
            
            <div class="product-grid">
                <?php foreach ($topRatedProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="product-rating">
                            <?php
                            $rating = isset($product['average_rating']) ? floor($product['average_rating']) : 0;
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                            <span>(<?php echo isset($product['review_count']) ? $product['review_count'] : 0; ?> reviews)</span>
                        </div>
                        <a href="product_data.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center" style="margin-top: 40px;">
                <a href="products.php" class="btn btn-secondary">View All Products</a>
            </div>
        </div>
    </section>
    
    <!-- Case Studies Section -->
    <section class="case-studies-section">
        <div class="container">
            <div class="section-title">
                <h2>Client Success Stories</h2>
                <p>See how our solutions have transformed businesses across industries</p>
            </div>
            
            <div class="chart-container">
                <div class="case-study">
                    <h3><i class="fas fa-building"></i> Global Retail Chain</h3>
                    <p>Implemented our Advanced Data Analytics Platform to optimize inventory management and improve demand forecasting accuracy by 37%, resulting in $4.2M annual cost savings.</p>
                    <div class="case-results">
                        <div class="result">
                            <span class="result-value">37%</span>
                            <span class="result-label">Improved Forecast Accuracy</span>
                        </div>
                        <div class="result">
                            <span class="result-value">$4.2M</span>
                            <span class="result-label">Annual Cost Savings</span>
                        </div>
                        <div class="result">
                            <span class="result-value">14%</span>
                            <span class="result-label">Reduced Stockouts</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="case-study">
                    <h3><i class="fas fa-heartbeat"></i> Healthcare Provider</h3>
                    <p>Deployed our Real-time Data Streaming platform to analyze patient data across 12 hospitals, enabling predictive intervention that reduced readmission rates by 23% and improved patient outcomes.</p>
                    <div class="case-results">
                        <div class="result">
                            <span class="result-value">23%</span>
                            <span class="result-label">Reduced Readmissions</span>
                        </div>
                        <div class="result">
                            <span class="result-value">18%</span>
                            <span class="result-label">Improved Care Efficiency</span>
                        </div>
                        <div class="result">
                            <span class="result-value">$7.1M</span>
                            <span class="result-label">Annual Savings</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center" style="margin-top: 40px;">
                <a href="about.php#case-studies" class="btn btn-secondary">View All Case Studies</a>
            </div>
        </div>
    </section>
    
    <!-- Data Visualization Demo Section -->
    <section class="visualization-section">
        <div class="container">
            <div class="section-title">
                <h2>Interactive Data Visualization</h2>
                <p>Experience the power of our data visualization capabilities</p>
            </div>
            
            <div class="visualization-wrapper">
                <div class="vis-controls">
                    <div class="vis-selector">
                        <button class="vis-btn active" data-chart="bar">Bar Chart</button>
                        <button class="vis-btn" data-chart="line">Line Chart</button>
                        <button class="vis-btn" data-chart="pie">Pie Chart</button>
                    </div>
                    <div class="vis-timeframe">
                        <select id="timeframe-select">
                            <option value="week">Last Week</option>
                            <option value="month" selected>Last Month</option>
                            <option value="quarter">Last Quarter</option>
                            <option value="year">Last Year</option>
                        </select>
                    </div>
                </div>
                
                <div class="chart-display">
                    <div id="visualization-container" class="active-chart"></div>
                </div>
                
                <div class="vis-metrics">
                    <div class="metric-card">
                        <div class="metric-value" id="metric-1">+24.8%</div>
                        <div class="metric-label">Growth Rate</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-value" id="metric-2">87.3%</div>
                        <div class="metric-label">Data Accuracy</div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-value" id="metric-3">$1.4M</div>
                        <div class="metric-label">Cost Savings</div>
                    </div>
                </div>
                
                <div class="vis-caption">
                    <p>This interactive demo showcases DataSphere's visualization capabilities. In your custom implementation, these charts would display your actual business data with full interactivity and real-time updates.</p>
                    <a href="services.php#visualization" class="btn btn-small">Learn More About Our Visualization Tools</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Transform Your Data Strategy?</h2>
            <p>Schedule a consultation with our data experts to discover how DataSphere Solutions can help you unlock the full potential of your data.</p>
            <a href="contact_sales.php" class="btn btn-primary btn-large">Request a Consultation</a>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
    
    <style>
        .stats-section {
            padding: 60px 0;
            background-color: white;
        }
        
        .solutions-section {
            padding: 80px 0;
            background-color: var(--light-color);
        }
        
        .products-section {
            padding: 80px 0;
            background-color: white;
        }
        
        .case-studies-section {
            padding: 80px 0;
            background-color: var(--light-color);
        }
        
        .text-center {
            text-align: center;
        }
        
        .case-study {
            padding: 20px;
        }
        
        .case-study h3 {
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .case-study h3 i {
            color: var(--secondary-color);
            margin-right: 10px;
        }
        
        .case-results {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .result {
            text-align: center;
            flex: 1;
        }
        
        .result-value {
            display: block;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .result-label {
            font-size: 0.9rem;
            color: var(--text-color-light);
            display: block;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .cta-section h2 {
            color: white;
            font-size: 2.2rem;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .btn-large {
            padding: 15px 30px;
            font-size: 1.1rem;
        }
        
        @media (max-width: 768px) {
            .case-results {
                flex-direction: column;
                gap: 20px;
            }
            
            .result {
                padding: 10px 0;
                border-bottom: 1px solid var(--primary-color-light);
            }
            
            .result:last-child {
                border-bottom: none;
            }
        }
    </style>
    
    <!-- Chart.js for data visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sample data for charts
            const barChartData = {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [65, 59, 80, 81, 56, 90],
                    backgroundColor: '#5a287d',
                    borderColor: '#5a287d',
                    borderWidth: 1
                }, {
                    label: 'Expenses',
                    data: [45, 39, 60, 51, 36, 60],
                    backgroundColor: '#0bbcd0',
                    borderColor: '#0bbcd0',
                    borderWidth: 1
                }]
            };
            
            const lineChartData = {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'User Growth',
                    data: [12, 19, 24, 39, 52, 68],
                    borderColor: '#5a287d',
                    backgroundColor: 'rgba(90, 40, 125, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Engagement',
                    data: [30, 45, 40, 50, 65, 75],
                    borderColor: '#0bbcd0',
                    backgroundColor: 'rgba(11, 188, 208, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            };
            
            const pieChartData = {
                labels: ['Analytics', 'Visualization', 'Consulting', 'Integration', 'AI/ML'],
                datasets: [{
                    data: [35, 25, 15, 15, 10],
                    backgroundColor: [
                        '#5a287d', 
                        '#0bbcd0', 
                        '#a04ffb', 
                        '#00ba88',
                        '#f5b700'
                    ],
                    borderWidth: 1
                }]
            };
            
            // Get the canvas context
            const ctx = document.getElementById('visualization-container').getContext('2d');
            
            // Create initial chart (bar chart)
            let activeChart = new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Monthly Performance Analysis'
                        }
                    }
                }
            });
            
            // Handle chart type switching
            const chartButtons = document.querySelectorAll('.vis-btn');
            chartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const chartType = this.getAttribute('data-chart');
                    
                    // Update active button
                    chartButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Destroy previous chart
                    activeChart.destroy();
                    
                    // Create new chart based on type
                    if (chartType === 'bar') {
                        activeChart = new Chart(ctx, {
                            type: 'bar',
                            data: barChartData,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'top',
                                    },
                                    title: {
                                        display: true,
                                        text: 'Monthly Performance Analysis'
                                    }
                                }
                            }
                        });
                    } else if (chartType === 'line') {
                        activeChart = new Chart(ctx, {
                            type: 'line',
                            data: lineChartData,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'top',
                                    },
                                    title: {
                                        display: true,
                                        text: 'Growth Trends Analysis'
                                    }
                                }
                            }
                        });
                    } else if (chartType === 'pie') {
                        activeChart = new Chart(ctx, {
                            type: 'pie',
                            data: pieChartData,
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'right',
                                    },
                                    title: {
                                        display: true,
                                        text: 'Service Distribution'
                                    }
                                }
                            }
                        });
                    }
                    
                    // Update metrics based on chart type
                    updateMetrics(chartType);
                });
            });
            
            // Handle timeframe changes
            document.getElementById('timeframe-select').addEventListener('change', function() {
                // In a real application, this would fetch new data based on the timeframe
                // For this demo, we'll just show a simple animation
                
                const activeChartType = document.querySelector('.vis-btn.active').getAttribute('data-chart');
                
                // Show loading state
                document.getElementById('visualization-container').style.opacity = 0.5;
                
                // Simulate data loading
                setTimeout(() => {
                    document.getElementById('visualization-container').style.opacity = 1;
                    updateMetrics(activeChartType);
                }, 800);
            });
            
            // Update metrics based on chart type
            function updateMetrics(chartType) {
                const metrics = {
                    'bar': {
                        metric1: '+24.8%',
                        metric2: '87.3%',
                        metric3: '$1.4M'
                    },
                    'line': {
                        metric1: '+32.1%',
                        metric2: '91.5%',
                        metric3: '$2.3M'
                    },
                    'pie': {
                        metric1: '+18.7%',
                        metric2: '94.2%',
                        metric3: '$3.1M'
                    }
                };
                
                // Update the metrics display
                document.getElementById('metric-1').textContent = metrics[chartType].metric1;
                document.getElementById('metric-2').textContent = metrics[chartType].metric2;
                document.getElementById('metric-3').textContent = metrics[chartType].metric3;
                
                // Animate the update
                const metricCards = document.querySelectorAll('.metric-card');
                metricCards.forEach(card => {
                    card.classList.add('pulse');
                    setTimeout(() => card.classList.remove('pulse'), 500);
                });
            }
        });
    </script>
</body>
</html>
