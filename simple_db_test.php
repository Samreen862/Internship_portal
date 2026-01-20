<?php
// Simple database connection test
echo "Testing database connection...\n";

try {
    // Load CodeIgniter
    require_once 'vendor/autoload.php';
    
    // Connect to database
    $db = \Config\Database::connect();
    
    echo "✅ Database connection established!\n";
    
    // Test basic query
    $result = $db->query('SELECT 1 as test')->getRow();
    echo "✅ Basic query successful: " . $result->test . "\n";
    
    // Check tables
    $tables = ['internships', 'jobs', 'companies', 'students'];
    foreach ($tables as $table) {
        try {
            $result = $db->query("SELECT COUNT(*) as count FROM $table")->getRow();
            echo "✅ Table '$table': " . $result->count . " records\n";
        } catch (Exception $e) {
            echo "❌ Table '$table': Error - " . $e->getMessage() . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Please check:\n";
    echo "1. XAMPP MySQL is running\n";
    echo "2. Database 'internship' exists\n";
    echo "3. Database config is correct\n";
}

echo "\nTest completed.\n";
?>
