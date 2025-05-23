<?php
require_once 'user_service.php';
require_once 'product_service.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get all categories
$categories = $productService->getProductCategories();

// Get search parameters
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Get products based on search parameters
$products = [];
if (!empty($searchTerm) || !empty($category)) {
    $products = $productService->searchProducts($searchTerm, !empty($category) ? $category : null);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products - TechTrend Innovations</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .search-container {
            margin: 50px 0;
        }
        .search-form {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 40px;
        }
        .search-form form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .search-form .form-group {
            flex: 1;
            min-width: 200px;
        }
        .search-results {
            margin-top: 30px;
        }
        .filter-section {
            margin-bottom: 30px;
        }
        .filter-title {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-chip {
            background-color: #f1f1f1;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .filter-chip:hover, .filter-chip.active {
            background-color: var(--primary-color);
            color: white;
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
        .product-category {
            display: inline-block;
            background-color: #f1f1f1;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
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
        .highlight {
            background-color: yellow;
            padding: 2px;
        }
        .no-results {
            text-align: center;
            padding: 50px 0;
        }
        .no-results i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 20px;
        }
        .no-results h3 {
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .search-form form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <header>
        <div class="container">
            <h1>Search Products</h1>
            <p>Find the perfect solution for your business needs</p>
        </div>
    </header>
    
    <main class="container search-container">
        <div class="search-form">
            <form action="search_products.php" method="GET">
                <div class="form-group">
                    <label for="search">Search Term:</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Enter keywords...">
                </div>
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category == $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="align-self: flex-end;">
                    <button type="submit" class="btn">Search</button>
                    <a href="search_products.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
        
        <div class="search-results">
            <?php if (!empty($searchTerm) || !empty($category)): ?>
                <h2>Search Results</h2>
                <?php if (empty($products)): ?>
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h3>No results found</h3>
                        <p>Try adjusting your search criteria or browse our product categories below.</p>
                    </div>
                <?php else: ?>
                    <p>Found <?php echo count($products); ?> product(s) matching your search criteria.</p>
                    
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
                                <div class="product-info">
                                    <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                                    <h3><?php 
                                        if (!empty($searchTerm) && stripos($product['name'], $searchTerm) !== false) {
                                            echo preg_replace('/(' . preg_quote($searchTerm, '/') . ')/i', '<span class="highlight">$1</span>', htmlspecialchars($product['name']));
                                        } else {
                                            echo htmlspecialchars($product['name']);
                                        }
                                    ?></h3>
                                    <p><?php 
                                        $desc = substr($product['description'], 0, 120) . '...';
                                        if (!empty($searchTerm) && stripos($desc, $searchTerm) !== false) {
                                            echo preg_replace('/(' . preg_quote($searchTerm, '/') . ')/i', '<span class="highlight">$1</span>', htmlspecialchars($desc));
                                        } else {
                                            echo htmlspecialchars($desc);
                                        }
                                    ?></p>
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
                <?php endif; ?>
            <?php else: ?>
                <div class="filter-section">
                    <h2 class="filter-title">Browse by Category</h2>
                    <div class="filter-options">
                        <?php foreach ($categories as $cat): ?>
                            <a href="search_products.php?category=<?php echo urlencode($cat); ?>" class="filter-chip">
                                <?php echo htmlspecialchars($cat); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <p>Use the search form above to find products, or browse our categories to explore our offerings.</p>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <script>
        // Simple script to make the filter chips interactive
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
            });
        });
    </script>
</body>
</html> 