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

// Get all categories
$categories = $productService->getProductCategories();

// Check if filtering by category
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : null;
if ($selectedCategory) {
    $products = $productService->getProductsByCategory($selectedCategory);
}

// Get recently visited products if user is logged in
$recentlyVisited = [];
if ($isLoggedIn) {
    $recentlyVisited = $productService->getRecentlyVisitedProducts($currentUser['user_id']);
}

// Get most visited products
$mostVisited = $productService->getMostVisitedProducts(5);

// Get top rated products
$topRated = $productService->getTopRatedProducts(5);

// Get newest products
$newProducts = $productService->getRecentlyAddedProducts(5);

// Get fastest growing products
$fastestGrowing = $productService->getFastestGrowingProducts(5);

// Get most recommended products
$mostRecommended = $productService->getMostRecommendedProducts(5);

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

// Let's count how many products are being displayed
$productCount = count($products);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare Solutions & Products | FutureEdge Health</title>
    <meta name="description" content="Explore FutureEdge Health's innovative healthcare technology solutions including AI diagnostics, remote monitoring, telemedicine, and genomics platforms.">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Products Header */
        .products-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color-dark) 100%);
            color: white;
            padding: 80px 0 100px;
            position: relative;
            overflow: hidden;
        }
        
        .products-header::before {
            content: '';
            position: absolute;
            right: -200px;
            bottom: -200px;
            width: 600px;
            height: 600px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .products-header h1 {
            color: white;
            font-size: 2.8rem;
            margin-bottom: 20px;
            font-family: var(--font-headings);
            position: relative;
        }
        
        .products-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        
        .products-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            max-width: 600px;
            margin-bottom: 30px;
        }
        
        /* Products Container */
        .products-container {
            margin-top: -50px;
            margin-bottom: 60px;
            position: relative;
            z-index: 2;
        }
        
        .products-card {
            background-color: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 40px;
        }
        
        /* Category Filter */
        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .category-btn {
            padding: 8px 16px;
            border-radius: 30px;
            background-color: var(--primary-color-light);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }
        
        .category-btn:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .category-btn.active {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.2);
        }
        
        /* Tabs Navigation */
        .nav-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--primary-color-light);
            flex-wrap: wrap;
        }
        
        .nav-tab {
            padding: 15px 25px;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-color);
            border-bottom: 3px solid transparent;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .nav-tab.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        
        .nav-tab:hover:not(.active) {
            color: var(--primary-color);
            background-color: var(--primary-color-light);
        }
        
        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .product-card {
            background-color: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0, 102, 204, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }
        
        .product-image {
            height: 220px;
            background-color: #f5f5f5;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .product-info {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-title {
            font-size: 1.3rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 15px;
            font-family: var(--font-headings);
        }
        
        .product-description {
            color: var(--text-color);
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .product-price {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--primary-color);
        }
        
        .product-rating {
            color: #f1c40f;
            display: flex;
            align-items: center;
        }
        
        .product-rating .count {
            color: var(--text-color);
            font-size: 0.9rem;
            margin-left: 5px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .search-sort-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .search-form {
            display: flex;
            flex: 1;
            max-width: 500px;
        }
        
        .search-form input {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-right: none;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
            width: 100%;
            font-family: var(--font-body);
        }
        
        .search-form button {
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .search-form button:hover {
            background-color: var(--primary-color-dark);
        }
        
        .sort-container {
            display: flex;
            align-items: center;
        }
        
        .sort-container label {
            margin-right: 10px;
            font-weight: 600;
            color: var(--text-color);
        }
        
        .sort-container select {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            background-color: white;
            font-family: var(--font-body);
            cursor: pointer;
        }
        
        .results-count {
            margin-bottom: 20px;
            color: var(--text-color);
        }
        
        .product-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .search-sort-container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .search-form {
                max-width: 100%;
                width: 100%;
            }
            
            .sort-container {
                width: 100%;
            }
            
            .sort-container select {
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
    
    <div class="products-header">
        <div class="container">
            <h1>Healthcare Products & Solutions</h1>
            <p>Discover innovative medical technology solutions designed to improve patient outcomes and streamline healthcare operations.</p>
        </div>
    </div>
    
    <div class="container products-container">
        <div class="products-card">
            <div class="nav-tabs">
                <div class="nav-tab active" onclick="showTab('all-products')">All Products</div>
                <div class="nav-tab" onclick="showTab('top-visited')">Most Visited</div>
                <div class="nav-tab" onclick="showTab('top-rated')">Top Rated</div>
                <div class="nav-tab" onclick="showTab('newest')">Newest</div>
                <div class="nav-tab" onclick="showTab('trending')">Trending</div>
                <div class="nav-tab" onclick="showTab('recommended')">Most Recommended</div>
                <?php if (!empty($recentlyVisited)): ?>
                <div class="nav-tab" onclick="showTab('recently-viewed')">Recently Viewed</div>
                <?php endif; ?>
            </div>

            <div id="all-products" class="tab-content active">
                <div class="search-sort-container">
                    <form class="search-form" method="GET" action="">
                        <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <?php if ($selectedCategory): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategory); ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['sort'])): ?>
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($_GET['sort']); ?>">
                <?php endif; ?>
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    
                    <div class="sort-container">
                        <label for="sort-by">Sort By:</label>
                        <select id="sort-by" onchange="window.location = this.value;">
                            <option value="?sort=name_asc<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'name_asc') echo 'selected'; ?>>Name (A to Z)</option>
                            <option value="?sort=name_desc<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'name_desc') echo 'selected'; ?>>Name (Z to A)</option>
                            <option value="?sort=price_low<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'price_low') echo 'selected'; ?>>Price (Low to High)</option>
                            <option value="?sort=price_high<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'price_high') echo 'selected'; ?>>Price (High to Low)</option>
                            <option value="?sort=newest<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'newest') echo 'selected'; ?>>Newest First</option>
                            <option value="?sort=oldest<?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $selectedCategory ? '&category='.urlencode($selectedCategory) : ''; ?>" <?php if($sortBy == 'oldest') echo 'selected'; ?>>Oldest First</option>
                        </select>
                    </div>
                </div>
                
                <div class="category-filter">
                    <a href="?<?php echo $searchTerm ? 'search='.urlencode($searchTerm).'&' : ''; echo $sortBy ? 'sort='.$sortBy : ''; ?>" class="category-btn <?php echo !$selectedCategory ? 'active' : ''; ?>">All Categories</a>
                    <?php foreach ($categories as $category): ?>
                    <a href="?category=<?php echo urlencode($category); ?><?php echo $searchTerm ? '&search='.urlencode($searchTerm) : ''; echo $sortBy ? '&sort='.$sortBy : ''; ?>" class="category-btn <?php echo $selectedCategory == $category ? 'active' : ''; ?>"><?php echo htmlspecialchars($category); ?></a>
                    <?php endforeach; ?>
                </div>
                
                <div class="results-count">
                    Showing <?php echo $productCount; ?> product<?php echo $productCount != 1 ? 's' : ''; ?>
                    <?php if ($searchTerm): ?> for "<?php echo htmlspecialchars($searchTerm); ?>"<?php endif; ?>
                    <?php if ($selectedCategory): ?> in <?php echo htmlspecialchars($selectedCategory); ?><?php endif; ?>
                </div>
                
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');">
                            <?php if (isset($product['is_new']) && $product['is_new']): ?>
                            <div class="product-badge">New</div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                                <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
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
                                    <span class="count">(<?php echo $rating['review_count']; ?>)</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Most Visited Products Tab -->
            <div id="top-visited" class="tab-content">
                <h2>Most Visited Products</h2>
                <p>Our most popular healthcare solutions based on visitor activity.</p>
                
                <div class="product-grid">
                    <?php if (empty($mostVisited)): ?>
                    <p>No data available for most visited products.</p>
                    <?php else: ?>
                    <?php foreach ($mostVisited as $product): ?>
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                            <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <span><i class="fas fa-eye"></i> <?php echo isset($product['visit_count']) ? $product['visit_count'] : 0; ?> visits</span>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
            </div>

            <!-- Top Rated Products Tab -->
            <div id="top-rated" class="tab-content">
                <h2>Highest Rated Products</h2>
                <p>Our healthcare solutions with the best reviews from medical professionals.</p>
                    
                    <div class="product-grid">
                    <?php if (empty($topRated)): ?>
                    <p>No data available for top rated products.</p>
                    <?php else: ?>
                    <?php foreach ($topRated as $product): ?>
                            <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                            <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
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
                                    <span class="count">(<?php echo $product['review_count']; ?>)</span>
                                </div>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                                    </div>
                                </div>
            
            <!-- Newest Products Tab -->
            <div id="newest" class="tab-content">
                <h2>Newest Products</h2>
                <p>Our latest healthcare innovations fresh to the market.</p>
                
                <div class="product-grid">
                    <?php if (empty($newProducts)): ?>
                    <p>No data available for newest products.</p>
                    <?php else: ?>
                    <?php foreach ($newProducts as $product): ?>
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                            <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <span><i class="fas fa-calendar-alt"></i> <?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Trending Products Tab -->
            <div id="trending" class="tab-content">
                <h2>Trending Products</h2>
                <p>Healthcare solutions gaining popularity in the last 30 days.</p>
                    
                    <div class="product-grid">
                    <?php if (empty($fastestGrowing)): ?>
                    <p>No data available for trending products.</p>
                    <?php else: ?>
                    <?php foreach ($fastestGrowing as $product): ?>
                            <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                            <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <span><i class="fas fa-chart-line"></i> <?php echo isset($product['recent_visits']) ? $product['recent_visits'] : 0; ?> recent visits</span>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
            </div>
            
            <!-- Most Recommended Products Tab -->
            <div id="recommended" class="tab-content">
                <h2>Most Recommended Products</h2>
                <p>Healthcare solutions highly recommended by both patients and healthcare providers.</p>
                
                <div class="product-grid">
                    <?php if (empty($mostRecommended)): ?>
                    <p>No data available for recommended products.</p>
                    <?php else: ?>
                    <?php foreach ($mostRecommended as $product): ?>
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                                    <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <?php if (isset($product['recommendation_score'])): ?>
                                <span><i class="fas fa-thumbs-up"></i> Score: <?php echo round($product['recommendation_score'], 1); ?></span>
                                        <?php endif; ?>
                                    </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                                    </div>
                                </div>
            
            <!-- Recently Viewed Products Tab -->
            <?php if (!empty($recentlyVisited)): ?>
            <div id="recently-viewed" class="tab-content">
                <h2>Recently Viewed Products</h2>
                <p>Healthcare solutions you've viewed recently.</p>
                
                <div class="product-grid">
                    <?php foreach ($recentlyVisited as $product): ?>
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 150)) . '...'; ?></p>
                            <div class="product-meta">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script>
        function showTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.style.display = 'none';
            });
            
            // Show the selected tab content
            document.getElementById(tabId).style.display = 'block';
            
            // Update active tab
            document.querySelectorAll('.nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Find the tab that was clicked and set it as active
            document.querySelectorAll('.nav-tab').forEach(tab => {
                if (tab.textContent.toLowerCase().includes(tabId.replace('-', ' ')) || 
                    (tabId === 'all-products' && tab.textContent.trim() === 'All Products')) {
                    tab.classList.add('active');
                }
            });
        }
    </script>
</body>
</html> 