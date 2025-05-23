<?php
session_start();

// Include the site configuration
require_once '../config/site_config.php';

// Check if user is logged in
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

// Get site title from configuration
$site_title = getConfig('site_title', 'DataSphere Solutions');

// Read user data from text file - path from config or default
$users_file_path = getConfig('admin.users_file_path', __DIR__ . '/users.txt');
$users = [];
$file = fopen($users_file_path, 'r');
if ($file) {
    while (($line = fgets($file)) !== false) {
        $data = explode(',', trim($line));
        if (count($data) === 3) {
            $users[] = [
                'name' => $data[0],
                'email' => $data[1],
                'joined' => $data[2]
            ];
        }
    }
    fclose($file);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Users - <?php echo htmlspecialchars($site_title); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .logout-btn {
            float: right;
            margin: 10px;
        }
    </style>
</head>
<body>
    <?php include('../navbar.php'); ?>
    
    <div class="admin-container">
        <div class="page-header">
            <h2>Website Users</h2>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
        
        <table class="users-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Join Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['joined']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>