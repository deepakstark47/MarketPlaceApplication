<?php
// Get the current page name for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Get site title from config
$siteTitle = isset($config['site_title']) ? $config['site_title'] : 'Enterprise Marketplace';

// Get base URL from config
$baseUrl = isset($config['base_url']) ? $config['base_url'] : '/MarketPlace';
?>
<nav class="navbar navbar-expand-lg" style="background: #101113; box-shadow: 0 2px 16px 0 rgba(0,184,107,0.08);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $baseUrl; ?>/index.php" style="color: #00b86b; font-size: 2rem; letter-spacing: 1px;">
            <i class="fas fa-store"></i> <?php echo htmlspecialchars($siteTitle); ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo ' active'; ?>" href="<?php echo $baseUrl; ?>/index.php" style="color: #e6f4ea;">
                        Home
                    </a>
                </li>
                
                <!-- Company Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="companiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #e6f4ea;">
                        Companies
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="companiesDropdown">
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/all_products.php">All Products</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php 
                        // Get all companies for the dropdown
                        $companies = getAllCompanies();
                        foreach ($companies as $company): 
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?php echo $baseUrl; ?>/company_products.php?company_id=<?php echo $company['company_id']; ?>">
                                <?php echo htmlspecialchars($company['company_name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="marketplaceDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #e6f4ea;">
                        Marketplace
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="marketplaceDropdown">
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/products.php">Browse All Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/top_products.php">Top Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/marketplace_top_products.php">Top 5 Showcase</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/products.php?sort_by=newest&sort_dir=desc">Newest Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/products.php?sort_by=rating&sort_dir=desc">Best Rated Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/products.php?sort_by=visits&sort_dir=desc">Popular Products</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'facebook_public_listings.php') echo ' active'; ?>" href="<?php echo $baseUrl; ?>/facebook/facebook_public_listings.php" style="color: #e6f4ea; background: <?php echo (basename($_SERVER['PHP_SELF']) == 'facebook_public_listings.php') ? 'rgba(0, 255, 255, 0.2)' : 'transparent'; ?>;">
                        <i class="fab fa-facebook-square me-1"></i> Facebook Marketplace
                    </a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'facebook_products.php') echo ' active'; ?>" href="<?php echo $baseUrl; ?>/facebook/facebook_products.php" style="color: #e6f4ea; background: <?php echo (basename($_SERVER['PHP_SELF']) == 'facebook_products.php') ? '#4267B2' : 'transparent'; ?>;">
                        <i class="fas fa-plus-circle me-1"></i> My Facebook Products
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link<?php if(basename($_SERVER['PHP_SELF']) == 'contact_support.php') echo ' active'; ?>" href="<?php echo $baseUrl; ?>/contact_support.php" style="color: #e6f4ea;">
                        <i class="fas fa-headset me-1"></i> Contact Support
                    </a>
                </li>
                
                <li class="nav-item">
                    <form class="d-flex ms-2 navbar-search-form" action="<?php echo $baseUrl; ?>/search.php" method="get">
                        <input class="form-control form-control-lg me-2 navbar-search-input" type="search" name="query" placeholder="Search products" aria-label="Search">
                        <button class="btn btn-primary btn-lg navbar-search-btn" type="submit">Search</button>
                    </form>
                </li>
            </ul>
            
            <!-- User Menu -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/user/profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/user/my_reviews.php">My Reviews</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/user/visit_history.php">Visit History</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/facebook/facebook_products.php">My Facebook Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/facebook/facebook_public_listings.php">Facebook Marketplace</a></li>
                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/adminportal/dashboard.php">Admin Dashboard</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/contact_support.php"><i class="fas fa-headset me-2"></i>Contact Support</a></li>
                        <li><a class="dropdown-item" href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item ms-3">
                    <a class="btn btn-outline-primary btn-sm me-2" href="<?php echo $baseUrl; ?>/auth/login.php" style="border-color: #00b86b; color: #00b86b;">Login</a>
                    <a class="btn btn-primary btn-sm" href="<?php echo $baseUrl; ?>/auth/register.php" style="background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%); border: none; color: #fff;">Register</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<style>
/* Important fix - ensure navbar and dropdown are above all other content */
.navbar {
    position: relative;
    z-index: 9999 !important;
}
.navbar .nav-link.active, .navbar .nav-link:hover {
    color: #00b86b !important;
    font-weight: 600;
}
.navbar .dropdown-menu {
    position: absolute !important;
    z-index: 10000 !important;
    min-width: 220px;
    margin-top: 0.5rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
    border: 1px solid rgba(0, 184, 107, 0.3) !important;
    transform: none !important;
    background-color: #101113 !important;
    left: auto;
    padding: 8px 0;
}
/* Make dropdown items visible, styled and easier to click */
.dropdown-item {
    display: block;
    width: 100%;
    clear: both;
    font-weight: 500;
    color: #e6f4ea !important;
    padding: 10px 20px;
    text-align: inherit;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.dropdown-item:hover {
    background-color: rgba(0, 184, 107, 0.2) !important;
    color: #00b86b !important;
    transform: translateX(5px);
}
/* Add padding between dropdown items */
.navbar .dropdown-menu li {
    margin: 2px 0;
}
/* Create a hover area that keeps the dropdown visible */
.nav-item.dropdown::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    height: 20px;
    background: transparent;
}
.navbar .btn-primary.btn-sm:hover, .navbar .btn-outline-primary.btn-sm:hover {
    box-shadow: 0 2px 8px 0 rgba(0,184,107,0.18);
    color: #fff !important;
}
.navbar-search-form {
    flex: 1 1 350px;
    max-width: 420px;
    min-width: 220px;
}
.navbar-search-input {
    font-size: 1.15rem;
    padding: 0.75rem 1.25rem;
    border-radius: 10px;
    border: 2px solid #00b86b;
    background: #23272b;
    color: #e6f4ea;
    box-shadow: 0 2px 8px 0 rgba(0,184,107,0.10);
    width: 240px;
    max-width: 320px;
    transition: border 0.2s, box-shadow 0.2s;
}
.navbar-search-input:focus {
    border: 2px solid #1de9b6;
    outline: none;
    box-shadow: 0 4px 16px 0 rgba(0,184,107,0.18);
}
.navbar-search-btn {
    font-size: 1.1rem;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%);
    border: none;
    color: #fff;
    box-shadow: 0 2px 8px 0 rgba(0,184,107,0.10);
    transition: background 0.2s, box-shadow 0.2s;
}
.navbar-search-btn:hover {
    background: linear-gradient(90deg, #1de9b6 0%, #00b86b 100%);
    box-shadow: 0 4px 16px 0 rgba(0,184,107,0.18);
}
@media (max-width: 992px) {
    .navbar-search-form {
        max-width: 100%;
        min-width: 120px;
    }
    .navbar-search-input {
        width: 100px;
        max-width: 180px;
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    .navbar-search-btn {
        font-size: 1rem;
        padding: 0.5rem 1.2rem;
    }
}
/* Fix for dropdown toggle and positioning */
.navbar .nav-item.dropdown {
    position: static;
}
@media (min-width: 992px) {
    .navbar .nav-item.dropdown {
        position: relative;
    }
}
/* Fix dropdown interaction */
.dropdown:hover .dropdown-menu {
    display: block;
}
</style>

<!-- Replace the dropdown script with this improved version -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables for dropdown timing
    var closeTimeout;
    var dropdownDelay = 300; // ms delay before closing
    
    // Properly handle dropdowns
    var dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    var dropdownMenus = document.querySelectorAll('.dropdown-menu');
    
    dropdownToggles.forEach(function(toggle) {
        var parent = toggle.parentElement;
        var menu = parent.querySelector('.dropdown-menu');
        
        // Open dropdown on click
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Clear any pending close
            clearTimeout(closeTimeout);
            
            // Close all other dropdowns
            document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                if (openMenu !== menu) {
                    openMenu.classList.remove('show');
                }
            });
            
            // Toggle this dropdown
            menu.classList.toggle('show');
        });
        
        // Also handle hover behavior for desktop
        parent.addEventListener('mouseenter', function() {
            clearTimeout(closeTimeout); // Cancel any pending close
            
            // Close others
            document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                if (openMenu !== menu) {
                    openMenu.classList.remove('show');
                }
            });
            
            menu.classList.add('show');
        });
        
        parent.addEventListener('mouseleave', function() {
            // Delay closing to allow moving to the dropdown
            closeTimeout = setTimeout(function() {
                if (!menu.matches(':hover')) {
                    menu.classList.remove('show');
                }
            }, dropdownDelay);
        });
        
        // Keep dropdown open while hovering over it
        if (menu) {
            menu.addEventListener('mouseenter', function() {
                clearTimeout(closeTimeout);
            });
            
            menu.addEventListener('mouseleave', function() {
                closeTimeout = setTimeout(function() {
                    menu.classList.remove('show');
                }, dropdownDelay);
            });
        }
    });
    
    // Handle dropdown item clicks - close after clicking
    document.querySelectorAll('.dropdown-item').forEach(function(item) {
        item.addEventListener('click', function() {
            setTimeout(function() {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }, 100); // Small delay to ensure the click registers
        });
    });
    
    // Close on outside click, but with a delay
    document.addEventListener('click', function(e) {
        if (!e.target.matches('.dropdown-toggle') && !e.target.closest('.dropdown-menu')) {
            // Delayed close
            setTimeout(function() {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }, 100);
        }
    });
});
</script> 