<?php
require_once 'user_db_config.php';
require_once 'navbar.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getUserDBConnection();
    
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $home_address = $conn->real_escape_string($_POST['home_address']);
    $home_phone = $conn->real_escape_string($_POST['home_phone']);
    $cell_phone = $conn->real_escape_string($_POST['cell_phone']);
    
    $sql = "INSERT INTO users (first_name, last_name, email, home_address, home_phone, cell_phone) 
            VALUES ('$first_name', '$last_name', '$email', '$home_address', '$home_phone', '$cell_phone')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="success">User created successfully!</div>';
    } else {
        $message = '<div class="error">Error: ' . $conn->error . '</div>';
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User - Company A</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <h1>Create New User</h1>
        
        <?php echo $message; ?>
        
        <form method="POST" action="create_user.php" class="user-form">
            <div class="form-group">
                <label for="first_name">First Name:</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            
            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="home_address">Home Address:</label>
                <textarea id="home_address" name="home_address" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="home_phone">Home Phone:</label>
                <input type="tel" id="home_phone" name="home_phone">
            </div>
            
            <div class="form-group">
                <label for="cell_phone">Cell Phone:</label>
                <input type="tel" id="cell_phone" name="cell_phone" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">Create User</button>
                <a href="users.php" class="btn btn-secondary">Back to Users</a>
            </div>
        </form>
    </div>

    <style>
        .user-form {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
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
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
    </style>
</body>
</html> 