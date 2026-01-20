<?php
/**
 * Check if Tables Still Exist
 */

include 'db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Check Database Tables</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 800px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 5px; }
            .success { background-color: #d4edda; border: 2px solid #28a745; padding: 20px; margin: 10px 0; }
            .error { background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 20px; margin: 10px 0; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            th { background-color: #007bff; color: white; }
            tr:nth-child(even) { background-color: #f9f9f9; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>📊 Database Tables Status</h1>\n";
    
    // List of tables to check
    $tables = ['admin', 'students', 'companies', 'internships', 'jobs', 'applications', 'student_profiles'];
    
    echo "<table>\n";
    echo "<tr><th>Table Name</th><th>Status</th><th>Row Count</th></tr>\n";
    
    $allTablesExist = true;
    
    foreach ($tables as $table) {
        try {
            $result = $db->query("SELECT COUNT(*) as count FROM $table");
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $count = $row['count'] ?? 0;
            
            echo "<tr>\n";
            echo "<td><strong>$table</strong></td>\n";
            echo "<td><span style='color: green;'>✓ EXISTS</span></td>\n";
            echo "<td>$count rows</td>\n";
            echo "</tr>\n";
        } catch (\Exception $e) {
            echo "<tr>\n";
            echo "<td><strong>$table</strong></td>\n";
            echo "<td><span style='color: red;'>✗ NOT FOUND</span></td>\n";
            echo "<td>-</td>\n";
            echo "</tr>\n";
            $allTablesExist = false;
        }
    }
    
    echo "</table>\n";
    
    if ($allTablesExist) {
        echo "<div class='success'>\n";
        echo "<h2>✅ ALL TABLES EXIST!</h2>\n";
        echo "<p>Tables are still there. Only the DATA was deleted.</p>\n";
        echo "<p>You can now register new users!</p>\n";
        echo "</div>\n";
        
        echo "<p style='text-align: center;'>\n";
        echo "<a href='/internship_portal/index.php/auth/register' style='display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>\n";
        echo "📝 Go to Register →\n";
        echo "</a>\n";
        echo "</p>\n";
    } else {
        echo "<div class='error'>\n";
        echo "<h2>❌ SOME TABLES ARE MISSING!</h2>\n";
        echo "<p>You need to create the tables first:</p>\n";
        echo "<p><a href='/internship_portal/create_tables.php' style='color: white; text-decoration: none;'>Create Tables</a></p>\n";
        echo "</div>\n";
    }
    
    echo "</div>\n";
    echo "</body></html>\n";
    
} catch (\Exception $e) {
    echo "<div class='error'>\n";
    echo "<h2>❌ Database Error</h2>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "</div>\n";
}
?>
