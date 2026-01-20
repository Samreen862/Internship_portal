<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        .warning { color: orange; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
        .box { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Database Connection Test</h1>
    
    <?php
    require_once 'db.php';
    
    echo "<h2>Testing Database Connection...</h2>\n";
    
    // Test basic PHP MySQL connection
    $host = DB_HOST;
    $username = DB_USER;
    $password = DB_PASS;
    $database = DB_NAME;
    
    echo "<div class='box'>\n";
    echo "<h3>Connection Details:</h3>\n";
    echo "<pre>\n";
    echo "Host: $host\n";
    echo "Username: $username\n";
    echo "Password: " . (empty($password) ? '(empty)' : '***') . "\n";
    echo "Database: $database\n";
    echo "</pre>\n";
    echo "</div>\n";
    
    // Test MySQLi connection
    try {
        $mysqli = new mysqli($host, $username, $password, $database);
        
        if ($mysqli->connect_error) {
            throw new Exception("Connection failed: " . $mysqli->connect_error);
        }
        
        echo "<p class='success'>✅ MySQLi connection successful!</p>\n";
        
        // Test basic query
        $result = $mysqli->query("SELECT 1 as test");
        $row = $result->fetch_assoc();
        echo "<p class='success'>✅ Basic query successful: " . $row['test'] . "</p>\n";
        
        // Check tables
        echo "<h3>Table Status:</h3>\n";
        $tables = ['internships', 'jobs', 'companies', 'students'];
        
        foreach ($tables as $table) {
            echo "<div class='box'>\n";
            echo "<strong>Table: '$table'</strong><br>\n";
            
            try {
                $result = $mysqli->query("SELECT COUNT(*) as count FROM $table");
                $row = $result->fetch_assoc();
                $count = $row['count'];
                
                echo "<span class='success'>✅ Records: $count</span><br>\n";
                
                // Show table structure
                $result = $mysqli->query("DESCRIBE $table");
                echo "<details><summary>Table Structure</summary>\n";
                echo "<table border='1' style='width: 100%; border-collapse: collapse;'>\n";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>\n";
                
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['Field'] . "</td>";
                    echo "<td>" . $row['Type'] . "</td>";
                    echo "<td>" . $row['Null'] . "</td>";
                    echo "<td>" . $row['Key'] . "</td>";
                    echo "</tr>\n";
                }
                echo "</table>\n";
                echo "</details>\n";
                
                // Show sample data if table has records
                if ($count > 0) {
                    $result = $mysqli->query("SELECT * FROM $table LIMIT 1");
                    $sample = $result->fetch_assoc();
                    echo "<details><summary>Sample Data</summary>\n";
                    echo "<pre>\n";
                    print_r($sample);
                    echo "</pre>\n";
                    echo "</details>\n";
                }
                
            } catch (Exception $e) {
                echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n";
            }
            
            echo "</div>\n";
        }
        
        $mysqli->close();
        
    } catch (Exception $e) {
        echo "<p class='error'>❌ Database connection failed: " . $e->getMessage() . "</p>\n";
        
        echo "<div class='box'>\n";
        echo "<h3>Troubleshooting Steps:</h3>\n";
        echo "<ol>\n";
        echo "<li>Check if XAMPP MySQL is running</li>\n";
        echo "<li>Open XAMPP Control Panel and ensure MySQL service is started</li>\n";
        echo "<li>Verify database 'internship' exists in phpMyAdmin</li>\n";
        echo "<li>Check MySQL port (default: 3306) is not blocked</li>\n";
        echo "<li>Try accessing phpMyAdmin: http://localhost/phpmyadmin</li>\n";
        echo "</ol>\n";
        echo "</div>\n";
    }
    
    // Test if CodeIgniter files exist
    echo "<h3>CodeIgniter Files Check:</h3>\n";
    echo "<div class='box'>\n";
    
    $ci_files = [
        'vendor/autoload.php' => 'CodeIgniter Autoloader',
        'app/Config/Database.php' => 'Database Config',
        'app/Controllers/Auth.php' => 'Auth Controller',
        'app/Controllers/Company.php' => 'Company Controller',
        'app/Models/JobModel.php' => 'Job Model',
        'app/Models/InternshipModel.php' => 'Internship Model'
    ];
    
    foreach ($ci_files as $file => $description) {
        if (file_exists($file)) {
            echo "<p class='success'>✅ $description: Found</p>\n";
        } else {
            echo "<p class='error'>❌ $description: Missing ($file)</p>\n";
        }
    }
    
    echo "</div>\n";
    ?>
    
    <h3>Next Steps:</h3>
    <div class="box">
        <p><strong>If database connection works:</strong></p>
        <ul>
            <li>Your database is properly connected</li>
            <li>You can proceed with testing the application</li>
            <li>Access: <a href="http://localhost/internship_portal/auth/login">Login Page</a></li>
        </ul>
        
        <p><strong>If vendor/autoload.php is missing:</strong></p>
        <ul>
            <li>Open command prompt in project directory</li>
            <li>Run: <code>composer install</code></li>
            <li>If composer is not installed, download from getcomposer.org</li>
        </ul>
    </div>
    
    <p><a href="javascript:history.back()">← Back to Portal</a></p>
</body>
</html>
