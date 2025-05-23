<?php
require_once 'db_config.php';

function setupDatabase() {
    try {
        // Get database connection
        $conn = getDBConnection();
        
        // Read SQL file from mastersql directory using configuration
        $sqlDir = getConfig('paths.sql_dir');
        $sqlFile = $sqlDir . '01_create_schema.sql';
        
        if (!file_exists($sqlFile)) {
            die("Cannot find SQL file: $sqlFile. Make sure the mastersql directory is in the correct location.");
        }
        
        $sql = file_get_contents($sqlFile);
        
        // Split SQL file into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        // Execute each statement
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $conn->exec($statement);
            }
        }
        
        echo "Database schema setup completed successfully!<br>";
        
        // Run additional SQL files from mastersql directory
        $additionalFiles = [
            $sqlDir . '02_create_users.sql',
            $sqlDir . '03_company_a_products.sql',
            $sqlDir . '04_company_b_products.sql',
            $sqlDir . '05_company_c_products.sql',
            $sqlDir . '06_reviews_and_activity.sql',
            $sqlDir . '07_sales_inquiries.sql'
        ];
        
        foreach ($additionalFiles as $file) {
            if (file_exists($file)) {
                $sql = file_get_contents($file);
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        try {
                            $conn->exec($statement);
                        } catch (PDOException $e) {
                            echo "Warning: " . $e->getMessage() . "<br>";
                        }
                    }
                }
                echo "Executed SQL file: " . basename($file) . "<br>";
            } else {
                echo "Warning: Could not find file: $file<br>";
            }
        }
        
        // Verify tables were created
        $tables = ['users', 'companies', 'company_a_products', 'product_visits', 'reviews', 'user_activity'];
        foreach ($tables as $table) {
            $stmt = $conn->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "✓ Table '$table' exists<br>";
            } else {
                echo "✗ Table '$table' does not exist<br>";
            }
        }
        
    } catch (PDOException $e) {
        die("Database setup failed: " . $e->getMessage());
    }
}

// Check if setup has already been run
try {
    $conn = getDBConnection();
    $stmt = $conn->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "Database already set up. Would you like to reset it?<br>";
        echo "<p><strong>Warning:</strong> This will delete all existing data!</p>";
        echo "<form method='post'>";
        echo "<input type='submit' name='reset' value='Reset Database'>";
        echo "</form>";
        
        if (isset($_POST['reset'])) {
            // Drop all tables
            $tables = [
                'user_activity', 
                'reviews', 
                'product_visits', 
                'company_a_sales_inquiries',
                'company_b_sales_inquiries',
                'company_c_sales_inquiries',
                'company_a_products', 
                'company_b_products', 
                'company_c_products', 
                'companies', 
                'users'
            ];
            foreach ($tables as $table) {
                $conn->exec("DROP TABLE IF EXISTS $table");
            }
            echo "Database reset. Setting up again...<br>";
            setupDatabase();
        }
    } else {
        setupDatabase();
    }
} catch (PDOException $e) {
    die("Error checking database status: " . $e->getMessage());
}
?> 