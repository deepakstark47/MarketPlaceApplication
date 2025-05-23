<?php
require_once 'user_service.php';
require_once 'product_service.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get top products based on visits
$mostVisited = $productService->getMostVisitedProducts(6);

// Get top rated products
$topRated = $productService->getTopRatedProducts(6);

// Get recently added products
$newProducts = $productService->getRecentlyAddedProducts(6);

// Get fastest growing products
$fastestGrowing = $productService->getFastestGrowingProducts(6);

// Get most recommended products
$mostRecommended = $productService->getMostRecommendedProducts(6);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Products - FutureEdge Health</title>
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
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .product-image {
            height: 200px;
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
        .tab-container {
            margin-bottom: 30px;
        }
        .tab-nav {
            display: flex;
            border-bottom: 2px solid #eee;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .tab-button {
            padding: 15px 25px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
        }
        .tab-button:hover {
            color: var(--primary-color);
        }
        .tab-button.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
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
        .product-card-wrapper {
            position: relative;
        }
        
        @media (max-width: 768px) {
            .tab-nav {
                overflow-x: auto;
                white-space: nowrap;
                display: flex;
                flex-wrap: nowrap;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>Top Products & Services</h1>
            <p>Discover our most popular and highest-rated solutions</p>
        </div>
    </header>
    
    <main class="container top-products-container">
        <div class="tab-container">
            <div class="tab-nav">
                <button class="tab-button active" data-tab="most-visited">Most Popular</button>
                <button class="tab-button" data-tab="top-rated">Highest Rated</button>
                <button class="tab-button" data-tab="newest">Newest Additions</button>
                <button class="tab-button" data-tab="fastest-growing">Trending Products</button>
                <button class="tab-button" data-tab="most-recommended">Most Recommended</button>
            </div>
            
            <div id="most-visited" class="tab-content active">
                <h2 class="section-title">Most Visited Products</h2>
                <p>These products have received the most visits from our customers, showcasing their popularity and relevance in today's market.</p>
                
                <div class="product-grid">
                    <?php if (empty($mostVisited)): ?>
                        <p>No product visit data available yet.</p>
                    <?php else: ?>
                        <?php foreach ($mostVisited as $index => $product): ?>
                            <div class="product-card-wrapper">
                                <?php if ($index < 3): ?>
                                    <div class="badge">
                                        <i class="fas fa-trophy"></i> 
                                        <?php echo ($index === 0) ? '1st' : (($index === 1) ? '2nd' : '3rd'); ?> Most Popular
                                    </div>
                                <?php endif; ?>
                                <div class="product-card">
                                    <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
                                        <div class="product-stats">
                                            <span><i class="fas fa-eye"></i> <?php echo $product['visit_count']; ?> visits</span>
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
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="top-rated" class="tab-content">
                <h2 class="section-title">Highest Rated Products</h2>
                <p>Our customers love these products! Check out our highest-rated solutions based on customer reviews and feedback.</p>
                
                <div class="product-grid">
                    <?php if (empty($topRated)): ?>
                        <p>No product rating data available yet.</p>
                    <?php else: ?>
                        <?php foreach ($topRated as $index => $product): ?>
                            <div class="product-card-wrapper">
                                <?php if ($index < 3): ?>
                                    <div class="badge">
                                        <i class="fas fa-star"></i> 
                                        <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd Best' : '3rd Best'); ?> Rated
                                    </div>
                                <?php endif; ?>
                                <div class="product-card">
                                    <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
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
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="newest" class="tab-content">
                <h2 class="section-title">Newest Products</h2>
                <p>Stay ahead of the curve with our latest product offerings. These recently added solutions showcase our commitment to innovation.</p>
                
                <div class="product-grid">
                    <?php if (empty($newProducts)): ?>
                        <p>No new products available yet.</p>
                    <?php else: ?>
                        <?php foreach ($newProducts as $index => $product): ?>
                            <div class="product-card-wrapper">
                                <?php if ($index < 3): ?>
                                    <div class="badge">
                                        <i class="fas fa-bolt"></i> New
                                    </div>
                                <?php endif; ?>
                                <div class="product-card">
                                    <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
                                        <div class="product-stats">
                                            <span><i class="fas fa-calendar"></i> Added: <?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
                                        </div>
                                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                        <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Fastest Growing Products Tab -->
            <div id="fastest-growing" class="tab-content">
                <h2 class="section-title">Trending Products</h2>
                <p>These products have shown significant growth in popularity over the last 30 days. Don't miss out on these trending solutions!</p>
                
                <div class="product-grid">
                    <?php if (empty($fastestGrowing)): ?>
                        <p>No trending products data available yet.</p>
                    <?php else: ?>
                        <?php foreach ($fastestGrowing as $index => $product): ?>
                            <div class="product-card-wrapper">
                                <?php if ($index < 3): ?>
                                    <div class="badge">
                                        <i class="fas fa-chart-line"></i> 
                                        <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd' : '3rd'); ?> Trending
                                    </div>
                                <?php endif; ?>
                                <div class="product-card">
                                    <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
                                        <div class="product-stats">
                                            <span><i class="fas fa-chart-line"></i> <?php echo $product['recent_visits']; ?> visits in 30 days</span>
                                            <span><i class="fas fa-eye"></i> <?php echo $product['total_visits']; ?> total visits</span>
                                        </div>
                                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                        <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Most Recommended Products Tab -->
            <div id="most-recommended" class="tab-content">
                <h2 class="section-title">Most Recommended Products</h2>
                <p>These products have received exceptional reviews and frequent visits from our customers, making them our most highly recommended solutions.</p>
                
                <div class="product-grid">
                    <?php if (empty($mostRecommended)): ?>
                        <p>No recommended products data available yet.</p>
                    <?php else: ?>
                        <?php foreach ($mostRecommended as $index => $product): ?>
                            <div class="product-card-wrapper">
                                <?php if ($index < 3): ?>
                                    <div class="badge">
                                        <i class="fas fa-thumbs-up"></i> 
                                        <?php echo ($index === 0) ? 'Most' : (($index === 1) ? 'Highly' : 'Recommended'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="product-card">
                                    <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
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
                                            <?php if (isset($product['total_visits'])): ?>
                                            <span><i class="fas fa-eye"></i> <?php echo $product['total_visits']; ?> total visits</span>
                                            <?php endif; ?>
                                            <?php if (isset($product['recommendation_score'])): ?>
                                            <span title="Combined score of ratings and trending popularity"><i class="fas fa-award"></i> Score: <?php echo round($product['recommendation_score'], 1); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                        <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <script>
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and tabs
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Show the corresponding tab content
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    </script>
</body>
</html> 