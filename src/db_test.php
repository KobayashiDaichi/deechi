<?php
/**
 * Database connection test
 */
require_once 'db_connect.php';

// Create database instance
$db = new Database();

try {
    $conn = $db->connect();
    
    // Test query
    $stmt = $conn->query('SELECT * FROM users LIMIT 5');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h1>Database Connection Test</h1>";
    echo "<p>Connection successful!</p>";
    echo "<h2>Users:</h2>";
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
