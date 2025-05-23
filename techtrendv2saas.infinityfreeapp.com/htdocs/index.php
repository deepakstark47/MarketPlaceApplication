<?php
// Start the session for product tracking
session_start();

// Include configuration and auto SSO check
require_once 'config/site_config.php';
include_once 'includes/auto_sso.php';

// Include product data for most visited products display
include 'product_data.php';

// Get most visited products
$mostVisited = [];
if (isset($_COOKIE['visit_count'])) {
    $visitCount = json_decode($_COOKIE['visit_count'], true);
    // Sort by visit count in descending order
    arsort($visitCount);
    // Take the top 3
    $topProductIds = array_slice(array_keys($visitCount), 0, 3);
    foreach ($topProductIds as $id) {
        if (isset($products[$id])) {
            $mostVisited[] = $products[$id];
        }
    }
}

// Function getProductImageUrl is now coming from product_data.php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechTrend Innovations - Home</title>
    <link rel="stylesheet" href="css/styles.css">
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
        
        .hero-btn-tertiary {
            background-color: #ffc107;
            color: #333;
            border: 2px solid #ffc107;
        }
        
        .hero-btn-tertiary:hover {
            background-color: rgba(255, 193, 7, 0.2);
            border-color: #ffc107;
            color: #fff;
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
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 class="fade-in">Transform Your Business with Innovative Technology</h1>
            <p class="fade-in">We deliver cutting-edge solutions that empower your business to thrive in the digital age. From cloud infrastructure to custom software, we're your partner in digital transformation.</p>
            <div class="hero-buttons">
                <a href="services.php" class="hero-btn hero-btn-primary"><i class="fas fa-rocket"></i> Explore Our Services</a>
                <a href="products.php" class="hero-btn hero-btn-secondary"><i class="fas fa-box"></i> View Products</a>
                <a href="company_top_products.php" class="hero-btn hero-btn-tertiary"><i class="fas fa-trophy"></i> Top 5 Products</a>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose TechTrend Innovations?</h2>
                <p>We combine cutting-edge technology with deep industry expertise to deliver solutions that drive real business value.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="feature-title">Expert Development</h3>
                    <p class="feature-description">Our team of skilled developers creates robust, scalable, and secure applications using the latest technologies and best practices.</p>
                    <a href="services.php" class="btn btn-small">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Business-Focused Solutions</h3>
                    <p class="feature-description">We build technology solutions that align with your business goals, helping you increase efficiency, reduce costs, and drive growth.</p>
                    <a href="about.php" class="btn btn-small">About Us</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Dedicated Support</h3>
                    <p class="feature-description">We provide ongoing support and maintenance to ensure your systems remain secure, up-to-date, and performing optimally.</p>
                    <a href="contacts.php" class="btn btn-small">Contact Us</a>
                </div>
            </div>
        </div>
        </section>
        
    <!-- Products Section -->
        <?php if (!empty($mostVisited)): ?>
    <section class="products-section">
        <div class="container">
            <div class="section-title">
            <h2>Most Popular Products</h2>
                <p>Discover our best-selling solutions trusted by businesses worldwide</p>
            </div>
            
            <div class="products-grid">
                <?php foreach ($mostVisited as $product): ?>
                <?php 
                    $imgUrl = getProductImageUrl($product['image']); 
                ?>
                <div class="product-card">
                    <div class="product-image" style="background-image: url('<?php echo $imgUrl; ?>');"></div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars($product['short_desc']); ?></p>
                        <a href="products/product.php?id=<?php echo $product['id']; ?>" class="btn">Learn More</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="products.php" class="btn btn-large">View All Products</a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Business?</h2>
                <p>Let's discuss how our technology solutions can help your business grow and succeed in today's digital landscape.</p>
                <a href="contacts.php" class="cta-btn">Get in Touch Today</a>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
    
    <script>
        // Add animation classes to elements when they come into view
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.feature-card, .product-card, .section-title');
            
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            
            animateElements.forEach(element => {
                observer.observe(element);
            });
        });
    </script>
</body>
</html>
