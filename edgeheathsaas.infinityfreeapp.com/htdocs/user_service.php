<?php
require_once 'db_config.php';
require_once 'api_config.php';

// Function to get local Company A users
function getCompanyAUsers() {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM users ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return ["error" => "Error retrieving Company A users: " . $e->getMessage()];
    }
}

// Function to get remote users via CURL
function getRemoteUsers($api_url) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For development only
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    curl_close($ch);
    
    if ($error) {
        return ["error" => "CURL Error: " . $error];
    }
    
    if ($httpcode != 200) {
        return ["error" => "HTTP Error: " . $httpcode];
    }
    
    return json_decode($response, true);
}

// Function to get Company B users
function getCompanyBUsers() {
    return getRemoteUsers(COMPANY_B_API_ENDPOINT);
}

// Function to get Company C users
function getCompanyCUsers() {
    return getRemoteUsers(COMPANY_C_API_ENDPOINT);
}

// Function to get all users from all companies
function getAllUsers() {
    $result = [
        "company_a" => getCompanyAUsers(),
        "company_b" => getCompanyBUsers(),
        "company_c" => getCompanyCUsers()
    ];
    
    return $result;
}

// API endpoint to serve Company A users to other companies
if (isset($_GET['api']) && $_GET['api'] == 'users') {
    header('Content-Type: application/json');
    echo json_encode(getCompanyAUsers());
    exit;
}

class UserService {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function registerUser($username, $email, $password, $firstName = null, $lastName = null) {
        try {
            // Check if username or email already exists
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetchColumn() > 0) {
                return ['success' => false, 'message' => 'Username or email already exists'];
            }
            
            // Hash password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $this->conn->prepare("
                INSERT INTO users (username, email, password_hash, first_name, last_name) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$username, $email, $passwordHash, $firstName, $lastName]);
            
            return ['success' => true, 'message' => 'User registered successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function loginUser($username, $password) {
        try {
            // Get user by username
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }
            
            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }
            
            // Update last login
            $stmt = $this->conn->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE user_id = ?");
            $stmt->execute([$user['user_id']]);
            
            // Start session
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            
            return ['success' => true, 'message' => 'Login successful'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    public function logoutUser() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Unset all session variables
        $_SESSION = array();
        
        // If it's desired to kill the session, also delete the session cookie.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Finally, destroy the session
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        // Start session if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        $user = $this->getCurrentUser();
        return isset($user['is_admin']) && $user['is_admin'] === 1;
    }
    
    public function requireAdmin() {
        if (!$this->isAdmin()) {
            // Determine whether we're in a product subdirectory
            $isInSubdir = strpos($_SERVER['PHP_SELF'], '/products/') !== false;
            $loginPath = $isInSubdir ? '../login.php' : 'login.php';
            
            header('Location: ' . $loginPath . '?error=admin_required');
            exit;
        }
    }
    
    public function getCurrentUser() {
        // Start session if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!$this->isLoggedIn()) {
            return null;
        }
        
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function trackUserActivity($companyId, $pageUrl) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO user_activity (user_id, company_id, page_url) 
                VALUES (?, ?, ?)
            ");
            return $stmt->execute([$_SESSION['user_id'], $companyId, $pageUrl]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?> 