<?php
require_once 'user_service.php';
require_once 'product_service.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get top 5 products for each category
$mostVisited = $productService->getMostVisitedProducts(5);
$topRated = $productService->getTopRatedProducts(5);
$newProducts = $productService->getRecentlyAddedProducts(5);
$fastestGrowing = $productService->getFastestGrowingProducts(5);
$mostRecommended = $productService->getMostRecommendedProducts(5);

// Get list of categories for showing all products
$categories = $productService->getProductCategories();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top 5 Products Showcase - FutureEdge Health</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .top-products-container {
            margin: 50px 0;
        }
        .section-title {
            margin-bottom: 30px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 15px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary-color);
        }
        .product-category {
            margin-bottom: 70px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .rank-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .product-image {
            height: 180px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .product-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .product-info h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        .product-info p {
            color: #666;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        .product-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }
        .product-price {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .product-rating {
            color: #ffc107;
            margin-bottom: 15px;
        }
        .category-navigation {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
        }
        .category-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .category-link {
            text-decoration: none;
            padding: 8px 15px;
            background-color: white;
            color: var(--primary-color);
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        .category-link:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .see-all-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: bold;
        }
        .see-all-link:hover {
            text-decoration: underline;
        }
        .view-options {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .view-all-btn {
            display: inline-block;
            padding: 8px 20px;
            background-color: #f0f0f0;
            color: #333;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .view-all-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .intro-text {
            color: #666;
            line-height: 1.6;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>Top 5 Products Showcase</h1>
            <p>Discover our most exceptional products and services across different categories</p>
        </div>
    </header>
    
    <main class="container top-products-container">
        <p class="intro-text">
            At FutureEdge Health, we pride ourselves on delivering cutting-edge healthcare technology solutions that help medical providers and patients thrive. 
            Explore our most outstanding products across different categories - from the most visited and highest-rated to our newest innovations and 
            fastest-growing solutions. These carefully curated selections represent the very best of what we offer.
        </p>
        
        <div class="category-navigation">
            <h3>Jump to Category:</h3>
            <div class="category-nav">
                <a href="#most-visited" class="category-link"><i class="fas fa-eye"></i> Most Visited</a>
                <a href="#top-rated" class="category-link"><i class="fas fa-star"></i> Top Rated</a>
                <a href="#newest" class="category-link"><i class="fas fa-bolt"></i> Newest Additions</a>
                <a href="#trending" class="category-link"><i class="fas fa-chart-line"></i> Trending Products</a>
                <a href="#recommended" class="category-link"><i class="fas fa-thumbs-up"></i> Most Recommended</a>
            </div>
        </div>
        
        <!-- Most Visited Products -->
        <div id="most-visited" class="product-category">
            <h2 class="section-title">Most Visited Products</h2>
            <p>These products have received the most visits from our customers, showcasing their popularity and relevance in today's healthcare market.</p>
            
            <div class="product-grid">
                <?php if (empty($mostVisited)): ?>
                    <p>No product visit data available yet.</p>
                <?php else: ?>
                    <?php foreach ($mostVisited as $index => $product): ?>
                        <div class="product-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            <?php if ($index < 3): ?>
                                <div class="badge">
                                    <i class="fas fa-trophy"></i> 
                                    <?php echo ($index === 0) ? '1st' : (($index === 1) ? '2nd' : '3rd'); ?> Most Popular
                                </div>
                            <?php endif; ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-stats">
                                    <span><i class="fas fa-eye"></i> <?php echo isset($product['visit_count']) ? $product['visit_count'] : 0; ?> visits</span>
                                    <?php 
                                    $rating = $productService->getProductAverageRating($product['product_id']);
                                    if ($rating['review_count'] > 0): 
                                    ?>
                                        <span><i class="fas fa-star"></i> <?php echo number_format($rating['average_rating'], 1); ?>/5</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="view-options">
                <a href="top_products.php" class="view-all-btn">View More Details</a>
            </div>
        </div>
        
        <!-- Top Rated Products -->
        <div id="top-rated" class="product-category">
            <h2 class="section-title">Top Rated Products</h2>
            <p>Our customers love these products! Check out our highest-rated solutions based on customer reviews and feedback.</p>
            
            <div class="product-grid">
                <?php if (empty($topRated)): ?>
                    <p>No product rating data available yet.</p>
                <?php else: ?>
                    <?php foreach ($topRated as $index => $product): ?>
                        <div class="product-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            <?php if ($index < 3): ?>
                                <div class="badge">
                                    <i class="fas fa-star"></i> 
                                    <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd Best' : '3rd Best'); ?> Rated
                                </div>
                            <?php endif; ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-rating">
                                    <?php
                                    $stars = round($product['average_rating']);
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $stars):
                                    ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; endfor; ?>
                                    (<?php echo $product['review_count']; ?> reviews)
                                </div>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="view-options">
                <a href="top_products.php#top-rated" class="view-all-btn">View More Details</a>
            </div>
        </div>
        
        <!-- Newest Products -->
        <div id="newest" class="product-category">
            <h2 class="section-title">Newest Products</h2>
            <p>Stay ahead of the curve with our latest product offerings. These recently added solutions showcase our commitment to innovation in healthcare.</p>
            
            <div class="product-grid">
                <?php if (empty($newProducts)): ?>
                    <p>No new products available yet.</p>
                <?php else: ?>
                    <?php foreach ($newProducts as $index => $product): ?>
                        <div class="product-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            <?php if ($index < 3): ?>
                                <div class="badge">
                                    <i class="fas fa-bolt"></i> New
                                </div>
                            <?php endif; ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-stats">
                                    <span><i class="fas fa-calendar"></i> Added: <?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
                                </div>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="view-options">
                <a href="top_products.php#newest" class="view-all-btn">View More Details</a>
            </div>
        </div>
        
        <!-- Trending Products -->
        <div id="trending" class="product-category">
            <h2 class="section-title">Trending Products</h2>
            <p>These products have shown significant growth in popularity over the last 30 days. Don't miss out on these trending healthcare solutions!</p>
            
            <div class="product-grid">
                <?php if (empty($fastestGrowing)): ?>
                    <p>No trending products data available yet.</p>
                <?php else: ?>
                    <?php foreach ($fastestGrowing as $index => $product): ?>
                        <div class="product-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            <?php if ($index < 3): ?>
                                <div class="badge">
                                    <i class="fas fa-chart-line"></i> 
                                    <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd' : '3rd'); ?> Trending
                                </div>
                            <?php endif; ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-stats">
                                    <span><i class="fas fa-chart-line"></i> <?php echo isset($product['recent_visits']) ? $product['recent_visits'] : 0; ?> visits in 30 days</span>
                                </div>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="view-options">
                <a href="top_products.php#fastest-growing" class="view-all-btn">View More Details</a>
            </div>
        </div>
        
        <!-- Most Recommended Products -->
        <div id="recommended" class="product-category">
            <h2 class="section-title">Most Recommended Products</h2>
            <p>These products have received exceptional reviews and frequent visits from our customers, making them our most highly recommended healthcare solutions.</p>
            
            <div class="product-grid">
                <?php if (empty($mostRecommended)): ?>
                    <p>No recommended products data available yet.</p>
                <?php else: ?>
                    <?php foreach ($mostRecommended as $index => $product): ?>
                        <div class="product-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            <?php if ($index < 3): ?>
                                <div class="badge">
                                    <i class="fas fa-thumbs-up"></i> 
                                    <?php echo ($index === 0) ? 'Most' : (($index === 1) ? 'Highly' : 'Recommended'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-rating">
                                    <?php
                                    $stars = isset($product['average_rating']) ? round($product['average_rating']) : 0;
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $stars):
                                    ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; endfor; ?>
                                    (<?php echo isset($product['review_count']) ? $product['review_count'] : 0; ?> reviews)
                                </div>
                                <div class="product-stats">
                                    <?php if (isset($product['recent_visits'])): ?>
                                    <span><i class="fas fa-chart-line"></i> <?php echo $product['recent_visits']; ?> recent visits</span>
                                    <?php endif; ?>
                                    <?php if (isset($product['recommendation_score'])): ?>
                                    <span title="Combined score of ratings and trending popularity"><i class="fas fa-award"></i> Score: <?php echo round($product['recommendation_score'], 1); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="view-options">
                <a href="top_products.php#most-recommended" class="view-all-btn">View More Details</a>
            </div>
        </div>
        
        <div class="view-options" style="margin-top: 40px;">
            <a href="products.php" class="btn">View All Products</a>
        </div>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html> 