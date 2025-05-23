<?php
// Start session
session_start();

// Debug information
error_log("Dashboard.php accessed. SESSION: " . json_encode($_SESSION));

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    error_log("Admin not logged in, redirecting to index.php");
    header('Location: index.php');
    exit;
}

// Include database connection
require_once '../config/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace Admin Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Marketplace Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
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
                        <a class="nav-link" href="users.php">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sales_inquiries.php">Sales Inquiries</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tracking_stats.php">User Tracking</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="company_products.php?company_id=1">
                                <i class="bi bi-shop me-2"></i>TechTrend Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="company_products.php?company_id=2">
                                <i class="bi bi-shop me-2"></i>DataSphere Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="company_products.php?company_id=3">
                                <i class="bi bi-shop me-2"></i>CloudPeak Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="bi bi-people me-2"></i>Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="sales_inquiries.php">
                                <i class="bi bi-envelope me-2"></i>Sales Inquiries
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="bi bi-graph-up me-2"></i>Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="tracking_stats.php">
                                <i class="bi bi-activity me-2"></i>User Tracking
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <?php
                    try {
                        $conn = getDBConnection();
                        
                        // Get product counts
                        $companyProducts = [];
                        $totalProducts = 0;
                        
                        for ($i = 1; $i <= 3; $i++) {
                            $tableName = "company_" . ($i == 1 ? "a" : ($i == 2 ? "b" : "c")) . "_products";
                            $stmt = $conn->query("SELECT COUNT(*) FROM $tableName");
                            $companyProducts[$i] = $stmt->fetchColumn();
                            $totalProducts += $companyProducts[$i];
                        }
                        
                        // Get user count
                        $stmt = $conn->query("SELECT COUNT(*) FROM users");
                        $userCount = $stmt->fetchColumn();
                        
                        // Get review count
                        $stmt = $conn->query("SELECT COUNT(*) FROM reviews");
                        $reviewCount = $stmt->fetchColumn();
                        
                        // Get sales inquiry count
                        $salesInquiryCount = 0;
                        for ($i = 1; $i <= 3; $i++) {
                            $tableName = "company_" . ($i == 1 ? "a" : ($i == 2 ? "b" : "c")) . "_sales_inquiries";
                            $stmt = $conn->query("SELECT COUNT(*) FROM $tableName");
                            $salesInquiryCount += $stmt->fetchColumn();
                        }
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Database error: ' . $e->getMessage() . '</div>';
                    }
                    ?>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Products</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalProducts; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-box fs-2 text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Registered Users</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $userCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-people fs-2 text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Reviews
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $reviewCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-star fs-2 text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Sales Inquiries</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $salesInquiryCount; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-envelope fs-2 text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Company Product Distribution -->
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">Products by Company</h6>
                            </div>
                            <div class="card-body">
                                <div class="chart-pie pt-4 pb-2">
                                    <canvas id="productDistributionChart"></canvas>
                                </div>
                                <div class="mt-4 text-center small">
                                    <span class="mr-2">
                                        <i class="bi bi-circle-fill text-primary"></i> TechTrend
                                    </span>
                                    <span class="mr-2">
                                        <i class="bi bi-circle-fill text-success"></i> DataSphere
                                    </span>
                                    <span class="mr-2">
                                        <i class="bi bi-circle-fill text-info"></i> CloudPeak
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <?php
                                    try {
                                        // Get recent activity (visits, reviews, etc.)
                                        $stmt = $conn->query("SELECT u.username, c.company_name, ua.page_url, ua.visit_time 
                                                             FROM user_activity ua 
                                                             JOIN users u ON ua.user_id = u.user_id
                                                             JOIN companies c ON ua.company_id = c.company_id
                                                             ORDER BY ua.visit_time DESC LIMIT 5");
                                        $activities = $stmt->fetchAll();
                                        
                                        if (count($activities) > 0) {
                                            foreach ($activities as $activity) {
                                                echo '<div class="list-group-item">';
                                                echo '<div class="d-flex w-100 justify-content-between">';
                                                echo '<h6 class="mb-1">' . htmlspecialchars($activity['username']) . ' visited ' . htmlspecialchars($activity['company_name']) . '</h6>';
                                                echo '<small>' . htmlspecialchars(date('M d, H:i', strtotime($activity['visit_time']))) . '</small>';
                                                echo '</div>';
                                                echo '<p class="mb-1">Page: ' . htmlspecialchars($activity['page_url']) . '</p>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<p class="text-center">No recent activity</p>';
                                        }
                                    } catch (PDOException $e) {
                                        echo '<p class="text-danger">Error loading activity: ' . $e->getMessage() . '</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart data for product distribution
        const ctx = document.getElementById('productDistributionChart').getContext('2d');
        const productDistributionChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['TechTrend Innovations', 'DataSphere Solutions', 'CloudPeak Systems'],
                datasets: [{
                    data: [
                        <?php echo $companyProducts[1] ?? 0; ?>, 
                        <?php echo $companyProducts[2] ?? 0; ?>, 
                        <?php echo $companyProducts[3] ?? 0; ?>
                    ],
                    backgroundColor: [
                        'rgba(78, 115, 223, 0.8)',
                        'rgba(28, 200, 138, 0.8)',
                        'rgba(54, 185, 204, 0.8)'
                    ],
                    borderColor: [
                        'rgba(78, 115, 223, 1)',
                        'rgba(28, 200, 138, 1)',
                        'rgba(54, 185, 204, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html> 