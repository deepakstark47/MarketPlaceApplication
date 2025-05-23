<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db_config.php';
require_once '../includes/helpers.php';

// If user is already logged in, redirect to home page
if (isset($_SESSION['user_id'])) {
    header("Location: " . getUrl('index.php'));
    exit;
}

// Initialize variables
$username = "";
$email = "";
$firstName = "";
$lastName = "";
$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    
    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if username already exists
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = "Username already exists. Please choose another one.";
            } else {
                // Check if email already exists
                $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = "Email already registered. Please use another email or login.";
                } else {
                    // All checks passed, create new user
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    
                    $stmt = $conn->prepare("
                        INSERT INTO users (username, email, password_hash, first_name, last_name, created_at) 
                        VALUES (?, ?, ?, ?, ?, NOW())
                    ");
                    
                    if ($stmt->execute([$username, $email, $passwordHash, $firstName, $lastName])) {
                        $success = "Registration successful! You can now login.";
                        // Clear form fields after successful registration
                        $username = $email = $firstName = $lastName = "";
                    } else {
                        $error = "Error creating account. Please try again.";
                    }
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Page title
$pageTitle = "Register - " . $config['site_title'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo getUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    
    <style>
        .register-container {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 0;
        }
        
        .register-card {
            border-radius: 15px;
            border: 1.5px solid rgba(0,184,107,0.2);
            box-shadow: 0 4px 24px 0 rgba(0, 184, 107, 0.15);
            overflow: hidden;
            background: linear-gradient(120deg, rgba(0,184,107,0.08) 0%, rgba(16,17,19,0.95) 100%);
            width: 100%;
            max-width: 800px;
        }
        
        .register-header {
            background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%);
            color: #fff;
            padding: 1.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-header h3 {
            position: relative;
            z-index: 1;
            margin: 0;
            font-weight: 700;
        }
        
        .register-header:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 80%);
            z-index: 0;
        }
        
        .register-body {
            padding: 2rem;
        }
        
        .form-control {
            background-color: rgba(35, 39, 43, 0.8);
            border: 2px solid rgba(0,184,107,0.2);
            color: #e6f4ea;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            box-shadow: none;
            border-color: #00b86b;
            background-color: rgba(35, 39, 43, 0.9);
            color: #fff;
        }
        
        .form-label {
            color: #b6e9d8;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-text {
            color: rgba(182, 233, 216, 0.7);
            font-size: 0.8rem;
        }
        
        .register-btn {
            background: linear-gradient(90deg, #00b86b 0%, #1de9b6 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }
        
        .register-btn:hover {
            background: linear-gradient(90deg, #1de9b6 0%, #00b86b 100%);
            box-shadow: 0 4px 15px rgba(0, 184, 107, 0.3);
            transform: translateY(-2px);
        }
        
        .login-link {
            color: #00b86b;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link:hover {
            color: #1de9b6;
            text-decoration: underline;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
        }
        
        .alert-success {
            background-color: rgba(25, 135, 84, 0.1);
            border: 1px solid rgba(25, 135, 84, 0.2);
            color: #00b86b;
        }
        
        .register-icon {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include '../includes/navbar.php'; ?>
    
    <!-- Main Content -->
    <div class="container register-container" data-aos="fade-up">
        <div class="register-card">
            <div class="register-header">
                <h3><i class="fas fa-user-plus register-icon"></i> Create an Account</h3>
            </div>
            <div class="register-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <div class="mt-3">
                            <a href="login.php" class="btn btn-outline-success">
                                <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" placeholder="Choose a unique username" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter your email address" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Create a secure password" required>
                                <div class="form-text">Password must be at least 8 characters long.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($firstName); ?>" placeholder="Enter your first name">
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($lastName); ?>" placeholder="Enter your last name">
                            </div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="" id="terms" required>
                            <label class="form-check-label" for="terms" style="color: #b6e9d8;">
                                I agree to the <a href="#" class="login-link">Terms of Service</a> and <a href="#" class="login-link">Privacy Policy</a>
                            </label>
                        </div>
                        
                        <button type="submit" class="register-btn">
                            <i class="fas fa-user-plus me-2"></i> Create Account
                        </button>
                    </form>
                <?php endif; ?>
                
                <div class="mt-4 text-center">
                    <p style="color: #b6e9d8;">Already have an account? <a href="login.php" class="login-link">Login</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html> 