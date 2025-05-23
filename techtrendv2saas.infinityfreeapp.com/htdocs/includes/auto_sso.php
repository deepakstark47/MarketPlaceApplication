<?php
/**
 * Auto SSO Check
 * 
 * This script automatically checks if the user has an active SSO session with the AuthService
 * If a valid session exists but the user is not logged in locally, it initiates the login process
 * Include this file at the top of each page to enable automatic login across sites
 */

// Only run if auto SSO is enabled, user is not already logged in, and we have a specific trigger
// We'll use a session flag to indicate when we should check for SSO
$shouldCheckSSO = false;

// Check if this is a return from the auth service (indicated by a special parameter)
if (isset($_GET['sso_check']) && $_GET['sso_check'] == '1') {
    $shouldCheckSSO = true;
}

// If the user explicitly tried to log in recently
if (isset($_SESSION['attempted_login']) && $_SESSION['attempted_login'] === true) {
    $shouldCheckSSO = true;
    // Clear the flag so we don't keep checking
    unset($_SESSION['attempted_login']);
}

// Run the SSO check only when conditions are met
if (getConfig('features.enable_auto_sso', true) && !isset($_SESSION['user_id']) && $shouldCheckSSO) {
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
        $authService = getAuthServiceUrl();
        $appId = 'company_a';
        header("Location: " . $authService . "/check_session.php?app=" . urlencode($appId));
        exit;
    }
}
?> 