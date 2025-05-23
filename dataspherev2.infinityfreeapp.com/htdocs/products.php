<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session to track visited products
session_start();

// Include product data file which contains the products and getProductImageUrl function
// This also includes the updateRecentlyVisited and updateMostVisited functions
include 'product_data.php';

require_once 'user_service.php';
require_once 'product_service.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get all products
$products = $productService->getAllProducts();

// Get recently visited products if user is logged in
$recentlyVisited = [];
if ($isLoggedIn) {
    $recentlyVisited = $productService->getRecentlyVisitedProducts($currentUser['user_id']);
}

// Get top products for all categories
$mostVisited = $productService->getMostVisitedProducts(5);
$topRated = $productService->getTopRatedProducts(5);
$newProducts = $productService->getRecentlyAddedProducts(5);
$fastestGrowing = $productService->getFastestGrowingProducts(5);
$mostRecommended = $productService->getMostRecommendedProducts(5);

// Get all categories
$categories = $productService->getProductCategories();

// Filter by category if selected
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';
if (!empty($selectedCategory)) {
    $filteredProducts = [];
    foreach ($products as $product) {
        if ($product['category'] == $selectedCategory) {
            $filteredProducts[] = $product;
        }
    }
    $products = $filteredProducts;
}

// Get search term if set
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filter products by search term if provided
if (!empty($searchTerm)) {
    $filteredProducts = [];
    foreach ($products as $product) {
        if (stripos($product['name'], $searchTerm) !== false || 
            stripos($product['description'], $searchTerm) !== false) {
            $filteredProducts[] = $product;
        }
    }
    $products = $filteredProducts;
}

// Handle sorting
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';

// Sort products based on the selected option
switch ($sortBy) {
    case 'name_asc':
        usort($products, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        break;
    case 'name_desc':
        usort($products, function($a, $b) {
            return strcmp($b['name'], $a['name']);
        });
        break;
    case 'price_low':
        usort($products, function($a, $b) {
            return $a['price'] - $b['price'];
        });
        break;
    case 'price_high':
        usort($products, function($a, $b) {
            return $b['price'] - $a['price'];
        });
        break;
    case 'newest':
        usort($products, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        break;
    case 'oldest':
        usort($products, function($a, $b) {
            return strtotime($a['created_at']) - strtotime($b['created_at']);
        });
        break;
    default:
        // Default sort by name ascending
        usort($products, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        break;
}

// Let's count how many products are being displayed
$productCount = count($products);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataSphere Solutions - Products & Services</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .products-container {
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .product-image {
            height: 200px;
            background-color: #f5f5f5;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .product-info {
            padding: 20px;
        }
        .product-info h3 {
            margin-top: 0;
            color: var(--primary-color);
        }
        .product-info p {
            color: #666;
            margin-bottom: 15px;
        }
        .product-price {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        .product-rating {
            color: #ffc107;
            margin-bottom: 15px;
        }
        .recently-visited {
            margin-top: 50px;
            padding: 30px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .recently-visited h2,
        .most-visited h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .history-card {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        .history-card h4 {
            margin-top: 0;
            font-size: 1rem;
        }
        .most-visited {
            margin-top: 30px;
            padding: 30px;
            background-color: #f0f7ff;
            border-radius: 8px;
        }
        .nav-tabs {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }
        .nav-tab {
            padding: 15px 25px;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            border-bottom: 3px solid transparent;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        .nav-tab.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        .nav-tab:hover {
            color: var(--primary-color);
        }
        .search-filters {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .search-products {
            display: flex;
            margin-bottom: 10px;
        }
        
        .search-products input {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 4px 0 0 4px;
            width: 250px;
        }
        
        .search-products button {
            padding: 8px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }
        
        .results-count {
            margin: 15px 0;
            font-size: 0.95rem;
            color: #666;
        }
        
        .clear-search {
            color: var(--secondary-color);
            text-decoration: none;
            margin-left: 5px;
        }
        
        .clear-search:hover {
            text-decoration: underline;
        }
        
        .sort-options {
            display: flex;
            align-items: center;
        }
        
        .sort-options label {
            margin-right: 10px;
            font-weight: 500;
        }
        
        .sort-options select {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            cursor: pointer;
        }
        
        .category-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .category-btn {
            padding: 8px 15px;
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .category-btn:hover {
            background-color: #e5e5e5;
        }
        
        .category-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .top5-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        
        .top5-section h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .top5-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .search-filters {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .search-products,
            .sort-options {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .search-products input {
                width: 100%;
            }
            
            .nav-tabs {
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
            <h1>Products & Services</h1>
            <p>Innovative solutions for your business needs</p>
        </div>
    </header>
    
    <main class="container products-container">
        <div class="nav-tabs">
            <div class="nav-tab active" onclick="showTab('all-products')">All Products</div>
            <div class="nav-tab" onclick="showTab('top-most-visited')">Most Visited</div>
            <div class="nav-tab" onclick="showTab('top-rated')">Top Rated</div>
            <div class="nav-tab" onclick="showTab('newest-products')">Newest Products</div>
            <div class="nav-tab" onclick="showTab('fastest-growing')">Trending Products</div>
            <div class="nav-tab" onclick="showTab('most-recommended')">Most Recommended</div>
            <?php if (!empty($recentlyVisited)): ?>
                <div class="nav-tab" onclick="showTab('recently-visited')">Recently Viewed</div>
            <?php endif; ?>
        </div>

        <div id="all-products" class="tab-content">
            <p>Discover our comprehensive suite of products and services designed to drive your business forward in the digital age.</p>
            
            <div class="search-filters">
                <div class="search-products">
                    <form action="" method="GET">
                        <input type="text" name="search" placeholder="Enter keywords..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <?php if (isset($_GET['sort'])): ?>
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($_GET['sort']); ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['category'])): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category']); ?>">
                        <?php endif; ?>
                        <button type="submit">Search</button>
                    </form>
                </div>
                
                <div class="sort-options">
                    <label for="sort-by">Sort By</label>
                    <select id="sort-by" onchange="location = this.value;">
                        <option value="?sort=name_asc<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'name_asc') echo 'selected'; ?>>Name (A to Z)</option>
                        <option value="?sort=name_desc<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'name_desc') echo 'selected'; ?>>Name (Z to A)</option>
                        <option value="?sort=price_low<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'price_low') echo 'selected'; ?>>Price (Low to High)</option>
                        <option value="?sort=price_high<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'price_high') echo 'selected'; ?>>Price (High to Low)</option>
                        <option value="?sort=newest<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'newest') echo 'selected'; ?>>Newest First</option>
                        <option value="?sort=oldest<?php 
                            echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                            echo $selectedCategory ? '&category='.urlencode($selectedCategory) : '';
                        ?>" <?php if($sortBy == 'oldest') echo 'selected'; ?>>Oldest First</option>
                    </select>
                </div>
            </div>
            
            <div class="category-filters">
                <a href="?<?php 
                    echo $searchTerm ? 'search='.urlencode($searchTerm).'&' : ''; 
                    echo $sortBy ? 'sort='.$sortBy : ''; 
                ?>" class="category-btn <?php echo empty($selectedCategory) ? 'active' : ''; ?>">
                    All Categories
                </a>
                <?php foreach ($categories as $category): ?>
                <a href="?category=<?php echo urlencode($category); ?><?php 
                    echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; 
                    echo $sortBy ? '&sort='.$sortBy : ''; 
                ?>" class="category-btn <?php echo $selectedCategory == $category ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category); ?>
                </a>
                <?php endforeach; ?>
            </div>
            
            <div class="results-count">
                Showing <?php echo $productCount; ?> product<?php echo $productCount != 1 ? 's' : ''; ?>
                <?php if (!empty($searchTerm)): ?>
                    for "<?php echo htmlspecialchars($searchTerm); ?>"
                <?php endif; ?>
                <?php if (!empty($selectedCategory)): ?>
                    in category "<?php echo htmlspecialchars($selectedCategory); ?>"
                <?php endif; ?>
                <?php if (!empty($searchTerm) || !empty($selectedCategory)): ?>
                    <a href="?<?php echo isset($_GET['sort']) ? 'sort=' . htmlspecialchars($_GET['sort']) : ''; ?>" class="clear-search">(Clear filters)</a>
                <?php endif; ?>
            </div>
            
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <?php 
                        // Get image URL with fallback mechanism
                        $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                   (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                   'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                        ?>
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <?php
                            $rating = $productService->getProductAverageRating($product['product_id']);
                            if ($rating['review_count'] > 0):
                            ?>
                                <div class="product-rating">
                                    <?php
                                    $stars = round($rating['average_rating']);
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $stars):
                                    ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; endfor; ?>
                                    (<?php echo $rating['review_count']; ?> reviews)
                                </div>
                            <?php endif; ?>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Top 5 Most Visited Products Section -->
        <div id="top-most-visited" class="tab-content top5-section" style="display: none;">
            <h2><i class="fas fa-chart-line"></i> Top 5 Most Visited Products</h2>
            <?php if (empty($mostVisited)): ?>
                <p>No product visit data available yet.</p>
            <?php else: ?>
                <div class="top5-grid">
                    <?php foreach ($mostVisited as $product): ?>
                        <div class="product-card">
                            <?php 
                            $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                      (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                      'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                            ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <p>Visits: <?php echo isset($product['visit_count']) ? $product['visit_count'] : 0; ?></p>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Top 5 Rated Products Section -->
        <div id="top-rated" class="tab-content top5-section" style="display: none;">
            <h2><i class="fas fa-star"></i> Top 5 Highest Rated Products</h2>
            <?php if (empty($topRated)): ?>
                <p>No product rating data available yet.</p>
            <?php else: ?>
                <div class="top5-grid">
                    <?php foreach ($topRated as $product): ?>
                        <div class="product-card">
                            <?php 
                            $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                      (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                      'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                            ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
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
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Newest Products Section -->
        <div id="newest-products" class="tab-content top5-section" style="display: none;">
            <h2><i class="fas fa-calendar-alt"></i> Top 5 Newest Products</h2>
            <?php if (empty($newProducts)): ?>
                <p>No new products available yet.</p>
            <?php else: ?>
                <div class="top5-grid">
                    <?php foreach ($newProducts as $product): ?>
                        <div class="product-card">
                            <?php 
                            $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                      (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                      'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                            ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <p>Added: <?php echo isset($product['created_at']) ? date('M d, Y', strtotime($product['created_at'])) : 'N/A'; ?></p>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Fastest Growing Products Section -->
        <div id="fastest-growing" class="tab-content top5-section" style="display: none;">
            <h2><i class="fas fa-bolt"></i> Top 5 Trending Products</h2>
            <?php if (empty($fastestGrowing)): ?>
                <p>No trending products data available yet.</p>
            <?php else: ?>
                <div class="top5-grid">
                    <?php foreach ($fastestGrowing as $product): ?>
                        <div class="product-card">
                            <?php 
                            $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                      (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                      'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                            ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <p>30-day growth: <?php echo isset($product['growth_percentage']) ? $product['growth_percentage'] : 'N/A'; ?>%</p>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Most Recommended Products Section -->
        <div id="most-recommended" class="tab-content top5-section" style="display: none;">
            <h2><i class="fas fa-thumbs-up"></i> Top 5 Most Recommended Products</h2>
            <?php if (empty($mostRecommended)): ?>
                <p>No recommended products data available yet.</p>
            <?php else: ?>
                <div class="top5-grid">
                    <?php foreach ($mostRecommended as $product): ?>
                        <div class="product-card">
                            <?php 
                            $imageUrl = isset($product['image_url']) ? $product['image_url'] : 
                                      (isset($product['image']) ? getProductImageUrl($product['image']) : 
                                      'https://via.placeholder.com/300x200/3498db/ffffff?text=Product');
                            ?>
                            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($imageUrl); ?>');"></div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <p>Recommendation score: <?php echo isset($product['recommendation_score']) ? $product['recommendation_score'] : 'N/A'; ?></p>
                                <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div id="recently-visited" class="tab-content recently-visited" style="display: none;">
            <h2><i class="fas fa-history"></i> Recently Viewed Products</h2>
            <?php if (empty($recentlyVisited)): ?>
                <p>You haven't viewed any products yet.</p>
            <?php else: ?>
                <div class="history-grid">
                    <?php foreach ($recentlyVisited as $product): ?>
                        <div class="history-card">
                            <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-small">View Again</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </main>
    
    <?php include 'footer.php'; ?>

    <script>
        function showTab(tabId) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => {
                tab.style.display = 'none';
            });
            
            // Show the selected tab content
            document.getElementById(tabId).style.display = 'block';
            
            // Update active tab
            const tabs = document.querySelectorAll('.nav-tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
        }
    </script>
</body>
</html> 