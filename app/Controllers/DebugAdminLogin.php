<?php

namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\Controller;

class DebugAdminLogin extends Controller
{
    public function index()
    {
        echo "<h2>Debug Admin Login</h2>";
        
        // Enable all error reporting
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        echo "<h3>Test Admin Lookup:</h3>";
        
        try {
            $adminModel = new AdminModel();
            
            // Test different emails
            $testEmails = [
                'admin@internship.com',
                'admin@test.com', 
                'administrator@test.com',
                'admin@admin.com'
            ];
            
            foreach ($testEmails as $email) {
                echo "<h4>Testing email: $email</h4>";
                
                $user = $adminModel->getAdminByEmail($email);
                
                if ($user) {
                    echo "✅ User found:<br>";
                    echo "ID: {$user['id']}<br>";
                    echo "Name: {$user['name']}<br>";
                    echo "Email: {$user['email']}<br>";
                    echo "Password: " . substr($user['password'], 0, 20) . (strlen($user['password']) > 20 ? '...' : '') . "<br>";
                    
                    // Test password verification
                    $testPasswords = ['admin123', 'password', '123456', 'admin'];
                    foreach ($testPasswords as $testPass) {
                        if ($adminModel->verifyPassword($testPass, $user['password'])) {
                            echo "✅ Password matches: '$testPass'<br>";
                        }
                    }
                    
                } else {
                    echo "❌ User not found<br>";
                }
                echo "<hr>";
            }
            
            // Test direct database query
            echo "<h3>Direct Database Query Test:</h3>";
            $db = \Config\Database::connect();
            $stmt = $db->query("SELECT * FROM admin LIMIT 5");
            $admins = $stmt->getResult();
            
            if (count($admins) > 0) {
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr style='background: #007bff; color: white;'><th>ID</th><th>Name</th><th>Email</th><th>Password</th></tr>";
                
                foreach ($admins as $admin) {
                    echo "<tr>";
                    echo "<td style='padding: 8px;'>{$admin->id}</td>";
                    echo "<td style='padding: 8px;'>{$admin->name}</td>";
                    echo "<td style='padding: 8px;'>{$admin->email}</td>";
                    echo "<td style='padding: 8px; font-family: monospace;'>" . substr($admin->password, 0, 15) . "...</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "❌ No admin users found in database<br>";
            }
            
            // Test creating admin
            echo "<h3>Create Test Admin:</h3>";
            $testAdmin = [
                'name' => 'Debug Admin',
                'email' => 'debug@admin.com',
                'password' => 'admin123'
            ];
            
            if ($adminModel->insert($testAdmin)) {
                echo "✅ Created test admin: debug@admin.com / admin123<br>";
                echo "Now try logging in with these credentials<br>";
            } else {
                echo "❌ Failed to create test admin<br>";
                echo "Errors: " . print_r($adminModel->errors(), true) . "<br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Exception: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . "<br>";
            echo "Line: " . $e->getLine() . "<br>";
        }
        
        echo "<hr>";
        echo "<h3>Manual Login Test:</h3>";
        echo "<form method='post' action='/auth/processLogin' style='max-width: 400px; margin: 20px 0;'>";
        echo "<div style='margin-bottom: 15px;'>";
        echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Email:</label>";
        echo "<input type='email' name='email' value='debug@admin.com' style='width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;'>";
        echo "</div>";
        echo "<div style='margin-bottom: 15px;'>";
        echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Password:</label>";
        echo "<input type='password' name='password' value='admin123' style='width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;'>";
        echo "</div>";
        echo "<button type='submit' style='width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;'>Test Admin Login</button>";
        echo "</form>";
        
        echo "<hr>";
        echo "<h3>Check Original Login Form:</h3>";
        echo "<a href='/auth/login'>Go to Original Login Form</a>";
    }
}
