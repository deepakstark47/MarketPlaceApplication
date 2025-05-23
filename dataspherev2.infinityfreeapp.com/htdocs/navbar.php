<?php
require_once dirname(__FILE__) . '/user_service.php';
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
?>
<nav>
    <div class="container">
        <div class="logo">
            <a href="<?php echo $basePath; ?>index.php">
                <i class="fas fa-chart-bar"></i> <?php echo $config['company_name']; ?>
            </a>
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
                <li class="dropdown">
                    <a href="<?php echo $basePath; ?>services.php" <?php if($currentPage == 'services.php') echo 'class="active"'; ?>>
                        Solutions
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $basePath; ?>services.php">All Solutions</a></li>
                        <li><a href="<?php echo $basePath; ?>services.php#analytics">Data Analytics</a></li>
                        <li><a href="<?php echo $basePath; ?>services.php#visualization">Data Visualization</a></li>
                        <li><a href="<?php echo $basePath; ?>services.php#consulting">AI Consulting</a></li>
                    </ul>
                </li>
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
                <li><a href="<?php echo $basePath; ?>contact_sales.php" <?php if($currentPage == 'contact_sales.php') echo 'class="active"'; ?>>Contact</a></li>
                <?php if ($navIsLoggedIn && isset($navCurrentUser['is_admin']) && $navCurrentUser['is_admin']): ?>
                    <li><a href="<?php echo $basePath; ?>admin/index.php">Admin</a></li>
                <?php endif; ?>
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
/* Custom styling for DataSphere navbar */
nav {
    background-color: #ffffff;
    border-bottom: 1px solid rgba(90, 40, 125, 0.1);
}

.logo a {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    color: var(--primary-color);
    position: relative;
    padding-bottom: 5px;
}

.logo a i {
    color: var(--secondary-color);
    margin-right: 8px;
}

.logo a:hover {
    color: var(--primary-color);
}

.logo a:hover i {
    color: var(--accent-color);
}

.menu li a {
    font-weight: 600;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
}

.menu li a.active {
    color: var(--accent-color);
    background-color: var(--accent-color-light);
}

.dropdown-menu {
    border: 1px solid var(--primary-color-light);
}

.auth-buttons a {
    font-weight: 600;
}

.user-menu-toggle {
    color: var(--primary-color);
}

.user-menu-toggle i {
    color: var(--secondary-color);
}

.search-icon {
    color: var(--primary-color);
}

.search-icon:hover {
    color: var(--accent-color);
}

/* Animation for dropdown */
.dropdown-menu {
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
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