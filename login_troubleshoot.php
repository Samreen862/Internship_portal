<?php
/**
 * Login Troubleshooting - Show exactly what's in database
 */

include 'db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Login Troubleshooting</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 1000px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 5px; }
            .success { background-color: #d4edda; border: 2px solid #28a745; padding: 15px; margin: 10px 0; }
            .warning { background-color: #fff3cd; border: 2px solid #ffc107; padding: 15px; margin: 10px 0; }
            .error { background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 15px; margin: 10px 0; }
            .info { background-color: #d1ecf1; border: 2px solid #bee5eb; padding: 15px; margin: 10px 0; }
            table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            th { background-color: #007bff; color: white; }
            tr:nth-child(even) { background-color: #f9f9f9; }
            code { background-color: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
            .link-button { 
                display: inline-block;
                margin: 10px 5px;
                padding: 10px 15px;
                background-color: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 4px;
            }
            .link-button:hover { background-color: #0056b3; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>🔍 Login Troubleshooting</h1>\n";
    
    // Check if tables exist
    echo "<h2>Step 1: Check Database Tables</h2>\n";
    
    $tables = ['admin', 'students', 'companies'];
    $allTablesExist = true;
    
    foreach ($tables as $table) {
        try {
            $result = $db->query("SELECT COUNT(*) as count FROM $table");
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $count = $row['count'] ?? 0;
            echo "<p><strong>$table:</strong> <span style='color: green;'>✓ Exists</span> ($count users)</p>\n";
        } catch (\Exception $e) {
            echo "<p><strong>$table:</strong> <span style='color: red;'>✗ Table not found!</span></p>\n";
            $allTablesExist = false;
        }
    }
    
    if (!$allTablesExist) {
        echo "<div class='error'>\n";
        echo "<h3>❌ Tables not created!</h3>\n";
        echo "<p>You need to create database tables first:</p>\n";
        echo "<p><a class='link-button' href='/internship_portal/create_tables.php'>📊 Create Tables Now →</a></p>\n";
        echo "</div>\n";
        echo "</div></body></html>\n";
        exit;
    }
    
    // Check for registered users
    echo "<h2>Step 2: Check Registered Users</h2>\n";
    
    $stmt = $db->query("SELECT id, name, email, password FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $db->query("SELECT id, name, email, password FROM companies");
    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($students) === 0 && count($companies) === 0) {
        echo "<div class='error'>\n";
        echo "<h3>❌ No users registered!</h3>\n";
        echo "<p>You must register an account first:</p>\n";
        echo "<p><a class='link-button' href='/internship_portal/index.php/auth/register'>📝 Go to Register →</a></p>\n";
        echo "</div>\n";
        echo "</div></body></html>\n";
        exit;
    }
    
    // Show all students
    if (count($students) > 0) {
        echo "<h3>Students Registered:</h3>\n";
        echo "<table>\n";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password (First 50 chars)</th><th>Password Type</th></tr>\n";
        
        foreach ($students as $user) {
            $passPreview = substr($user['password'], 0, 50);
            $isHashed = strlen($user['password']) > 50 && strpos($user['password'], '$2') === 0;
            $passType = $isHashed ? '<span style="color: red;">❌ HASHED</span>' : '<span style="color: green;">✓ PLAIN TEXT</span>';
            
            echo "<tr>\n";
            echo "<td>" . $user['id'] . "</td>\n";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>\n";
            echo "<td><code>" . htmlspecialchars($user['email']) . "</code></td>\n";
            echo "<td><code>" . htmlspecialchars($passPreview) . "...</code></td>\n";
            echo "<td>$passType</td>\n";
            echo "</tr>\n";
        }
        
        echo "</table>\n";
    }
    
    // Show all companies
    if (count($companies) > 0) {
        echo "<h3>Companies Registered:</h3>\n";
        echo "<table>\n";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password (First 50 chars)</th><th>Password Type</th></tr>\n";
        
        foreach ($companies as $user) {
            $passPreview = substr($user['password'], 0, 50);
            $isHashed = strlen($user['password']) > 50 && strpos($user['password'], '$2') === 0;
            $passType = $isHashed ? '<span style="color: red;">❌ HASHED</span>' : '<span style="color: green;">✓ PLAIN TEXT</span>';
            
            echo "<tr>\n";
            echo "<td>" . $user['id'] . "</td>\n";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>\n";
            echo "<td><code>" . htmlspecialchars($user['email']) . "</code></td>\n";
            echo "<td><code>" . htmlspecialchars($passPreview) . "...</code></td>\n";
            echo "<td>$passType</td>\n";
            echo "</tr>\n";
        }
        
        echo "</table>\n";
    }
    
    // Instructions
    echo "<h2>Step 3: How to Login</h2>\n";
    echo "<div class='info'>\n";
    echo "<p><strong>📋 Instructions:</strong></p>\n";
    echo "<ol>\n";
    echo "<li>Copy the EXACT email from the table above</li>\n";
    echo "<li>Copy the EXACT password (first 50+ characters shown)</li>\n";
    echo "<li>Go to login page</li>\n";
    echo "<li>Paste the email and password exactly</li>\n";
    echo "<li>Click Login</li>\n";
    echo "</ol>\n";
    echo "<p><a class='link-button' href='/internship_portal/index.php/auth/login'>🔐 Go to Login →</a></p>\n";
    echo "</div>\n";
    
    // Check if password is hashed
    $hasHashedPasswords = false;
    foreach (array_merge($students, $companies) as $user) {
        if (strlen($user['password']) > 50 && strpos($user['password'], '$2') === 0) {
            $hasHashedPasswords = true;
            break;
        }
    }
    
    if ($hasHashedPasswords) {
        echo "<div class='error'>\n";
        echo "<h2>⚠️ PASSWORD ISSUE DETECTED</h2>\n";
        echo "<p><strong>Passwords are still being HASHED!</strong></p>\n";
        echo "<p>This happens if Auth.php still has the old code.</p>\n";
        echo "<p>Let me check the Auth controller...</p>\n";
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
