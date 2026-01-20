<?php
/**
 * Show Registered Users - Troubleshooting Login
 */

include 'db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Registered Users</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 800px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 5px; }
            .success { background-color: #d4edda; border: 2px solid #28a745; padding: 20px; margin: 10px 0; }
            .warning { background-color: #fff3cd; border: 2px solid #ffc107; padding: 20px; margin: 10px 0; }
            .error { background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 20px; margin: 10px 0; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            th { background-color: #007bff; color: white; }
            tr:nth-child(even) { background-color: #f9f9f9; }
            code { background-color: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
            .button { 
                display: inline-block;
                padding: 10px 20px;
                background-color: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 4px;
                margin: 5px;
            }
            .button:hover { background-color: #0056b3; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>👥 Registered Users</h1>\n";
    
    // Get all students
    $stmt = $db->query("SELECT id, name, email, password FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all companies
    $stmt = $db->query("SELECT id, name, email, password FROM companies");
    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $totalUsers = count($students) + count($companies);
    
    if ($totalUsers === 0) {
        echo "<div class='error'>\n";
        echo "<h2>❌ NO USERS REGISTERED!</h2>\n";
        echo "<p>You deleted all users. Now you need to register a new account.</p>\n";
        echo "</div>\n";
        
        echo "<h2>📝 Steps to Register:</h2>\n";
        echo "<ol>\n";
        echo "<li>Click the Register button below</li>\n";
        echo "<li>Enter your details: Name, Email, Password</li>\n";
        echo "<li>Click Register</li>\n";
        echo "<li>Then come back here to verify</li>\n";
        echo "</ol>\n";
        
        echo "<p>\n";
        echo "<a href='/internship_portal/index.php/auth/register' class='button'>📝 Go to Register</a>\n";
        echo "</p>\n";
        
    } else {
        echo "<div class='success'>\n";
        echo "<h2>✅ " . $totalUsers . " User(s) Found!</h2>\n";
        echo "</div>\n";
        
        // Show students
        if (count($students) > 0) {
            echo "<h3>Students:</h3>\n";
            echo "<table>\n";
            echo "<tr><th>ID</th><th>Name</th><th>Email (Use THIS to Login)</th><th>Password</th></tr>\n";
            foreach ($students as $user) {
                echo "<tr>\n";
                echo "<td>" . $user['id'] . "</td>\n";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>\n";
                echo "<td><code style='background-color: #ffeb3b; padding: 5px;'>" . htmlspecialchars($user['email']) . "</code></td>\n";
                echo "<td><code>" . htmlspecialchars($user['password']) . "</code></td>\n";
                echo "</tr>\n";
            }
            echo "</table>\n";
        }
        
        // Show companies
        if (count($companies) > 0) {
            echo "<h3>Companies:</h3>\n";
            echo "<table>\n";
            echo "<tr><th>ID</th><th>Name</th><th>Email (Use THIS to Login)</th><th>Password</th></tr>\n";
            foreach ($companies as $user) {
                echo "<tr>\n";
                echo "<td>" . $user['id'] . "</td>\n";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>\n";
                echo "<td><code style='background-color: #ffeb3b; padding: 5px;'>" . htmlspecialchars($user['email']) . "</code></td>\n";
                echo "<td><code>" . htmlspecialchars($user['password']) . "</code></td>\n";
                echo "</tr>\n";
            }
            echo "</table>\n";
        }
        
        echo "<div class='warning'>\n";
        echo "<h3>📋 How to Login:</h3>\n";
        echo "<ol>\n";
        echo "<li><strong>Copy the Email</strong> from the yellow highlighted column above</li>\n";
        echo "<li><strong>Paste it EXACTLY</strong> in the login form</li>\n";
        echo "<li><strong>Enter the Password</strong> (case-sensitive)</li>\n";
        echo "<li>Click <strong>Login</strong></li>\n";
        echo "</ol>\n";
        echo "</div>\n";
        
        echo "<p>\n";
        echo "<a href='/internship_portal/index.php/auth/login' class='button'>🔐 Go to Login</a>\n";
        echo "</p>\n";
    }
    
    echo "<hr>\n";
    echo "<h3>Need to register a new user?</h3>\n";
    echo "<p>\n";
    echo "<a href='/internship_portal/index.php/auth/register' class='button'>📝 Register New User</a>\n";
    echo "</p>\n";
    
    echo "</div>\n";
    echo "</body></html>\n";
    
} catch (\Exception $e) {
    echo "<div class='error'>\n";
    echo "<h2>❌ Database Error</h2>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "</div>\n";
}
?>
