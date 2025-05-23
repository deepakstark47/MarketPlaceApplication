<?php
/**
 * Site Configuration
 * 
 * This file contains centralized configuration settings for TechTrend Innovations (Company A)
 * Settings are loaded from environment variables with fallback to default values
 * For local development, you can set these variables in a .env file
 */

// Load environment variables from .env file if it exists
if (file_exists(__DIR__ . '/../.env')) {
    // Simple .env file loader
    $envFile = file_get_contents(__DIR__ . '/../.env');
    $lines = explode("\n", $envFile);
    foreach ($lines as $line) {
        $line = trim($line);
        // Skip comments and empty lines
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        // Handle variable interpolation like ${BASE_URL}
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            if (preg_match('/^(["\'])(.*)\1$/', $value, $matches)) {
                $value = $matches[2];
            }
            
            // Handle variable interpolation
            if (preg_match('/\${([A-Za-z0-9_]+)}/', $value, $matches)) {
                $varName = $matches[1];
                if (isset($_ENV[$varName])) {
                    $value = str_replace('${' . $varName . '}', $_ENV[$varName], $value);
                }
            }
            
            if (!empty($key)) {
                putenv(trim($key) . '=' . $value);
                $_ENV[trim($key)] = $value;
                $_SERVER[trim($key)] = $value;
            }
        }
    }
}

// Helper function to get environment variable with fallback
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    
    // Convert specific string values
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'null':
        case '(null)':
            return null;
        case 'empty':
        case '(empty)':
            return '';
    }
    
    return $value;
}

// Determine environment
$env = env('APP_ENV', 'development');

// Company information
$config = [
    // Environment (development, staging, production)
    'environment' => $env,
    
    // Basic site information
    'site' => [
        'title' => env('SITE_TITLE', 'TechTrend Innovations'),
        'tagline' => env('SITE_TAGLINE', 'Leading software development company'),
        'description' => env('SITE_DESCRIPTION', 'Innovation and excellence in software development'),
        'company_id' => env('COMPANY_ID', 1), // ID in the marketplace
        'logo' => env('SITE_LOGO', 'images/logo.png'),
        'favicon' => env('SITE_FAVICON', 'images/favicon.ico'),
        'email' => env('SITE_EMAIL', 'info@techtrend.example.com'),
        'phone' => env('SITE_PHONE', '+1 (555) 123-4567'),
        'address' => env('SITE_ADDRESS', '123 Tech Blvd, Silicon Valley, CA 94025')
    ],
    
    // URLs configuration
    'urls' => [
        'base' => env('BASE_URL', 'https://techtrendv2saas.infinityfreeapp.com'), // Base URL for this site (no trailing slash)
        'marketplace' => env('MARKETPLACE_URL', 'https://marketplacesaas.infinityfreeapp.com'), // URL to the central marketplace
        'companyB' => env('COMPANY_B_URL', 'https://dataspherev2.infinityfreeapp.com'), // URL to Company B site
        'companyC' => env('COMPANY_C_URL', 'https://edgeheathsaas.infinityfreeapp.com'), // URL to Company C site
        'api' => env('API_URL', env('BASE_URL', 'https://techtrendv2saas.infinityfreeapp.com') . '/api'), // API base URL
        'auth_service' => env('AUTH_SERVICE_URL', 'https://authservice.infinityfreeapp.com') // Auth service URL for SSO
    ],
    
    // Database configuration
    'database' => [
        'host' => env('DB_HOST', 'sql201.infinityfree.com'),
        'name' => env('DB_NAME', 'if0_39029951_marketplace'),
        'user' => env('DB_USER', 'if0_39029951'),
        'pass' => env('DB_PASS', 'Gamers7079059s'),
        'port' => env('DB_PORT', 3306),
        'products_table' => env('DB_PRODUCTS_TABLE', 'company_a_products'),
        'reviews_table' => env('DB_REVIEWS_TABLE', 'reviews'),
        'visits_table' => env('DB_VISITS_TABLE', 'product_visits'),
        'inquiries_table' => env('DB_INQUIRIES_TABLE', 'company_a_sales_inquiries')
    ],
    
    // Feature toggles
    'features' => [
        'enable_reviews' => env('ENABLE_REVIEWS', true),
        'enable_analytics' => env('ENABLE_ANALYTICS', true),
        'enable_sales_inquiries' => env('ENABLE_SALES_INQUIRIES', true),
        'maintenance_mode' => env('MAINTENANCE_MODE', false),
        'enable_auto_sso' => env('ENABLE_AUTO_SSO', true) // Automatically check for SSO session on page load
    ],
    
    // Page settings
    'pagination' => [
        'products_per_page' => env('PRODUCTS_PER_PAGE', 6),
        'top_products_limit' => env('TOP_PRODUCTS_LIMIT', 3)
    ],
    
    // Social media links
    'social' => [
        'facebook' => env('SOCIAL_FACEBOOK', 'https://facebook.com/techtrend'),
        'twitter' => env('SOCIAL_TWITTER', 'https://twitter.com/techtrend'),
        'linkedin' => env('SOCIAL_LINKEDIN', 'https://linkedin.com/company/techtrend'),
        'instagram' => env('SOCIAL_INSTAGRAM', 'https://instagram.com/techtrend')
    ],
    
    // Development mode - automatically determined by environment
    'dev_mode' => $env === 'development',
    
    // API settings
    'api' => [
        'timeout' => env('API_TIMEOUT', 30),
        'retries' => env('API_RETRIES', 3),
        'endpoints' => [
            'company_b_sample' => env('COMPANY_B_SAMPLE_ENDPOINT', 'sample_api_data.php?company=b'),
            'company_c_sample' => env('COMPANY_C_SAMPLE_ENDPOINT', 'sample_api_data.php?company=c'),
            'company_b_prod' => env('COMPANY_B_PROD_ENDPOINT', '/api/users.php?api=users'),
            'company_c_prod' => env('COMPANY_C_PROD_ENDPOINT', '/api/users.php?api=users')
        ]
    ],
    
    // Path configuration
    'paths' => [
        'sql_dir' => env('SQL_DIRECTORY', '../mastersql/'),
        'uploads' => env('UPLOADS_PATH', 'uploads/'),
        'images' => env('IMAGES_PATH', 'images/')
    ]
];

// Helper functions

/**
 * Get a configuration value
 * 
 * @param string $key Dot notation key (e.g., 'site.title', 'urls.base')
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
 * Get the base URL with optional path
 * 
 * @param string $path Optional path to append to base URL
 * @return string Full URL
 */
function getBaseUrl($path = '') {
    $baseUrl = getConfig('urls.base');
    
    if (!empty($path)) {
        return $baseUrl . '/' . ltrim($path, '/');
    }
    
    return $baseUrl;
}

/**
 * Get the marketplace URL with optional path
 * 
 * @param string $path Optional path to append to marketplace URL
 * @return string Full URL
 */
function getMarketplaceUrl($path = '') {
    $marketplaceUrl = getConfig('urls.marketplace');
    
    if (!empty($path)) {
        return $marketplaceUrl . '/' . ltrim($path, '/');
    }
    
    return $marketplaceUrl;
}

/**
 * Get Company B URL with optional path
 * 
 * @param string $path Optional path to append to Company B URL
 * @return string Full URL
 */
function getCompanyBUrl($path = '') {
    $companyBUrl = getConfig('urls.companyB');
    
    if (!empty($path)) {
        return $companyBUrl . '/' . ltrim($path, '/');
    }
    
    return $companyBUrl;
}

/**
 * Get Company C URL with optional path
 * 
 * @param string $path Optional path to append to Company C URL
 * @return string Full URL
 */
function getCompanyCUrl($path = '') {
    $companyCUrl = getConfig('urls.companyC');
    
    if (!empty($path)) {
        return $companyCUrl . '/' . ltrim($path, '/');
    }
    
    return $companyCUrl;
}

/**
 * Get company ID for this site
 * 
 * @return int Company ID
 */
function getCompanyId() {
    return getConfig('site.company_id');
}

/**
 * Get a file path with optional filename
 * 
 * @param string $key Path key (e.g., 'uploads', 'images')
 * @param string $filename Optional filename to append
 * @return string Full path
 */
function getFilePath($key, $filename = '') {
    $path = getConfig("paths.$key");
    
    if (!empty($filename)) {
        return $path . ltrim($filename, '/');
    }
    
    return $path;
}

/**
 * Get the Auth Service URL with optional path
 * 
 * @param string $path Optional path to append to Auth Service URL
 * @return string Full URL
 */
function getAuthServiceUrl($path = '') {
    $authServiceUrl = getConfig('urls.auth_service');
    
    if (!empty($path)) {
        return $authServiceUrl . '/' . ltrim($path, '/');
    }
    
    return $authServiceUrl;
}
?> 