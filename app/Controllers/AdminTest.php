<?php

namespace App\Controllers;

class AdminTest extends \CodeIgniter\Controller
{
    public function index()
    {
        echo "<h2>Admin Route Test</h2>";
        
        echo "<h3>Route Information:</h3>";
        echo "Current URL: " . current_url() . "<br>";
        echo "Base URL: " . base_url() . "<br>";
        echo "Site URL: " . site_url() . "<br>";
        
        echo "<h3>Session Check:</h3>";
        echo "Logged in: " . (session()->get('logged_in') ? "Yes" : "No") . "<br>";
        echo "Role: " . (session()->get('role') ?? "Not set") . "<br>";
        echo "User ID: " . (session()->get('user_id') ?? "Not set") . "<br>";
        
        echo "<h3>Admin Controller Test:</h3>";
        try {
            echo "✅ Admin controller loaded successfully<br>";
            
            // Test admin dashboard method
            if (method_exists($this, 'dashboard')) {
                echo "✅ dashboard method exists<br>";
            } else {
                echo "❌ dashboard method missing<br>";
            }
            
            // Test checkAdmin method
            if (method_exists($this, 'checkAdmin')) {
                echo "✅ checkAdmin method exists<br>";
            } else {
                echo "❌ checkAdmin method missing<br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "<br>";
        }
        
        echo "<h3>Test Links:</h3>";
        echo "<a href='" . base_url('admin/dashboard') . "' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Admin Dashboard</a>";
        echo "<a href='" . base_url('auth/login') . "' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Login Page</a>";
        echo "<a href='" . base_url('test/routes') . "' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Test Routes</a>";
        
        echo "<hr>";
        echo "<h3>Manual Route Test:</h3>";
        echo "Try accessing: <code>/admin/dashboard</code><br>";
        echo "Full URL: <code>" . base_url('admin/dashboard') . "</code>";
    }
}
