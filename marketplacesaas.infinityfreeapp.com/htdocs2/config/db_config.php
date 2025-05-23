<?php
/**
 * Database Configuration
 * Centralized database connection for the Marketplace
 * All database settings are loaded from environment variables via site_config.php
 */

// Include site configuration
require_once __DIR__ . '/site_config.php';

// Database connection parameters - load from site config
$db_host = $config['database']['host'];
$db_name = $config['database']['name'];
$db_user = $config['database']['user'];
$db_pass = $config['database']['pass'];
$db_port = $config['database']['port'];
$db_charset = 'utf8mb4';

    // Create DSN (Data Source Name)
$dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=$db_charset";
    
    // PDO options
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    
/**
 * Get a database connection
 * 
 * @return PDO The database connection
 * @throws PDOException When connection fails
 */
    function getDBConnection() {
    global $dsn, $db_user, $db_pass, $options, $config;
    
    try {
        return new PDO($dsn, $db_user, $db_pass, $options);
    } catch (PDOException $e) {
        // Handle connection error
        $errorMessage = "Database connection failed: " . $e->getMessage();
        
        // In development mode, show detailed error
        if (isset($config['dev_mode']) && $config['dev_mode']) {
            die($errorMessage);
        } else {
            // In production, log the error and show a generic message
            error_log($errorMessage);
            die("Database connection error. Please try again later or contact support.");
        }
    }
}

/**
 * Get company information
 * 
 * @param int $companyId The company ID
 * @return array|null Company information or null if not found
 */
    function getCompanyInfo($companyId) {
        // Try to get from database first
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM companies WHERE company_id = ?");
        $stmt->execute([$companyId]);
        $company = $stmt->fetch();
        
        // If not found in database, use the config
        if (!$company) {
            $configCompany = getCompanyFromConfig($companyId);
            if ($configCompany) {
                // Create a company record with the same structure as DB
                $company = [
                    'company_id' => $companyId,
                    'company_name' => $configCompany['name'],
                    'company_url' => $configCompany['url'],
                    'description' => $configCompany['description']
                ];
            }
        } else {
            // Override the URL from the config if available
            $configCompany = getCompanyFromConfig($companyId);
            if ($configCompany && isset($configCompany['url'])) {
                $company['company_url'] = $configCompany['url'];
            }
        }
        
        return $company;
    } catch (PDOException $e) {
        error_log("Error getting company info: " . $e->getMessage());
        return null;
    }
}

/**
 * Get all companies
 * 
 * @return array List of companies
 */
    function getAllCompanies() {
    try {
        $conn = getDBConnection();
        $stmt = $conn->query("SELECT * FROM companies WHERE company_name NOT LIKE '%Facebook%' ORDER BY company_id");
        $companies = $stmt->fetchAll();
        
        // Override URLs from config if available
        global $config;
        if (isset($config['companies'])) {
            foreach ($companies as &$company) {
                $companyId = $company['company_id'];
                if (isset($config['companies'][$companyId]) && isset($config['companies'][$companyId]['url'])) {
                    $company['company_url'] = $config['companies'][$companyId]['url'];
                }
            }
        }
        
        return $companies;
    } catch (PDOException $e) {
        error_log("Error getting all companies: " . $e->getMessage());
        return [];
    }
    }
    
/**
 * Get the appropriate product table name for a company
 * 
 * @param int $companyId The company ID
 * @return string The product table name
 * @throws Exception When company ID is invalid
 */
    function getProductTableForCompany($companyId) {
        if ($companyId == 1) {
            return 'company_a_products';
        } elseif ($companyId == 2) {
            return 'company_b_products';
        } elseif ($companyId == 3) {
            return 'company_c_products';
        } else {
            throw new Exception("Invalid company ID: $companyId");
        }
    }
    
/**
 * Get the appropriate sales inquiry table name for a company
 * 
 * @param int $companyId The company ID
 * @return string The sales inquiry table name
 * @throws Exception When company ID is invalid
 */
    function getSalesInquiryTableForCompany($companyId) {
        if ($companyId == 1) {
            return 'company_a_sales_inquiries';
        } elseif ($companyId == 2) {
            return 'company_b_sales_inquiries';
        } elseif ($companyId == 3) {
            return 'company_c_sales_inquiries';
        } else {
            throw new Exception("Invalid company ID: $companyId");
    }
}
?> 