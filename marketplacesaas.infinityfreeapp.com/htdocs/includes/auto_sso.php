<?php
/**
 * Auto SSO Check
 * 
 * This script automatically checks if the user has an active SSO session with the AuthService
 * If a valid session exists but the user is not logged in locally, it initiates the login process
 * Include this file at the top of each page to enable automatic login across sites
 */

// Only run if auto SSO is enabled and user is not already logged in
if (getConfig('settings.enable_auto_sso', true) && !isset($_SESSION['user_id'])) {
    // Only check on regular page loads (not AJAX, API calls, etc.)
    $isRegularPageLoad = true;
    
    // Skip auto check on login and callback pages to avoid redirect loops
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    if ($currentScript == 'login.php' || $currentScript == 'callback.php' || 
        strpos($_SERVER['REQUEST_URI'], '/auth/') !== false ||
        strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
        $isRegularPageLoad = false;
    }
    
    // Check for auto login parameter
    if (isset($_GET['check_sso']) && $_GET['check_sso'] == '0') {
        $isRegularPageLoad = false;
    }
    
    if ($isRegularPageLoad) {
        // Get current page URL to return after auth
        $currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . 
            "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        
        // Add the current URL to session so we can return here after auth
        $_SESSION['redirect_after_login'] = $currentUrl;
        
        // Set flag to avoid infinite redirects
        $_SESSION['auto_sso_check'] = true;
        
        // Redirect to auth check
        $authService = getConfig('auth_service_url');
        $appId = 'marketplace';
        header("Location: " . $authService . "/check_session.php?app=" . urlencode($appId));
        exit;
    }
}
?> 