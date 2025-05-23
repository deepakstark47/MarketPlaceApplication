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

// Include tracking helper
require_once 'includes/tracking_helper.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Track page visit
$user_id = $isLoggedIn ? $currentUser['user_id'] : null;
trackPageVisit($user_id, null, 'TechTrend Innovations - Products', null);

// Get all products
$allProducts = $productService->getAllProducts();

// Get all categories for filter
$categories = $productService->getProductCategories();

// Handle category filter
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';
$filteredProducts = $selectedCategory ? $productService->getProductsByCategory($selectedCategory) : $allProducts;

// Handle search filter
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
if ($searchTerm) {
    $filteredProducts = $productService->searchProducts($searchTerm, $selectedCategory ?: null);
}

// Handle sort options
$sortOption = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';
usort($filteredProducts, function($a, $b) use ($sortOption, $productService) {
    switch ($sortOption) {
        case 'name_desc':
            return strcasecmp($b['name'], $a['name']);
        case 'price_asc':
            return $a['price'] - $b['price'];
        case 'price_desc':
            return $b['price'] - $a['price'];
        case 'newest':
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        case 'oldest':
            return strtotime($a['created_at']) - strtotime($b['created_at']);
        case 'name_asc':
        default:
            return strcasecmp($a['name'], $b['name']);
    }
});

// Get recently visited products if user is logged in
$recentlyVisited = [];
if ($isLoggedIn) {
    $recentlyVisited = $productService->getRecentlyVisitedProducts($currentUser['user_id']);
}

// Get most visited products
$mostVisited = $productService->getMostVisitedProducts();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - TechTrend Innovations</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .products-container {
            padding: 50px 0;
        }
        .filters-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
        }
        .filter-buttons {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        .filter-buttons button {
            padding: 10px 20px;
        }
        .results-info {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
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
        .product-meta {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .product-price {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .empty-results {
            text-align: center;
            padding: 50px 0;
            color: #666;
        }
        .empty-results i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        .empty-results h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .category-badge {
            display: inline-block;
            background-color: #f0f0f0;
            color: #666;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }
        .active-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .active-filter {
            background-color: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
        }
        .active-filter i {
            margin-left: 5px;
            cursor: pointer;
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
        .top-categories {
            margin-bottom: 40px;
        }
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .category-button {
            background-color: #f0f0f0;
            color: #333;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .category-button:hover,
        .category-button.active {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>All Products & Services</h1>
            <p>Browse our complete catalog of innovative solutions</p>
        </div>
    </header>
    
    <main class="container products-container">
        <div class="top-categories">
            <h2 class="section-title">Categories</h2>
            <div class="category-buttons">
                <a href="products.php" class="category-button <?php echo empty($selectedCategory) ? 'active' : ''; ?>">All Categories</a>
                <?php foreach ($categories as $category): ?>
                <a href="products.php?category=<?php echo urlencode($category); ?>" 
                   class="category-button <?php echo $selectedCategory === $category ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="filters-section">
            <form action="products.php" method="GET" class="filter-form">
                <?php if ($selectedCategory): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategory); ?>">
                <?php endif; ?>
                
                <div class="filter-group">
                    <label for="search">Search Products</label>
                    <input type="text" id="search" name="search" placeholder="Enter keywords..." 
                           value="<?php echo htmlspecialchars($searchTerm); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="sort">Sort By</label>
                    <select id="sort" name="sort">
                        <option value="name_asc" <?php echo $sortOption === 'name_asc' ? 'selected' : ''; ?>>Name (A to Z)</option>
                        <option value="name_desc" <?php echo $sortOption === 'name_desc' ? 'selected' : ''; ?>>Name (Z to A)</option>
                        <option value="price_asc" <?php echo $sortOption === 'price_asc' ? 'selected' : ''; ?>>Price (Low to High)</option>
                        <option value="price_desc" <?php echo $sortOption === 'price_desc' ? 'selected' : ''; ?>>Price (High to Low)</option>
                        <option value="newest" <?php echo $sortOption === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="oldest" <?php echo $sortOption === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                    </select>
                </div>
                
                <div class="filter-buttons">
                    <button type="submit" class="btn">Apply Filters</button>
                    <a href="products.php" class="btn btn-outline">Reset</a>
                </div>
            </form>
            
            <?php if ($searchTerm || $selectedCategory): ?>
            <div class="active-filters">
                <?php if ($searchTerm): ?>
                <div class="active-filter">
                    Search: <?php echo htmlspecialchars($searchTerm); ?>
                    <a href="<?php echo $selectedCategory ? "products.php?category=" . urlencode($selectedCategory) . "&sort=" . urlencode($sortOption) : "products.php?sort=" . urlencode($sortOption); ?>">
                        <i class="fas fa-times"></i>
                    </a>
                        </div>
                <?php endif; ?>
                
                <?php if ($selectedCategory): ?>
                <div class="active-filter">
                    Category: <?php echo htmlspecialchars($selectedCategory); ?>
                    <a href="<?php echo $searchTerm ? "products.php?search=" . urlencode($searchTerm) . "&sort=" . urlencode($sortOption) : "products.php?sort=" . urlencode($sortOption); ?>">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="results-info">
            <p>Showing <?php echo count($filteredProducts); ?> products</p>
            <?php if (!empty($filteredProducts)): ?>
            <a href="top_products.php" class="btn btn-sm">View Top Products</a>
            <?php endif; ?>
        </div>

        <?php if (empty($filteredProducts)): ?>
        <div class="empty-results">
            <i class="fas fa-search"></i>
            <h3>No products found</h3>
            <p>Try adjusting your search or filter criteria</p>
        </div>
            <?php else: ?>
        <div class="product-grid">
            <?php foreach ($filteredProducts as $product): ?>
            <div class="product-card">
                <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                <div class="product-info">
                    <?php if (!empty($product['category'])): ?>
                    <div class="category-badge"><?php echo htmlspecialchars($product['category']); ?></div>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
                    <div class="product-meta">
                        <span>Added on <?php echo date('M j, Y', strtotime($product['created_at'])); ?></span>
                    </div>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <a href="products/product.php?id=<?php echo $product['product_id']; ?>" class="btn">Learn More</a>
                </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
    </main>
    
    <?php include 'footer.php'; ?>

    <script>
        // Add any JavaScript functionality here if needed
    </script>
</body>
</html> 