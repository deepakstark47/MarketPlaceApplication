<?php
/**
 * SSO Client Library
 * This file can be included in all applications to handle SSO functionality
 * 
 * Usage instructions:
 * 1. Include this file in your application
 * 2. Configure the SSO_AUTH_URL constant to point to your auth service
 * 3. Use the SSOClient class to handle authentication
 */

// If site_config.php exists, include it
if (file_exists(__DIR__ . '/../config/site_config.php')) {
    require_once __DIR__ . '/../config/site_config.php';
}

// Default Auth Service URL - override this in your application
if (!defined('SSO_AUTH_URL')) {
    define('SSO_AUTH_URL', getConfig('base_url', 'http://localhost:8010/AuthService'));
}

class SSOClient {
    private $authUrl;
    private $redirectUrl;
    private $token;
    
    /**
     * Constructor
     * 
     * @param string $authUrl The Auth Service URL (optional)
     */
    public function __construct($authUrl = null) {
        $this->authUrl = $authUrl ?: SSO_AUTH_URL;
        $this->redirectUrl = $this->getCurrentUrl();
        
        // Check if auth_token is in the URL
        if (isset($_GET['auth_token'])) {
            $this->token = $_GET['auth_token'];
            $this->handleToken();
        }
    }
    
    /**
     * Gets the current page URL
     * 
     * @return string The current URL
     */
    private function getCurrentUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        
        // Remove auth_token parameter if it exists
        $uri = preg_replace('/(\?|&)auth_token=[^&]*(&|$)/', '$1', $uri);
        $uri = rtrim($uri, '?&');
        
        return $protocol . '://' . $host . $uri;
    }
    
    /**
     * Handles the token from the URL
     */
    private function handleToken() {
        // Start session if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Validate the token with the auth service
        $result = $this->validateToken($this->token);
        
        if ($result['success']) {
            // Store user data in session
            $_SESSION['user_id'] = $result['user_id'];
            $_SESSION['username'] = $result['username'];
            $_SESSION['email'] = $result['email'];
            $_SESSION['is_admin'] = $result['is_admin'];
            $_SESSION['sso_token'] = $result['new_token'];
            
            // Redirect to the same page without the token in URL
            header('Location: ' . $this->redirectUrl);
            exit;
        }
    }
    
    /**
     * Validates a token with the auth service
     * 
     * @param string $token The token to validate
     * @return array The validation result
     */
    private function validateToken($token) {
        $url = $this->authUrl . '/validate.php?token=' . urlencode($token);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response === false) {
            return ['success' => false, 'message' => 'Error connecting to auth service'];
        }
        
        return json_decode($response, true);
    }
    
    /**
     * Checks if the user is authenticated
     * 
     * @return bool True if authenticated, false otherwise
     */
    public function isAuthenticated() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Redirects to the auth service login page
     * 
     * @param string $clientId The client ID for the application
     */
    public function login($clientId = '') {
        $params = ['redirect' => urlencode($this->redirectUrl)];
        
        if (!empty($clientId)) {
            $params['client_id'] = $clientId;
        }
        
        $queryString = http_build_query($params);
        $loginUrl = $this->authUrl . '/login.php?' . $queryString;
        
        header('Location: ' . $loginUrl);
        exit;
    }
    
    /**
     * Logs the user out from the current application and the auth service
     * 
     * @param bool $redirectToAuthLogout Whether to redirect to the auth service logout page
     * @param string $clientId The client ID for the application
     */
    public function logout($redirectToAuthLogout = true, $clientId = '') {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = isset($_SESSION['sso_token']) ? $_SESSION['sso_token'] : '';
        
        // Clear session
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        if ($redirectToAuthLogout && !empty($token)) {
            $params = [
                'token' => urlencode($token),
                'redirect' => urlencode($this->redirectUrl)
            ];
            
            if (!empty($clientId)) {
                $params['client_id'] = $clientId;
            }
            
            $queryString = http_build_query($params);
            $logoutUrl = $this->authUrl . '/logout.php?' . $queryString;
            
            header('Location: ' . $logoutUrl);
            exit;
        }
    }
    
    /**
     * Gets the current user's information
     * 
     * @return array|null User information or null if not authenticated
     */
    public function getCurrentUser() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return [
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'] ?? '',
            'is_admin' => $_SESSION['is_admin'] ?? false
        ];
    }
}
?> 