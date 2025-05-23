<?php
/**
 * Site Configuration
 * 
 * This file contains centralized configuration settings for FutureEdge Health (CompanyC)
 * Settings are loaded from environment variables with fallback to default values
 * For local development, you can set these variables in a .env file
 */

// Load environment variables from .env file if it exists and the function exists
if (function_exists('getenv') && file_exists(__DIR__ . '/../.env')) {
    // If you're using a .env file parser like phpdotenv, you would load it here
    // For example: $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    // $dotenv->load();
}

// Determine environment
$env = getenv('APP_ENV') ?: 'development';

// Company configuration
$config = [
    // Environment (development, staging, production)
    'environment' => $env,
    
    // Base URL for the site (no trailing slash)
    'base_url' => getenv('BASE_URL') ?: 'https://edgeheathsaas.infinityfreeapp.com',
    
    // Auth Service URL for SSO
    'auth_service_url' => getenv('AUTH_SERVICE_URL') ?: 'https://authservice.infinityfreeapp.com',
    
    // Website folder path (used for file includes, empty if site is in root)
    'site_path' => getenv('SITE_PATH') ?: '/CompanyC-Site-Code',
    
    // Website title and company info
    'site_title' => getenv('SITE_TITLE') ?: 'FutureEdge Health',
    'company_name' => getenv('COMPANY_NAME') ?: 'FutureEdge Health',
    'company_description' => getenv('COMPANY_DESCRIPTION') ?: 'Transforming healthcare through innovative technology and AI-powered solutions',
    'company_logo' => getenv('COMPANY_LOGO') ?: 'images/company_logo.png',
    'company_id' => getenv('COMPANY_ID') ?: 3,
    'company_slogan' => getenv('COMPANY_SLOGAN') ?: 'Advanced Healthcare Technology Solutions',
    'company_founding_year' => getenv('COMPANY_FOUNDING_YEAR') ?: '2020',
    
    // Contact information
    'contact' => [
        'address' => getenv('CONTACT_ADDRESS') ?: '789 Health Tech Blvd, San Francisco, CA',
        'phone' => getenv('CONTACT_PHONE') ?: '+1 (800) 555-HEAL',
        'email' => getenv('CONTACT_EMAIL') ?: 'inquiries@futureedgehealth.com'
    ],
    
    // Site-wide settings
    'settings' => [
        'products_per_page' => getenv('PRODUCTS_PER_PAGE') ?: 9,
        'top_products_limit' => getenv('TOP_PRODUCTS_LIMIT') ?: 5,
        'enable_reviews' => getenv('ENABLE_REVIEWS') !== false ? true : (bool)getenv('ENABLE_REVIEWS'),
        'enable_tracking' => getenv('ENABLE_TRACKING') !== false ? true : (bool)getenv('ENABLE_TRACKING'),
        'tracking_skip_pages' => getenv('TRACKING_SKIP_PAGES') ? explode(',', getenv('TRACKING_SKIP_PAGES')) : ['login.php', 'logout.php', 'register.php', 'user_test.php'],
        'admin_email' => getenv('ADMIN_EMAIL') ?: 'admin@futureedgehealth.com',
        'enable_auto_sso' => getenv('ENABLE_AUTO_SSO') !== false ? true : (bool)getenv('ENABLE_AUTO_SSO')
    ],
    
    // Parent marketplace info (when integrated)
    'marketplace' => [
        'name' => getenv('MARKETPLACE_NAME') ?: 'Enterprise Marketplace',
        'url' => getenv('MARKETPLACE_URL') ?: 'https://marketplacesaas.infinityfreeapp.com',
        'logo' => getenv('MARKETPLACE_LOGO') ?: 'images/marketplace_logo.png'
    ],
    
    // Database configuration
    'database' => [
        'host' => getenv('DB_HOST') ?: 'sql201.infinityfree.com',
        'name' => getenv('DB_NAME') ?: 'if0_39029951_marketplace',
        'user' => getenv('DB_USER') ?: 'if0_39029951',
        'pass' => getenv('DB_PASS') ?: 'Gamers7079059s',
        'port' => getenv('DB_PORT') ?: 3306
    ],
    
    // Company URLs for API communication
    'company_urls' => [
        'companyA' => getenv('COMPANY_A_URL') ?: 'https://techtrendv2saas.infinityfreeapp.com',
        'companyB' => getenv('COMPANY_B_URL') ?: 'https://dataspherev2.infinityfreeapp.com'
    ],
    
    // Development mode - automatically determined by environment
    'dev_mode' => $env === 'development',
    
    // API settings
    'api' => [
        'timeout' => getenv('API_TIMEOUT') ?: 30,
        'retries' => getenv('API_RETRIES') ?: 3
    ],
    
    // Admin settings
    'admin' => [
        'username' => getenv('ADMIN_USERNAME') ?: 'admin',
        'password' => getenv('ADMIN_PASSWORD') ?: 'admin123',
        'dashboard_items_per_page' => getenv('ADMIN_ITEMS_PER_PAGE') ?: 10,
        'users_file_path' => getenv('ADMIN_USERS_FILE_PATH') ?: __DIR__ . '/../admin/users.txt'
    ],
    
    // Social media links
    'social' => [
        'linkedin' => getenv('SOCIAL_LINKEDIN') ?: 'https://linkedin.com/company/futureedge-health',
        'twitter' => getenv('SOCIAL_TWITTER') ?: 'https://twitter.com/futureedgehealth',
        'facebook' => getenv('SOCIAL_FACEBOOK') ?: 'https://facebook.com/futureedgehealth',
        'instagram' => getenv('SOCIAL_INSTAGRAM') ?: 'https://instagram.com/futureedgehealth'
    ]
];

/**
 * Get a configuration value
 * 
 * @param string $key Dot notation key (e.g., 'site_title', 'database.host')
 * @param mixed $default Default value if key doesn't exist
 * @return mixed Configuration value or default
 */
function getConfig($key, $default = null) {
    global $config;
    
    $parts = explode('.', $key);
    $value = $config;
    
    foreach ($parts as $part) {
        if (!isset($value[$part])) {
            return $default;
        }
        $value = $value[$part];
    }
    
    return $value;
}

/**
 * Get base URL with optional path
 * 
 * @param string $path Optional path to append to base URL
 * @return string Full URL
 */
function getBaseUrl($path = '') {
    global $config;
    
    $url = $config['base_url'];
    if (!empty($path)) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}

/**
 * Get auth service URL with optional path
 * 
 * @param string $path Optional path to append to auth service URL
 * @return string Full URL
 */
function getAuthServiceUrl($path = '') {
    global $config;
    
    $url = $config['auth_service_url'];
    if (!empty($path)) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}

/**
 * Get a setting
 * 
 * @param string $key Setting key
 * @param mixed $default Default value if key doesn't exist
 * @return mixed Setting value or default
 */
function getSetting($key, $default = null) {
    global $config;
    
    if (isset($config['settings'][$key])) {
        return $config['settings'][$key];
    }
    
    return $default;
}

/**
 * Get company info
 * 
 * @return array Company information
 */
function getCompanyInfo() {
    global $config;
    
    return [
        'name' => $config['company_name'],
        'description' => $config['company_description'],
        'logo' => $config['company_logo'],
        'id' => $config['company_id'],
        'slogan' => $config['company_slogan']
    ];
}

/**
 * Get company ID for this site
 * 
 * @return int Company ID
 */
function getCompanyId() {
    global $config;
    return $config['company_id'];
}

/**
 * Get contact info
 * 
 * @param string $key Optional specific contact info field
 * @return mixed Contact information array or specific field value
 */
function getContactInfo($key = null) {
    global $config;
    
    if ($key !== null && isset($config['contact'][$key])) {
        return $config['contact'][$key];
    }
    
    return $config['contact'];
}

/**
 * Get social media link
 * 
 * @param string $platform Platform name (facebook, twitter, linkedin, instagram)
 * @return string Social media link or empty string if not found
 */
function getSocialLink($platform) {
    global $config;
    
    if (isset($config['social'][$platform])) {
        return $config['social'][$platform];
    }
    
    return '';
}
?> 