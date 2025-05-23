<?php
require_once 'db_config.php';

function setupDatabase() {
    try {
        // Get database connection
        $conn = getDBConnection();
        
        // Read SQL file
        $sql = file_get_contents('setup_sql.sql');
        
        // Split SQL file into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        // Execute each statement
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $conn->exec($statement);
            }
        }
        
        echo "Database setup completed successfully!<br>";
        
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
        echo "<form method='post'>";
        echo "<input type='submit' name='reset' value='Reset Database'>";
        echo "</form>";
        
        if (isset($_POST['reset'])) {
            // Drop all tables
            $tables = ['user_activity', 'reviews', 'product_visits', 'company_a_products', 'companies', 'users'];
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