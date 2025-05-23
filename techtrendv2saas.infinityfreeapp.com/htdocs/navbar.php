<?php
require_once dirname(__FILE__) . '/user_service.php';

// Include the site configuration
require_once dirname(__FILE__) . '/config/site_config.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Create User Service instance
$navUserService = new UserService();
$navIsLoggedIn = $navUserService->isLoggedIn();
$navCurrentUser = $navIsLoggedIn ? $navUserService->getCurrentUser() : null;

// Get current page
$currentPage = basename($_SERVER['PHP_SELF']);

// Determine if we're in a subdirectory
$isInSubdir = strpos($_SERVER['PHP_SELF'], '/products/') !== false 
    || strpos($_SERVER['PHP_SELF'], '/admin/') !== false
    || strpos($_SERVER['PHP_SELF'], '/user/') !== false;

// Set the base path for links
$basePath = $isInSubdir ? '../' : '';

// Get site title from configuration
$siteTitle = getConfig('site.title');

// Get marketplace URL
$marketplaceUrl = getConfig('urls.marketplace');
?>
<nav>
    <div class="container">
        <div class="logo">
            <a href="<?php echo $basePath; ?>index.php"><?php echo htmlspecialchars($siteTitle); ?></a>
        </div>
        
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon">
            <span></span>
            <span></span>
            <span></span>
        </label>
        
        <div class="navigation">
            <ul class="menu">
                <li><a href="<?php echo $basePath; ?>index.php" <?php if($currentPage == 'index.php') echo 'class="active"'; ?>>Home</a></li>
                <li><a href="<?php echo $basePath; ?>about.php" <?php if($currentPage == 'about.php') echo 'class="active"'; ?>>About</a></li>
                <li><a href="<?php echo $basePath; ?>services.php" <?php if($currentPage == 'services.php') echo 'class="active"'; ?>>Services</a></li>
                <li class="dropdown">
                    <a href="<?php echo $basePath; ?>products.php" <?php if($currentPage == 'products.php') echo 'class="active"'; ?>>
                        Products
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $basePath; ?>products.php">All Products</a></li>
                        <li><a href="<?php echo $basePath; ?>top_products.php">Top Products</a></li>
                        <li><a href="<?php echo $basePath; ?>company_top_products.php">Top 5 Showcase</a></li>
                        <li><a href="<?php echo $basePath; ?>search_products.php">Search Products</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo $basePath; ?>contacts.php" <?php if($currentPage == 'contacts.php') echo 'class="active"'; ?>>Contact</a></li>
                <?php if ($navIsLoggedIn && isset($navCurrentUser['is_admin']) && $navCurrentUser['is_admin']): ?>
                    <li><a href="<?php echo $basePath; ?>admin/index.php">Admin</a></li>
                <?php endif; ?>
                <!-- Link to the marketplace -->
                <li><a href="<?php echo $marketplaceUrl; ?>" target="_blank">Marketplace</a></li>
            </ul>
            
            <div class="auth-buttons">
                <?php if ($navIsLoggedIn): ?>
                    <div class="user-dropdown">
                        <a href="#" class="user-menu-toggle">
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($navCurrentUser['username']); ?>
                        </a>
                        <ul class="user-dropdown-menu">
                            <li><a href="<?php echo $basePath; ?>user/profile.php">My Profile</a></li>
                            <li><a href="<?php echo $basePath; ?>user/my_reviews.php">My Reviews</a></li>
                            <li><a href="<?php echo $basePath; ?>user/visit_history.php">Visit History</a></li>
                            <li><a href="<?php echo $basePath; ?>user/activity.php">Activity</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo $basePath; ?>logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo $basePath; ?>login.php" class="btn-small <?php if($currentPage == 'login.php') echo 'active'; ?>">Login</a>
                    <a href="<?php echo $basePath; ?>register.php" class="btn-small <?php if($currentPage == 'register.php') echo 'active'; ?>">Register</a>
                <?php endif; ?>
                <a href="<?php echo $basePath; ?>search_products.php" class="search-icon">
                    <i class="fas fa-search"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
.navbar {
    background-color: var(--primary-color);
    padding: 1rem 0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.navbar .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar-brand a {
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    text-decoration: none;
}

.navbar-menu {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.navbar-menu a {
    color: white;
    text-decoration: none;
    transition: color 0.3s ease;
}

.navbar-menu a:hover {
    color: var(--secondary-color);
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.username {
    color: white;
    font-weight: 500;
}

.btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
}

.btn-secondary {
    background-color: var(--secondary-color);
    color: white;
}

.btn-secondary:hover {
    background-color: var(--secondary-color-dark);
}

.user-dropdown-menu {
    position: absolute;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 4px;
    min-width: 200px;
    z-index: 1000;
    display: none;
}

.user-dropdown-menu li {
    display: block;
}

.user-dropdown-menu li a {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
}

.user-dropdown-menu li a:hover {
    background-color: #f5f5f5;
}

.user-dropdown-menu li.divider {
    height: 1px;
    background-color: #e5e5e5;
    margin: 5px 0;
}

.user-dropdown:hover .user-dropdown-menu {
    display: block;
}
</style>
<script src="<?php echo $basePath; ?>js/dropdown.js"></script>