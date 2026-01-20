<?php
/**
 * Delete Old Users - Simple One-Click Solution
 */

include 'db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Delete Old Users</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 5px; }
            .warning { background-color: #fff3cd; border: 3px solid #ffc107; padding: 20px; margin: 20px 0; }
            .success { background-color: #d4edda; border: 3px solid #28a745; padding: 20px; margin: 20px 0; }
            .error { background-color: #f8d7da; border: 3px solid #f5c6cb; padding: 20px; margin: 20px 0; }
            button { 
                padding: 15px 30px;
                font-size: 16px;
                cursor: pointer;
                border: none;
                border-radius: 5px;
                margin: 10px 5px;
            }
            .delete-btn { background-color: #dc3545; color: white; }
            .delete-btn:hover { background-color: #c82333; }
            .cancel-btn { background-color: #6c757d; color: white; }
            .cancel-btn:hover { background-color: #5a6268; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            th { background-color: #dc3545; color: white; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>🗑️ Delete Old Users</h1>\n";
    
    // Check if delete action is confirmed
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
        try {
            // Delete all students
            $db->query("DELETE FROM students");
            
            // Delete all companies
            $db->query("DELETE FROM companies");
            
            echo "<div class='success'>\n";
            echo "<h2>✅ SUCCESS!</h2>\n";
            echo "<p>All old users have been DELETED!</p>\n";
            echo "<p>Database is now clean.</p>\n";
            echo "</div>\n";
            
            echo "<h2>📝 Next Steps:</h2>\n";
            echo "<ol>\n";
            echo "<li>Register a NEW user</li>\n";
            echo "<li>Login with your new credentials</li>\n";
            echo "</ol>\n";
            
            echo "<p>\n";
            echo "<a href='/internship_portal/index.php/auth/register' style='display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>\n";
            echo "📝 Go to Register →\n";
            echo "</a>\n";
            echo "</p>\n";
            
        } catch (\Exception $e) {
            echo "<div class='error'>\n";
            echo "<h2>❌ Error</h2>\n";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
            echo "</div>\n";
        }
    } else {
        // Show warning and list users
        echo "<div class='warning'>\n";
        echo "<h3>⚠️ WARNING</h3>\n";
        echo "<p>This will DELETE ALL registered users!</p>\n";
        echo "<p>This action CANNOT be undone.</p>\n";
        echo "</div>\n";
        
        // Show users to be deleted
        $stmt = $db->query("SELECT id, name, email FROM students");
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $db->query("SELECT id, name, email FROM companies");
        $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalUsers = count($students) + count($companies);
        
        if ($totalUsers === 0) {
            echo "<div class='success'>\n";
            echo "<h2>Database is already empty!</h2>\n";
            echo "<p>No users to delete.</p>\n";
            echo "</div>\n";
        } else {
            echo "<h2>Users to be DELETED: " . $totalUsers . "</h2>\n";
            
            if (count($students) > 0) {
                echo "<h3>Students:</h3>\n";
                echo "<table>\n";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>\n";
                foreach ($students as $user) {
                    echo "<tr><td>" . $user['id'] . "</td><td>" . htmlspecialchars($user['name']) . "</td><td>" . htmlspecialchars($user['email']) . "</td></tr>\n";
                }
                echo "</table>\n";
            }
            
            if (count($companies) > 0) {
                echo "<h3>Companies:</h3>\n";
                echo "<table>\n";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>\n";
                foreach ($companies as $user) {
                    echo "<tr><td>" . $user['id'] . "</td><td>" . htmlspecialchars($user['name']) . "</td><td>" . htmlspecialchars($user['email']) . "</td></tr>\n";
                }
                echo "</table>\n";
            }
            
            echo "<h2>Delete All Users?</h2>\n";
            echo "<div style='text-align: center;'>\n";
            echo "<form method='GET' style='display: inline;'>\n";
            echo "<button type='submit' name='confirm' value='yes' class='delete-btn' onclick='return confirm(\"DELETE all \" + " . $totalUsers . " + \" users? This CANNOT be undone!\")'>\n";
            echo "✓ YES, DELETE ALL\n";
            echo "</button>\n";
            echo "</form>\n";
            echo "<a href='javascript:history.back()' style='display: inline-block;'>\n";
            echo "<button class='cancel-btn'>✗ CANCEL</button>\n";
            echo "</a>\n";
            echo "</div>\n";
        }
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
