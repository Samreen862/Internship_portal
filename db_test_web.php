<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Database Connection Test</h1>
    
    <?php
    echo "<h2>Testing Database Connection...</h2>\n";
    
    try {
        // Load CodeIgniter
        require_once 'vendor/autoload.php';
        
        // Connect to database
        $db = \Config\Database::connect();
        
        echo "<p class='success'>✅ Database connection established!</p>\n";
        
        // Test basic query
        $result = $db->query('SELECT 1 as test')->getRow();
        echo "<p class='success'>✅ Basic query successful: " . $result->test . "</p>\n";
        
        // Show database info
        echo "<h3>Database Information:</h3>\n";
        echo "<pre>\n";
        echo "Host: " . $db->hostname . "\n";
        echo "Database: " . $db->database . "\n";
        echo "Driver: " . $db->DBDriver . "\n";
        echo "</pre>\n";
        
        // Check tables
        echo "<h3>Table Status:</h3>\n";
        $tables = ['internships', 'jobs', 'companies', 'students'];
        foreach ($tables as $table) {
            try {
                $result = $db->query("SELECT COUNT(*) as count FROM $table")->getRow();
                echo "<p class='success'>✅ Table '$table': " . $result->count . " records</p>\n";
                
                // Show sample data if table has records
                if ($result->count > 0) {
                    $sample = $db->query("SELECT * FROM $table LIMIT 1")->getResult();
                    echo "<pre>Sample record from '$table':\n";
                    print_r($sample[0]);
                    echo "</pre>\n";
                }
            } catch (Exception $e) {
                echo "<p class='error'>❌ Table '$table': Error - " . $e->getMessage() . "</p>\n";
            }
        }
        
    } catch (Exception $e) {
        echo "<p class='error'>❌ Database connection failed: " . $e->getMessage() . "</p>\n";
        echo "<h3>Troubleshooting Steps:</h3>\n";
        echo "<ol>\n";
        echo "<li>Check if XAMPP MySQL is running</li>\n";
        echo "<li>Verify database 'internship' exists</li>\n";
        echo "<li>Check database credentials in app/Config/Database.php</li>\n";
        echo "<li>Ensure MySQL port 3306 is available</li>\n";
        echo "</ol>\n";
    }
    ?>
    
    <h3>Quick Test Commands:</h3>
    <p>You can also test using these methods:</p>
    <ul>
        <li><strong>Browser Test:</strong> Access this page: <code>http://localhost/internship_portal/simple_db_test.php</code></li>
        <li><strong>Manual Test:</strong> Open phpMyAdmin and check if database 'internship' exists</li>
        <li><strong>Command Line:</strong> Run <code>mysql -u root -p internship</code> in terminal</li>
    </ul>
    
    <p><a href="javascript:history.back()">← Back to Portal</a></p>
</body>
</html>
