<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get sorting parameters
$sortBy = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'name';
$sortDir = isset($_GET['sort_dir']) ? $_GET['sort_dir'] : 'asc';

// Get filtering parameters
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : null;
$category = isset($_GET['category']) ? $_GET['category'] : null;

// Get filtered products
$products = getFilteredProducts($companyId, $category, $sortBy, $sortDir);

// Get all categories for the filter dropdown
$categories = getAllCategories();

// Get all companies for the filter dropdown
$companies = getAllCompanies();

// Page title
$pageTitle = "Marketplace Products";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #00b86b;
            --primary-hover: #1de9b6;
            --dark-bg: #101113;
            --card-bg: #181b1f;
            --text-light: #e6f4ea;
        }
        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
        }
        .rating { color: #ffc107; }
        .product-price { 
            font-weight: bold; 
            color: var(--primary-color); 
            font-size: 1.2rem;
            background: rgba(0, 184, 107, 0.1);
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .company-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background-color: rgba(0, 184, 107, 0.2);
            border-radius: 3px;
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }
        .card-img-top {
            height: 180px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .filter-section {
            background-color: rgba(0, 184, 107, 0.05);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(0, 184, 107, 0.1);
        }
        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        .filter-group {
            margin-bottom: 1rem;
        }
        .filter-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        .active-filter {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            background-color: var(--card-bg);
            border: 1px solid rgba(0, 184, 107, 0.1);
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 184, 107, 0.1);
            border-color: var(--primary-color);
        }
        .card-title {
            color: var(--text-light);
            font-weight: 600;
        }
        .card-text {
            color: rgba(230, 244, 234, 0.85);
        }
        .sort-link {
            color: #b0b0b0;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            transition: all 0.2s ease;
        }
        .sort-link:hover {
            color: var(--primary-color);
            background-color: rgba(0, 184, 107, 0.1);
        }
        .sort-link.active {
            color: var(--primary-color);
            font-weight: 600;
            background-color: rgba(0, 184, 107, 0.1);
        }
        .sort-icon {
            margin-left: 0.25rem;
        }
        .btn-primary {
            background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #1de9b6 0%, #00b86b 100%);
            box-shadow: 0 4px 12px rgba(0, 184, 107, 0.2);
        }
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .btn-outline-secondary {
            border-color: #6c757d;
            color: #b0b0b0;
        }
        .btn-outline-secondary:hover {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--text-light);
            border-color: #b0b0b0;
        }
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 184, 107, 0.2);
            color: var(--text-light);
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-color);
            color: var(--text-light);
            box-shadow: 0 0 0 0.25rem rgba(0, 184, 107, 0.25);
        }
        .badge.bg-light {
            background-color: rgba(0, 184, 107, 0.2) !important;
            color: var(--text-light) !important;
            font-weight: 500;
        }
        .category-dropdown {
            max-height: 200px;
            overflow-y: auto;
            scrollbar-width: thin;
            border-radius: 5px;
            background-color: var(--card-bg);
            border: 1px solid rgba(0, 184, 107, 0.2);
            padding: 10px;
        }
        .category-dropdown::-webkit-scrollbar {
            width: 5px;
        }
        .category-dropdown::-webkit-scrollbar-thumb {
            background-color: var(--primary-color);
            border-radius: 10px;
        }
        .category-pill {
            display: inline-block;
            margin: 3px;
            padding: 5px 10px;
            border-radius: 20px;
            background-color: rgba(0, 184, 107, 0.1);
            color: var(--text-light);
            transition: all 0.2s ease;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .category-pill:hover {
            background-color: rgba(0, 184, 107, 0.2);
            color: var(--primary-color);
        }
        .category-pill.active {
            background-color: var(--primary-color);
            color: white;
        }
        .lead {
            color: #b0b0b0;
        }
        .page-header {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .page-header:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%);
        }
        .rating { 
            color: #ffc107; 
            font-weight: 500;
        }
        .rating-count {
            color: var(--text-light);
            margin-left: 5px;
            font-size: 0.9rem;
        }
        .price-badge {
            font-weight: 600;
            font-size: 1.0rem;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="card p-4 mb-4">
            <h1 class="page-header"><?php echo $pageTitle; ?></h1>
            <p class="lead">Browse and filter all products available across our partner companies</p>
            
            <!-- Search & Sort Bar -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <form action="search.php" method="GET" class="d-flex">
                        <input type="text" name="query" class="form-control me-2" placeholder="Search products...">
                        <?php if ($companyId): ?><input type="hidden" name="company_id" value="<?php echo $companyId; ?>"><?php endif; ?>
                        <?php if ($category): ?><input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>"><?php endif; ?>
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <div class="dropdown w-100">
                        <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Sort: <?php 
                                $currentSort = 'Name (A-Z)';
                                if ($sortBy == 'name' && $sortDir == 'desc') $currentSort = 'Name (Z-A)';
                                else if ($sortBy == 'price' && $sortDir == 'asc') $currentSort = 'Price (Low-High)';
                                else if ($sortBy == 'price' && $sortDir == 'desc') $currentSort = 'Price (High-Low)';
                                else if ($sortBy == 'rating' && $sortDir == 'desc') $currentSort = 'Top Rated';
                                else if ($sortBy == 'newest' && $sortDir == 'desc') $currentSort = 'Newest First';
                                else if ($sortBy == 'visits' && $sortDir == 'desc') $currentSort = 'Most Popular';
                                echo $currentSort;
                            ?>
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="sortDropdown">
                            <li><a class="dropdown-item <?php echo ($sortBy == 'name' && $sortDir == 'asc') ? 'active' : ''; ?>" href="products.php?sort_by=name&sort_dir=asc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Name (A-Z)</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'name' && $sortDir == 'desc') ? 'active' : ''; ?>" href="products.php?sort_by=name&sort_dir=desc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Name (Z-A)</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'price' && $sortDir == 'asc') ? 'active' : ''; ?>" href="products.php?sort_by=price&sort_dir=asc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Price (Low-High)</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'price' && $sortDir == 'desc') ? 'active' : ''; ?>" href="products.php?sort_by=price&sort_dir=desc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Price (High-Low)</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'rating' && $sortDir == 'desc') ? 'active' : ''; ?>" href="products.php?sort_by=rating&sort_dir=desc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Top Rated</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'newest' && $sortDir == 'desc') ? 'active' : ''; ?>" href="products.php?sort_by=newest&sort_dir=desc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Newest First</a></li>
                            <li><a class="dropdown-item <?php echo ($sortBy == 'visits' && $sortDir == 'desc') ? 'active' : ''; ?>" href="products.php?sort_by=visits&sort_dir=desc<?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?>">Most Popular</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Filter Section with Dropdowns -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="dropdown mb-3">
                        <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="companyDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php 
                                if ($companyId) {
                                    foreach ($companies as $c) {
                                        if ($c['company_id'] == $companyId) {
                                            echo 'Company: ' . htmlspecialchars($c['company_name']);
                                            break;
                                        }
                                    }
                                } else {
                                    echo 'Filter by Company';
                                }
                            ?>
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="companyDropdown">
                            <li><a class="dropdown-item <?php echo !$companyId ? 'active' : ''; ?>" href="products.php<?php echo $category ? "?category=" . urlencode($category) : ""; ?><?php echo $sortBy && $sortBy != 'name' ? ($category ? "&" : "?") . "sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>">All Companies</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach ($companies as $company): ?>
                            <li><a class="dropdown-item <?php echo $companyId == $company['company_id'] ? 'active' : ''; ?>" href="products.php?company_id=<?php echo $company['company_id']; ?><?php echo $category ? "&category=" . urlencode($category) : ""; ?><?php echo $sortBy && $sortBy != 'name' ? "&sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>"><?php echo htmlspecialchars($company['company_name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dropdown mb-3">
                        <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo $category ? 'Category: ' . htmlspecialchars($category) : 'Filter by Category'; ?>
                        </button>
                        <div class="dropdown-menu w-100 category-dropdown" aria-labelledby="categoryDropdown">
                            <a class="dropdown-item <?php echo !$category ? 'active' : ''; ?>" href="products.php<?php echo $companyId ? "?company_id=$companyId" : ""; ?><?php echo $sortBy && $sortBy != 'name' ? ($companyId ? "&" : "?") . "sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>">All Categories</a>
                            <div class="dropdown-divider"></div>
                            <?php foreach ($categories as $cat): ?>
                            <a class="dropdown-item <?php echo $category == $cat ? 'active' : ''; ?>" href="products.php?category=<?php echo urlencode($cat); ?><?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $sortBy && $sortBy != 'name' ? "&sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>"><?php echo htmlspecialchars($cat); ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Active Filters Display -->
            <?php if ($companyId || $category || ($sortBy && $sortBy != 'name' && $sortDir != 'asc')): ?>
            <div class="mb-4">
                <div class="d-flex align-items-center mb-2">
                    <h5 class="mb-0 me-2">Active Filters:</h5>
                    <a href="products.php" class="btn btn-sm btn-outline-primary">Clear All</a>
                </div>
                <div class="d-flex flex-wrap">
                    <?php if ($companyId): 
                        $companyName = '';
                        foreach ($companies as $c) {
                            if ($c['company_id'] == $companyId) {
                                $companyName = $c['company_name'];
                                break;
                            }
                        }
                    ?>
                    <div class="badge bg-primary me-2 mb-2 p-2">
                        Company: <?php echo htmlspecialchars($companyName); ?>
                        <a href="products.php<?php echo $category ? "?category=" . urlencode($category) : ""; ?><?php echo $sortBy && $sortBy != 'name' ? ($category ? "&" : "?") . "sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>" class="text-white ms-2"><i class="fas fa-times"></i></a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($category): ?>
                    <div class="badge bg-primary me-2 mb-2 p-2">
                        Category: <?php echo htmlspecialchars($category); ?>
                        <a href="products.php<?php echo $companyId ? "?company_id=$companyId" : ""; ?><?php echo $sortBy && $sortBy != 'name' ? ($companyId ? "&" : "?") . "sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>" class="text-white ms-2"><i class="fas fa-times"></i></a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($sortBy && ($sortBy != 'name' || $sortDir != 'asc')): 
                        $sortLabel = '';
                        if ($sortBy == 'name') $sortLabel = 'Name';
                        else if ($sortBy == 'price') $sortLabel = 'Price';
                        else if ($sortBy == 'rating') $sortLabel = 'Rating';
                        else if ($sortBy == 'newest') $sortLabel = 'Date Added';
                        else if ($sortBy == 'visits') $sortLabel = 'Popularity';
                    ?>
                    <div class="badge bg-primary me-2 mb-2 p-2">
                        Sorted by: <?php echo $sortLabel; ?> (<?php echo $sortDir == 'asc' ? 'Low to High' : 'High to Low'; ?>)
                        <a href="products.php<?php echo $companyId ? "?company_id=$companyId" : ""; ?><?php echo $category ? ($companyId ? "&" : "?") . "category=" . urlencode($category) : ""; ?>" class="text-white ms-2"><i class="fas fa-times"></i></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Category Filters as Pills - Visible only when there's a reasonable number of categories -->
            <?php if (count($categories) <= 15): ?>
            <div class="mb-4">
                <h5 class="mb-2">Categories:</h5>
                <div class="d-flex flex-wrap">
                    <a href="products.php<?php echo $companyId ? "?company_id=$companyId" : ""; ?><?php echo $sortBy && $sortBy != 'name' ? ($companyId ? "&" : "?") . "sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>" class="category-pill <?php echo !$category ? 'active' : ''; ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="products.php?category=<?php echo urlencode($cat); ?><?php echo $companyId ? "&company_id=$companyId" : ""; ?><?php echo $sortBy && $sortBy != 'name' ? "&sort_by=$sortBy&sort_dir=$sortDir" : ""; ?>" class="category-pill <?php echo $category == $cat ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Products Display -->
            <?php if (empty($products)): ?>
                <div class="alert alert-info">No products found matching your criteria.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card h-100">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                
                                <?php if (isset($product['average_rating']) && isset($product['review_count']) && $product['review_count'] > 0): ?>
                                <div class="rating mb-2">
                                    <?php
                                    $rating = round($product['average_rating']);
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo ($i <= $rating) ? '★' : '☆';
                                    }
                                    ?>
                                    <span class="rating-count">(<?php echo $product['review_count']; ?> <?php echo $product['review_count'] == 1 ? 'review' : 'reviews'; ?>)</span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (isset($product['category']) && $product['category']): ?>
                                <div class="mb-2">
                                    <span class="badge bg-light"><?php echo htmlspecialchars($product['category']); ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <p class="product-price mb-3">$<?php echo number_format($product['price'], 2); ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                    <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-4">
                    <p>Showing <?php echo count($products); ?> products</p>
                </div>
            <?php endif; ?>
            
            <div class="text-center mt-4">
                <p>Looking for our most popular products?</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="top_products.php" class="btn btn-outline-primary">Top Products</a>
                    <a href="marketplace_top_products.php" class="btn btn-outline-primary">Top 5 Showcase</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 