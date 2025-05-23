<?php
require_once '../db_config.php';

try {
    $conn = getDBConnection();
    
    // Set SQL mode to a more permissive setting that allows simpler GROUP BY statements
    $stmt = $conn->prepare("SET SESSION sql_mode = ''");
    $stmt->execute();
    
    // Check the current SQL mode
    $stmt = $conn->query("SELECT @@sql_mode");
    $sqlMode = $stmt->fetchColumn();
    
    echo "SQL mode set successfully. Current SQL mode: " . ($sqlMode ?: "Empty (most permissive)");
    
} catch (PDOException $e) {
    echo "Error setting SQL mode: " . $e->getMessage();
}
?> 