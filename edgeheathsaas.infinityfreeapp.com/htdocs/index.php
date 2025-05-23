<?php
// Start the session for product tracking
session_start();

// Include configuration and auto SSO check
require_once 'config/site_config.php';
include_once 'includes/auto_sso.php';

// Include product service for products display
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
    <title><?php echo $config['company_name']; ?> - <?php echo $config['company_slogan']; ?></title>
    <meta name="description" content="<?php echo $config['company_description']; ?>. Explore our healthcare products for diagnostics, monitoring, and telemedicine.">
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
            top: -100px;
            right: -100px;
            width: 600px;
            height: 600px;
            background: url('images/dna-pattern.png'), rgba(0, 204, 153, 0.1);
            background-blend-mode: overlay;
            background-size: cover;
            border-radius: 50%;
            z-index: 0;
            animation: pulse 15s infinite alternate;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 500px;
            height: 500px;
            background: url('images/medical-icons.png'), rgba(0, 102, 204, 0.1);
            background-blend-mode: overlay;
            background-size: cover;
            border-radius: 50%;
            z-index: 0;
            animation: pulse 20s infinite alternate-reverse;
        }
        
        .hero .container {
            position: relative;
            z-index: 1;
            max-width: 900px;
        }
        
        .hero h1 {
            font-size: 3.2rem;
            margin-bottom: 20px;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            font-family: var(--font-headings);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .hero h1 span {
            color: var(--secondary-color);
            position: relative;
            display: inline-block;
        }
        
        .hero h1 span::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background-color: rgba(0, 204, 153, 0.3);
            z-index: -1;
            border-radius: 4px;
        }
        
        .hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 30px;
            color: white;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .hero-btn {
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: 30px;
            font-weight: 600;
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
            box-shadow: 0 10px 20px rgba(0, 204, 153, 0.3);
        }
        
        .hero-btn-primary:hover {
            background-color: var(--secondary-color-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(0, 204, 153, 0.4);
        }
        
        .hero-btn-secondary {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(5px);
        }
        
        .hero-btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.25);
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 50px;
            flex-wrap: wrap;
        }
        
        .hero-stat {
            text-align: center;
            position: relative;
        }
        
        .hero-stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
            font-family: var(--font-headings);
        }
        
        .hero-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.7;
            }
            100% {
                transform: scale(1);
                opacity: 0.5;
            }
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
            font-family: var(--font-headings);
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent-color);
            border-radius: 2px;
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: var(--text-color-light);
            max-width: 700px;
            margin: 0 auto;
            margin-top: 30px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background-color: white;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 40px 30px;
            position: relative;
            border: 1px solid rgba(0, 102, 204, 0.05);
            z-index: 1;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            z-index: 2;
            transition: height 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }
        
        .feature-card:hover::before {
            height: 10px;
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background-color: var(--primary-color-light);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: var(--primary-color);
            font-size: 35px;
            transition: var(--transition);
            box-shadow: 0 10px 20px rgba(0, 102, 204, 0.1);
        }
        
        .feature-card:hover .feature-icon {
            background-color: var(--primary-color);
            color: white;
            transform: scale(1.1) rotate(5deg);
            border-radius: 50%;
        }
        
        .feature-title {
            font-size: 1.3rem;
        }
        
        /* Enhanced Product Layout */
        .featured-products {
            padding: 80px 0;
            background-color: var(--light-color);
        }
        
        .product-tabs {
            max-width: 1100px;
            margin: 0 auto;
        }
        
        .tab-buttons {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .tab-btn {
            padding: 12px 25px;
            background-color: white;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            color: var(--text-color);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }
        
        .tab-btn.active {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.2);
        }
        
        .tab-btn:hover:not(.active) {
            background-color: var(--primary-color-light);
            transform: translateY(-3px);
        }
        
        .tab-pane {
            display: none;
        }
        
        .tab-pane.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        
        .health-product-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            border: 1px solid rgba(0, 102, 204, 0.05);
        }
        
        .health-product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
        }
        
        .new-badge {
            background-color: var(--secondary-color);
        }
        
        .product-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .health-product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-category {
            margin: -15px 20px 0;
            position: relative;
            z-index: 1;
        }
        
        .product-category span {
            display: inline-block;
            background-color: var(--primary-color-light);
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-info h3 {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            font-weight: 600;
            line-height: 1.4;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .product-price {
            font-weight: 700;
            color: var(--accent-color);
            font-size: 1.1rem;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            color: #ffc107;
        }
        
        .visit-count, .product-date {
            font-size: 0.9rem;
            color: var(--text-color-light);
            display: flex;
            align-items: center;
        }
        
        .visit-count i, .product-date i {
            margin-right: 5px;
        }
        
        .product-info p {
            margin-bottom: 15px;
            color: var(--text-color-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }
        
        .btn-view, .btn-contact {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-view {
            background-color: var(--primary-color-light);
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }
        
        .btn-view:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .btn-contact {
            background-color: var(--secondary-color);
            color: white;
            border: 1px solid var(--secondary-color);
        }
        
        .btn-contact:hover {
            background-color: var(--secondary-color-dark);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 204, 153, 0.2);
        }
        
        .see-all-link {
            text-align: center;
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn-see-all {
            display: inline-block;
            padding: 12px 25px;
            background-color: white;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-see-all:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.2);
        }
        
        .btn-see-all i {
            margin-left: 5px;
            transition: transform 0.3s ease;
        }
        
        .btn-see-all:hover i {
            transform: translateX(5px);
        }
        
        .showcase-btn {
            background-color: var(--secondary-color-light, #e6fff5);
            color: var(--secondary-color, #00cc99);
            border-color: var(--secondary-color, #00cc99);
        }
        
        .showcase-btn:hover {
            background-color: var(--secondary-color, #00cc99);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 204, 153, 0.2);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .hero-stats {
                gap: 20px;
            }
            
            .hero-stat-value {
                font-size: 2rem;
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }
        
        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero-btn {
                width: 100%;
                justify-content: center;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
                max-width: 350px;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Transforming Healthcare with <span>Advanced Technology</span></h1>
            <p>FutureEdge Health delivers cutting-edge AI-powered solutions that help healthcare providers improve patient outcomes, streamline operations, and revolutionize medical care.</p>
            <div class="hero-buttons">
                <a href="products.php" class="hero-btn hero-btn-primary">
                    <i class="fas fa-laptop-medical"></i> Explore Solutions
                </a>
                <a href="contact_sales.php" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-phone-alt"></i> Contact Sales
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value">15+</div>
                    <div class="hero-stat-label">Healthcare Products</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">3,500+</div>
                    <div class="hero-stat-label">Healthcare Providers</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">98%</div>
                    <div class="hero-stat-label">Client Satisfaction</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Healthcare Solutions</h2>
                <p>At FutureEdge Health, we're dedicated to creating innovative healthcare technology that addresses real-world clinical challenges and improves patient care.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="feature-title">AI-Powered Diagnostics</h3>
                    <p>Our advanced diagnostic tools use computer vision and machine learning to analyze medical images and provide accurate insights for faster, more reliable diagnoses.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3 class="feature-title">Remote Patient Monitoring</h3>
                    <p>Monitor vital signs, medication adherence, and health metrics remotely with our integrated IoT platform designed for both clinical and home care settings.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <h3 class="feature-title">Telemedicine Solutions</h3>
                    <p>Our secure, HIPAA-compliant telemedicine platform enables high-quality virtual care, connecting patients and providers seamlessly through any device.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-dna"></i>
                    </div>
                    <h3 class="feature-title">Genomics Research</h3>
                    <p>Analyze and visualize complex genomic data with our cutting-edge bioinformatics platform, enabling precision medicine and targeted therapies.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3 class="feature-title">Robotic Surgery Assistance</h3>
                    <p>Smart surgical assistance systems that provide real-time guidance, risk prediction, and post-operative analytics for improved surgical outcomes.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tablets"></i>
                    </div>
                    <h3 class="feature-title">Smart Pharmacy Solutions</h3>
                    <p>Automated inventory management, e-prescriptions, and predictive ordering systems to optimize pharmacy operations and reduce medication errors.</p>
                </div>
            </div>
        </div>
    </section>
    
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
    <section class="featured-products">
        <div class="container">
            <div class="section-title">
                <h2>Featured Healthcare Products</h2>
                <p>Discover our innovative solutions designed to transform healthcare delivery and improve patient outcomes.</p>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="company_top_products.php" class="btn btn-primary">View Top 5 Showcase</a>
                </div>
            </div>
            
            <div class="product-tabs">
                <div class="tab-buttons">
                    <button class="tab-btn active" data-tab="most-visited">Most Popular</button>
                    <button class="tab-btn" data-tab="top-rated">Top Rated</button>
                    <button class="tab-btn" data-tab="newest">Newest Releases</button>
                </div>
                
                <div class="tab-content">
                    <div class="tab-pane active" id="most-visited">
                        <div class="product-grid">
                            <?php foreach ($mostVisitedProducts as $product): ?>
                                <div class="health-product-card">
                                    <div class="product-badge">Popular</div>
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <div class="product-category">
                                        <span><?php echo htmlspecialchars($product['category']); ?></span>
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <div class="product-meta">
                                            <?php 
                                                // If visit_count is set, display it
                                                if (isset($product['visit_count'])) {
                                                    echo '<span class="visit-count"><i class="fas fa-eye"></i> '.htmlspecialchars($product['visit_count']).'</span>';
                                                }
                                                
                                                // Display price
                                                echo '<span class="product-price">$'.htmlspecialchars(number_format($product['price'], 2)).'</span>';
                                            ?>
                                        </div>
                                        <p><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                                        <div class="product-actions">
                                            <a href="products/view.php?id=<?php echo $product['product_id']; ?>" class="btn-view">View Details</a>
                                            <a href="contact_sales.php?product=<?php echo $product['product_id']; ?>" class="btn-contact">Contact Sales</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="see-all-link">
                            <a href="top_products.php" class="btn-see-all">See All Popular Products <i class="fas fa-arrow-right"></i></a>
                            <a href="company_top_products.php" class="btn-see-all showcase-btn">View Top 5 Showcase <i class="fas fa-award"></i></a>
                        </div>
                    </div>
                    
                    <div class="tab-pane" id="top-rated">
                        <div class="product-grid">
                            <?php foreach ($topRatedProducts as $product): ?>
                                <div class="health-product-card">
                                    <div class="product-badge">Top Rated</div>
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <div class="product-category">
                                        <span><?php echo htmlspecialchars($product['category']); ?></span>
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <div class="product-meta">
                                            <?php 
                                                // If rating is set, display it
                                                if (isset($product['average_rating'])) {
                                                    $rating = round($product['average_rating'], 1);
                                                    echo '<div class="product-rating">';
                                                    for ($i = 1; $i <= 5; $i++) {
                                                        if ($i <= $rating) {
                                                            echo '<i class="fas fa-star"></i>';
                                                        } elseif ($i - 0.5 <= $rating) {
                                                            echo '<i class="fas fa-star-half-alt"></i>';
                                                        } else {
                                                            echo '<i class="far fa-star"></i>';
                                                        }
                                                    }
                                                    echo ' <span>'.$rating.'</span></div>';
                                                }
                                                
                                                // Display price
                                                echo '<span class="product-price">$'.htmlspecialchars(number_format($product['price'], 2)).'</span>';
                                            ?>
                                        </div>
                                        <p><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                                        <div class="product-actions">
                                            <a href="products/view.php?id=<?php echo $product['product_id']; ?>" class="btn-view">View Details</a>
                                            <a href="contact_sales.php?product=<?php echo $product['product_id']; ?>" class="btn-contact">Contact Sales</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="see-all-link">
                            <a href="top_products.php" class="btn-see-all">See All Top Rated Products <i class="fas fa-arrow-right"></i></a>
                            <a href="company_top_products.php" class="btn-see-all showcase-btn">View Top 5 Showcase <i class="fas fa-award"></i></a>
                        </div>
                    </div>
                    
                    <div class="tab-pane" id="newest">
                        <div class="product-grid">
                            <?php 
                            $recentProducts = $productService->getRecentlyAddedProducts(3);
                            foreach ($recentProducts as $product): 
                            ?>
                                <div class="health-product-card">
                                    <div class="product-badge new-badge">New</div>
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <div class="product-category">
                                        <span><?php echo htmlspecialchars($product['category']); ?></span>
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <div class="product-meta">
                                            <span class="product-date"><i class="fas fa-calendar-alt"></i> Added: <?php echo date('M d, Y', strtotime($product['created_at'])); ?></span>
                                            <span class="product-price">$<?php echo htmlspecialchars(number_format($product['price'], 2)); ?></span>
                                        </div>
                                        <p><?php echo substr(htmlspecialchars($product['description']), 0, 100) . '...'; ?></p>
                                        <div class="product-actions">
                                            <a href="products/view.php?id=<?php echo $product['product_id']; ?>" class="btn-view">View Details</a>
                                            <a href="contact_sales.php?product=<?php echo $product['product_id']; ?>" class="btn-contact">Contact Sales</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="see-all-link">
                            <a href="products.php" class="btn-see-all">See All Products <i class="fas fa-arrow-right"></i></a>
                            <a href="company_top_products.php" class="btn-see-all showcase-btn">View Top 5 Showcase <i class="fas fa-award"></i></a>
                        </div>
                    </div>
                </div>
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
    
    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-title">
                <h2>What Healthcare Leaders Say</h2>
                <p>Don't just take our word for it. Here's what healthcare professionals have to say about our solutions.</p>
            </div>
            
            <div class="testimonials-slider">
                <div class="testimonial-track">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"FutureEdge Health's AI diagnostic system has dramatically improved our radiology department's accuracy and efficiency. We're diagnosing conditions faster and with greater confidence than ever before."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-image">
                                <img src="images/testimonial-1.jpg" alt="Dr. Sarah Johnson">
                            </div>
                            <div class="author-info">
                                <h4>Dr. Sarah Johnson</h4>
                                <p>Chief of Radiology, Memorial Health System</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"The remote patient monitoring platform has transformed how we deliver care to our chronic disease patients. We've seen a 35% reduction in hospital readmissions and significantly improved patient satisfaction scores."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-image">
                                <img src="images/testimonial-2.jpg" alt="Dr. Michael Chen">
                            </div>
                            <div class="author-info">
                                <h4>Dr. Michael Chen</h4>
                                <p>Director of Telehealth, Pacific Medical Center</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"Implementing FutureEdge's genomics data platform has accelerated our research timeline by months. The intuitive visualization tools and powerful analytics have made complex genetic data accessible to our entire team."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-image">
                                <img src="images/testimonial-3.jpg" alt="Dr. Lisa Rodriguez">
                            </div>
                            <div class="author-info">
                                <h4>Dr. Lisa Rodriguez</h4>
                                <p>Lead Researcher, Genomic Medicine Institute</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-dots">
                    <span class="dot active"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Healthcare Delivery?</h2>
                <p>Discover how FutureEdge Health can help your organization improve patient outcomes, streamline operations, and stay at the forefront of healthcare innovation.</p>
                <div class="cta-buttons">
                    <a href="products.php" class="cta-btn primary">Explore Our Solutions</a>
                    <a href="contact_sales.php" class="cta-btn secondary">Schedule a Demo</a>
                </div>
            </div>
            <div class="cta-image">
                <img src="images/healthcare-tech.jpg" alt="Healthcare Technology">
                <div class="cta-stats">
                    <div class="stat-item">
                        <div class="stat-value">40%</div>
                        <div class="stat-label">Faster Diagnoses</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">35%</div>
                        <div class="stat-label">Reduced Readmissions</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">99.2%</div>
                        <div class="stat-label">Diagnostic Accuracy</div>
                    </div>
                </div>
            </div>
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
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }
        
        .cta-section .container {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .cta-content {
            flex: 1;
            position: relative;
            z-index: 1;
        }
        
        .cta-content h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: white;
            font-family: var(--font-headings);
        }
        
        .cta-content p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
        }
        
        .cta-buttons {
            display: flex;
            gap: 15px;
        }
        
        .cta-btn {
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
        }
        
        .cta-btn.primary {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .cta-btn.primary:hover {
            background-color: var(--secondary-color-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .cta-btn.secondary {
            background-color: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.7);
        }
        
        .cta-btn.secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-3px);
        }
        
        .cta-image {
            flex: 1;
            position: relative;
            z-index: 1;
        }
        
        .cta-image img {
            width: 100%;
            border-radius: var(--border-radius-lg);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .cta-stats {
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 20px;
            background-color: white;
            padding: 20px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            width: 90%;
        }
        
        .stat-item {
            flex: 1;
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
            font-family: var(--font-headings);
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: var(--text-color-light);
            font-weight: 500;
        }
        
        @media (max-width: 992px) {
            .testimonial-track {
                flex-direction: column;
                margin: 0;
            }
            
            .testimonial-card {
                margin: 0 0 20px 0;
                width: 100%;
                flex: none;
            }
            
            .cta-section .container {
                flex-direction: column;
            }
            
            .cta-image {
                order: -1;
                margin-bottom: 40px;
            }
            
            .cta-stats {
                position: relative;
                bottom: auto;
                left: auto;
                transform: none;
                margin-top: -30px;
                width: 90%;
                margin-left: auto;
                margin-right: auto;
            }
        }
        
        @media (max-width: 768px) {
            .cta-content h2 {
                font-size: 1.8rem;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
            
            .cta-stats {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .stat-value {
                font-size: 1.5rem;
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
    
    <script>
        // Testimonials slider
        document.addEventListener('DOMContentLoaded', function() {
            const dots = document.querySelectorAll('.dot');
            const track = document.querySelector('.testimonial-track');
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    // Remove active class from all dots
                    dots.forEach(d => d.classList.remove('active'));
                    
                    // Add active class to current dot
                    this.classList.add('active');
                    
                    // Move the track
                    if (window.innerWidth > 992) {
                        track.style.transform = `translateX(-${index * 33.333}%)`;
                    } else {
                        // On mobile, show one testimonial at a time
                        const cards = document.querySelectorAll('.testimonial-card');
                        cards.forEach((card, i) => {
                            card.style.display = i === index ? 'flex' : 'none';
                        });
                    }
                });
            });
            
            // Auto rotate testimonials
            let currentIndex = 0;
            
            function rotateTestimonials() {
                currentIndex = (currentIndex + 1) % dots.length;
                dots[currentIndex].click();
            }
            
            // Set interval for auto rotation
            const interval = setInterval(rotateTestimonials, 5000);
            
            // Stop rotation on user interaction
            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    clearInterval(interval);
                });
            });
            
            // Fix product tab functionality
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');
            
            tabBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Hide all tabs
                    tabBtns.forEach(b => b.classList.remove('active'));
                    tabPanes.forEach(p => p.classList.remove('active'));
                    
                    // Show active tab
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });
        });
    </script>
</body>
</html>
