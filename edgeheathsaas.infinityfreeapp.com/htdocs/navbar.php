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
<nav class="futureedge-nav">
    <div class="container">
        <div class="logo">
            <a href="<?php echo $basePath; ?>index.php">
                <i class="fas fa-heartbeat"></i> <?php echo $config['company_name']; ?> <span>Health</span>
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
                <li><a href="<?php echo $basePath; ?>about.php" <?php if($currentPage == 'about.php') echo 'class="active"'; ?>>About Us</a></li>
                <li class="dropdown">
                    <a href="<?php echo $basePath; ?>healthcare-solutions.php" <?php if($currentPage == 'healthcare-solutions.php') echo 'class="active"'; ?>>
                        Healthcare Solutions
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $basePath; ?>healthcare-solutions.php">All Solutions</a></li>
                        <li><a href="<?php echo $basePath; ?>healthcare-solutions.php#diagnostics">AI Diagnostics</a></li>
                        <li><a href="<?php echo $basePath; ?>healthcare-solutions.php#monitoring">Remote Monitoring</a></li>
                        <li><a href="<?php echo $basePath; ?>healthcare-solutions.php#telemedicine">Telemedicine</a></li>
                        <li><a href="<?php echo $basePath; ?>healthcare-solutions.php#genomics">Genomics</a></li>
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
                    <li><a href="<?php echo $basePath; ?>admin/index.php">Admin Portal</a></li>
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
                    <a href="<?php echo $basePath; ?>login.php" class="btn-login <?php if($currentPage == 'login.php') echo 'active'; ?>">Login</a>
                    <a href="<?php echo $basePath; ?>register.php" class="btn-register <?php if($currentPage == 'register.php') echo 'active'; ?>">Register</a>
                <?php endif; ?>
                <a href="<?php echo $basePath; ?>search_products.php" class="search-icon">
                    <i class="fas fa-search"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
/* FutureEdge Health Navbar Styling */
:root {
    --primary-color: #0066cc;
    --primary-dark: #004c99;
    --primary-light: #e6f2ff;
    --secondary-color: #00cc99;
    --accent-color: #ff3366;
    --text-color: #333333;
    --light-text: #ffffff;
    --light-gray: #f8f9fa;
    --medium-gray: #e9ecef;
    --border-color: #dee2e6;
    --box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
}

.futureedge-nav {
    background-color: #ffffff;
    box-shadow: 0 2px 10px rgba(0, 102, 204, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    padding: 10px 0;
}

.futureedge-nav .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.futureedge-nav .logo a {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    color: var(--primary-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    letter-spacing: -0.5px;
}

.futureedge-nav .logo a i {
    color: var(--accent-color);
    margin-right: 8px;
    font-size: 1.2em;
}

.futureedge-nav .logo span {
    color: var(--secondary-color);
}

#menu-toggle {
    display: none;
}

.menu-icon {
    display: none;
    cursor: pointer;
}

.menu-icon span {
    display: block;
    width: 25px;
    height: 3px;
    background: var(--primary-color);
    margin: 5px 0;
    border-radius: 3px;
    transition: all 0.3s ease;
}

.navigation {
    display: flex;
    align-items: center;
}

.menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    margin-right: 20px;
}

.menu li {
    position: relative;
    margin: 0 5px;
}

.menu li a {
    font-family: 'Nunito Sans', sans-serif;
    display: block;
    padding: 10px 15px;
    color: var(--text-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border-radius: 5px;
}

.menu li a:hover {
    color: var(--primary-color);
    background-color: var(--primary-light);
}

.menu li a.active {
    color: var(--light-text);
    background-color: var(--primary-color);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    width: 220px;
    border-radius: 5px;
    box-shadow: var(--box-shadow);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    z-index: 999;
    padding: 5px 0;
    border: 1px solid var(--border-color);
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-menu li {
    margin: 0;
    width: 100%;
}

.dropdown-menu li a {
    padding: 10px 20px;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    border-radius: 0;
}

.dropdown-menu li a:hover {
    background-color: var(--primary-light);
}

.auth-buttons {
    display: flex;
    align-items: center;
}

.auth-buttons a {
    text-decoration: none;
}

.btn-login, .btn-register {
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    margin-left: 10px;
}

.btn-login {
    color: var(--primary-color);
    border: 1px solid var(--primary-color);
}

.btn-login:hover {
    background-color: var(--primary-light);
}

.btn-register {
    color: #fff;
    background-color: var(--primary-color);
}

.btn-register:hover {
    background-color: var(--primary-dark);
}

.search-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    color: var(--primary-color);
    margin-left: 10px;
    transition: all 0.3s ease;
}

.search-icon:hover {
    background-color: var(--primary-light);
}

.user-dropdown {
    position: relative;
}

.user-menu-toggle {
    display: flex;
    align-items: center;
    padding: 8px 15px;
    border-radius: 20px;
    color: var(--primary-color);
    font-weight: 600;
    transition: all 0.3s ease;
    background-color: var(--primary-light);
}

.user-menu-toggle i {
    margin-right: 5px;
}

.user-menu-toggle:hover {
    background-color: var(--primary-light);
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

/* Responsive adjustments */
@media (max-width: 992px) {
    .menu-icon {
        display: block;
    }
    
    .navigation {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border-top: 1px solid var(--border-color);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        flex-direction: column;
        align-items: stretch;
        padding: 10px 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }
    
    #menu-toggle:checked ~ .navigation {
        max-height: 1000px;
    }
    
    .menu {
        flex-direction: column;
        margin-right: 0;
    }
    
    .menu li {
        margin: 0;
    }
    
    .dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        box-shadow: none;
        width: 100%;
        display: none;
        margin-left: 15px;
        border: none;
    }
    
    .dropdown:hover .dropdown-menu {
        display: block;
    }
    
    .auth-buttons {
        flex-direction: column;
        align-items: stretch;
        padding: 10px 15px;
    }
    
    .auth-buttons a {
        margin: 5px 0;
    }
    
    .user-dropdown {
        width: 100%;
    }
    
    .user-menu-toggle {
        width: 100%;
        justify-content: center;
    }
    
    .user-dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        box-shadow: none;
        display: none;
        border: none;
        background-color: var(--light-gray);
    }
    
    .user-dropdown:hover .user-dropdown-menu {
        display: block;
    }
    
    .search-icon {
        margin: 10px auto;
    }
}
</style>
<script src="<?php echo $basePath; ?>js/dropdown.js"></script>