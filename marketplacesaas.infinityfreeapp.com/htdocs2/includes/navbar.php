<?php
// Get the current page name for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Get site title from config
$siteTitle = isset($config['site_title']) ? $config['site_title'] : 'Enterprise Marketplace';

// Get base URL from config
$baseUrl = isset($config['base_url']) ? $config['base_url'] : '/MarketPlace';
?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo getSiteUrl(); ?>">
            <i class="fas fa-store me-2"></i>Enterprise Marketplace
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl(); ?>">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="companiesDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">Companies</a>
                    <ul class="dropdown-menu" aria-labelledby="companiesDropdown">
                        <?php
                        // Get all companies for the dropdown
                        $navCompanies = isset($companies) ? $companies : getAllCompanies();
                        foreach ($navCompanies as $company) {
                            echo '<li><a class="dropdown-item" href="' . getSiteUrl('company_products.php?company_id=' . $company['company_id']) . '">' . 
                                 htmlspecialchars($company['company_name']) . '</a></li>';
                        }
                        ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'marketplace_top_products.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl('marketplace_top_products.php'); ?>">Marketplace</a>
                </li>
                
                <!-- Additional nav items for mobile - same links but reorganized for mobile viewing -->
                <li class="nav-item d-lg-none">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'top_products.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl('top_products.php'); ?>">Top Products</a>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'search.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl('search.php'); ?>">Search</a>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact_support.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl('contact_support.php'); ?>">Support</a>
                </li>
                
                <!-- Desktop navigation menu items -->
                <li class="nav-item dropdown d-none d-lg-block">
                    <a class="nav-link dropdown-toggle" href="#" id="marketplaceDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">Marketplace</a>
                    <ul class="dropdown-menu" aria-labelledby="marketplaceDropdown">
                        <li><a class="dropdown-item" href="<?php echo getSiteUrl('top_products.php'); ?>">Top Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo getSiteUrl('search.php'); ?>">Search Products</a></li>
                        <li><a class="dropdown-item" href="<?php echo getSiteUrl('all_products.php'); ?>">All Products</a></li>
                    </ul>
                </li>
                
                <!-- User account items -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                           <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/profile.php'); ?>">My Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/orders.php'); ?>">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo getSiteUrl('auth/logout.php'); ?>">Log Out</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" 
                           href="<?php echo getSiteUrl('auth/login.php'); ?>">
                           <i class="fas fa-sign-in-alt me-1"></i> Log In
                        </a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item d-none d-lg-block">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact_support.php' ? 'active' : ''; ?>" 
                       href="<?php echo getSiteUrl('contact_support.php'); ?>">Contact Support</a>
                </li>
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