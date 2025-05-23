<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Marketplace Admin</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="sb-nav-fixed">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sb-topnav">
        <div class="container-fluid">
            <!-- Sidebar Toggle Button -->
            <button class="menu-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <a class="navbar-brand" href="dashboard.php">Marketplace Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="company_products.php?company_id=1">TechTrend Innovations</a></li>
                            <li><a class="dropdown-item" href="company_products.php?company_id=2">DataSphere Solutions</a></li>
                            <li><a class="dropdown-item" href="company_products.php?company_id=3">CloudPeak Systems</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sales_inquiries.php' ? 'active' : ''; ?>" href="sales_inquiries.php">Sales Inquiries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tracking_stats.php' ? 'active' : ''; ?>" href="tracking_stats.php">User Tracking</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Content Wrapper -->
    <div id="layoutSidenav">
        <!-- Sidebar Navigation -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">Products</div>
                        <a class="nav-link" href="company_products.php?company_id=1">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            TechTrend Products
                        </a>
                        <a class="nav-link" href="company_products.php?company_id=2">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            DataSphere Products
                        </a>
                        <a class="nav-link" href="company_products.php?company_id=3">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            CloudPeak Products
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">Users & Sales</div>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            Users
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sales_inquiries.php' ? 'active' : ''; ?>" href="sales_inquiries.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Sales Inquiries
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">Analytics</div>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Reports
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tracking_stats.php' ? 'active' : ''; ?>" href="tracking_stats.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                            User Tracking
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>
                </div>
            </nav>
        </div>
        
        <!-- Content -->
        <div id="layoutSidenav_content">
            <main>
                <!-- The actual content will be inserted here -->
            </main>
        </div>
    </div>
</body>
</html> 