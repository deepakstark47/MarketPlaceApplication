<?php
require_once 'user_db_config.php';
require_once 'navbar.php';

$search_results = [];
$search_term = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $conn = getUserDBConnection();
    $search_term = $conn->real_escape_string($_GET['search']);
    
    $sql = "SELECT * FROM users WHERE 
            first_name LIKE '%$search_term%' OR 
            last_name LIKE '%$search_term%' OR 
            email LIKE '%$search_term%' OR 
            home_phone LIKE '%$search_term%' OR 
            cell_phone LIKE '%$search_term%'
            ORDER BY last_name, first_name";
    
    $result = $conn->query($sql);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Users - Company A</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <h1>Search Users</h1>
        
        <form method="GET" action="search_users.php" class="search-form">
            <div class="search-group">
                <input type="text" name="search" placeholder="Search by name, email, or phone..." 
                       value="<?php echo htmlspecialchars($search_term); ?>" required>
                <button type="submit" class="btn">Search</button>
            </div>
        </form>
        
        <?php if (!empty($search_results)): ?>
            <div class="search-results">
                <h2>Search Results</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Home Phone</th>
                            <th>Cell Phone</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($search_results as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['home_phone']); ?></td>
                                <td><?php echo htmlspecialchars($user['cell_phone']); ?></td>
                                <td><?php echo htmlspecialchars($user['home_address']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])): ?>
            <div class="no-results">
                <p>No users found matching your search criteria.</p>
            </div>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="users.php" class="btn btn-secondary">Back to Users</a>
        </div>
    </div>

    <style>
        .search-form {
            margin-bottom: 2rem;
        }
        
        .search-group {
            display: flex;
            gap: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-group input {
            flex: 1;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .btn {
            padding: 0.8rem 1.5rem;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
        
        .search-results {
            margin-top: 2rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .no-results {
            text-align: center;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .back-link {
            margin-top: 2rem;
            text-align: center;
        }
    </style>
</body>
</html> 