<?php
/**
 * Environment Setup Validation
 * 
 * This script checks if all required environment variables are properly set
 * and validates database connectivity using the current configuration.
 * 
 * Run this script after setting up your environment to verify everything is working.
 */

// Force showing all errors during validation
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "====================================================\n";
echo "Enterprise Marketplace - Environment Validation Tool\n";
echo "====================================================\n\n";

// Required environment variables to check
$requiredVars = [
    'APP_ENV' => 'Application environment (development, staging, production)',
    'APP_URL' => 'Base URL for the marketplace',
    'DB_HOST' => 'Database host',
    'DB_NAME' => 'Database name',
    'DB_USER' => 'Database username',
    'DB_PASS' => 'Database password',
    'COMPANY_1_URL' => 'URL for TechTrend Innovations site',
    'COMPANY_2_URL' => 'URL for DataSphere Solutions site',
    'COMPANY_3_URL' => 'URL for CloudPeak Systems site'
];

// Include site configuration to load environment variables
require_once __DIR__ . '/config/site_config.php';

echo "Environment: " . ($config['environment'] ?? 'Not set') . "\n\n";

// Check all required environment variables
echo "Checking required environment variables...\n";
$missingVars = [];

foreach ($requiredVars as $var => $description) {
    $value = getenv($var);
    if (empty($value)) {
        // Check if there's a fallback value in config
        $configValue = null;
        
        switch ($var) {
            case 'APP_ENV':
                $configValue = $config['environment'] ?? null;
                break;
            case 'APP_URL':
                $configValue = $config['base_url'] ?? null;
                break;
            case 'DB_HOST':
                $configValue = $config['database']['host'] ?? null;
                break;
            case 'DB_NAME':
                $configValue = $config['database']['name'] ?? null;
                break;
            case 'DB_USER':
                $configValue = $config['database']['user'] ?? null;
                break;
            case 'DB_PASS':
                $configValue = $config['database']['pass'] ?? null;
                $configValue = $configValue ? '[SET]' : null;
                break;
            case 'COMPANY_1_URL':
                $configValue = $config['companies'][1]['url'] ?? null;
                break;
            case 'COMPANY_2_URL':
                $configValue = $config['companies'][2]['url'] ?? null;
                break;
            case 'COMPANY_3_URL':
                $configValue = $config['companies'][3]['url'] ?? null;
                break;
        }
        
        if ($configValue) {
            echo "✓ $var: [FALLBACK VALUE: $configValue]\n";
        } else {
            echo "✗ $var: NOT SET ($description)\n";
            $missingVars[] = $var;
        }
    } else {
        // Mask password when displaying
        if ($var === 'DB_PASS') {
            echo "✓ $var: [SET]\n";
        } else {
            echo "✓ $var: $value\n";
        }
    }
}

// Report on missing variables
if (count($missingVars) > 0) {
    echo "\nWARNING: " . count($missingVars) . " required variables are not set in the environment.\n";
    echo "Consider creating a .env file or setting them in your web server configuration.\n";
} else {
    echo "\nAll required environment variables are set or have fallback values.\n";
}

// Test database connection
echo "\nTesting database connection...\n";
try {
    require_once __DIR__ . '/config/db_config.php';
    $conn = getDBConnection();
    echo "✓ Database connection successful!\n";
    
    // Test if required tables exist
    $tables = [
        'users', 'companies', 'company_a_products', 
        'company_b_products', 'company_c_products'
    ];
    
    echo "\nChecking required database tables...\n";
    $missingTables = [];
    
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Table $table exists\n";
        } else {
            echo "✗ Table $table does not exist\n";
            $missingTables[] = $table;
        }
    }
    
    if (count($missingTables) > 0) {
        echo "\nWARNING: " . count($missingTables) . " required tables are missing from the database.\n";
        echo "You might need to run the database setup scripts.\n";
    } else {
        echo "\nAll required database tables exist.\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    echo "Please check your database configuration.\n";
}

// Check if company URLs are accessible
echo "\nTesting company URLs...\n";

$companyUrls = [
    'COMPANY_1_URL' => $config['companies'][1]['url'],
    'COMPANY_2_URL' => $config['companies'][2]['url'],
    'COMPANY_3_URL' => $config['companies'][3]['url']
];

foreach ($companyUrls as $name => $url) {
    echo "Testing $name: $url\n";
    
    if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
        echo "✗ Invalid URL format\n";
        continue;
    }
    
    // Using get_headers with a timeout to avoid hanging
    $contextOptions = [
        'http' => [
            'method' => 'HEAD',
            'timeout' => 5,
            'ignore_errors' => true
        ]
    ];
    
    $context = stream_context_create($contextOptions);
    
    // Suppress warnings when URL is not accessible
    $headers = @get_headers($url, 1, $context);
    
    if ($headers !== false && strpos($headers[0], '200') !== false) {
        echo "✓ URL is accessible\n";
    } else {
        echo "✗ URL is not accessible (this might be normal in local development)\n";
    }
}

echo "\nEnvironment validation complete.\n";

// If we're in CLI, provide some additional guidance
if (php_sapi_name() === 'cli') {
    echo "\nRecommendations:\n";
    
    if (count($missingVars) > 0) {
        echo "- Create a .env file with the missing variables\n";
    }
    
    if (isset($missingTables) && count($missingTables) > 0) {
        echo "- Run the database setup scripts to create missing tables\n";
    }
    
    echo "- Set APP_ENV to 'production' for a live deployment\n";
    echo "- Ensure all URLs use HTTPS in production\n";
    echo "- Consider using more secure database credentials\n";
}
?> 