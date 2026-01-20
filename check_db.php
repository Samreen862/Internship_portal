<?php
// Simple database connection check
echo "Checking database connection...\n\n";

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'internship';

try {
    // Test connection
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        echo "❌ NOT CONNECTED\n";
        echo "Error: " . $conn->connect_error . "\n";
        echo "\nPlease check:\n";
        echo "1. XAMPP MySQL is running\n";
        echo "2. Database 'internship' exists\n";
        echo "3. Username: root, Password: (empty)\n";
    } else {
        echo "✅ CONNECTED\n";
        echo "Database: " . $database . "\n";
        echo "Host: " . $host . "\n";
        
        // Test a simple query
        $result = $conn->query("SELECT 1");
        if ($result) {
            echo "✅ Query test: PASSED\n";
        }
        
        $conn->close();
    }
    
} catch (Exception $e) {
    echo "❌ NOT CONNECTED\n";
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";
?>
