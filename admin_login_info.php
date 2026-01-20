<?php
require_once 'db.php';

echo "<h2>Admin Login Information</h2>";

$conn = getDB();

// Check admin table
echo "<h3>Admin Users:</h3>";
$stmt = $conn->query("SELECT id, name, email, password FROM admin");
$admins = $stmt->fetchAll();

if (count($admins) > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #007bff; color: white;'><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Login Info</th></tr>";
    
    foreach ($admins as $admin) {
        echo "<tr>";
        echo "<td style='padding: 8px;'>{$admin['id']}</td>";
        echo "<td style='padding: 8px;'>{$admin['name']}</td>";
        echo "<td style='padding: 8px;'>{$admin['email']}</td>";
        echo "<td style='padding: 8px; font-family: monospace;'>{$admin['password']}</td>";
        echo "<td style='padding: 8px;'>";
        
        // Check if password is plain text or hashed
        if (password_verify('admin123', $admin['password'])) {
            echo "<span style='color: green;'>✅ Try: admin123</span>";
        } elseif ($admin['password'] === 'admin123') {
            echo "<span style='color: blue;'>✅ Plain: admin123</span>";
        } else {
            echo "<span style='color: orange;'>🔒 Hashed password</span>";
        }
        
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ No admin users found<br>";
    
    // Create default admin
    echo "<h3>Creating Default Admin:</h3>";
    $defaultPassword = 'admin123';
    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
    
    try {
        $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
        $result = $stmt->execute(['Administrator', 'admin@internship.com', $hashedPassword]);
        
        if ($result) {
            echo "✅ Default admin created:<br>";
            echo "Email: admin@internship.com<br>";
            echo "Password: admin123<br>";
            echo "<strong style='color: green;'>You can now login as admin!</strong>";
        } else {
            echo "❌ Failed to create admin<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h2>How to Login as Admin:</h2>";
echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #007bff;'>";
echo "<h3>Method 1: Use Login Form</h3>";
echo "1. Go to: <a href='/auth/login'>auth/login</a><br>";
echo "2. Enter admin email and password<br>";
echo "3. Click login<br><br>";

echo "<h3>Method 2: Direct Access</h3>";
echo "1. Go to: <a href='/admin/dashboard'>admin/dashboard</a><br>";
echo "2. If not logged in, you'll be redirected to login<br><br>";

echo "<h3>Default Admin Credentials (if created):</h3>";
echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px;'>";
echo "<strong>Email:</strong> admin@internship.com<br>";
echo "<strong>Password:</strong> admin123<br>";
echo "</div>";

echo "<hr>";
echo "<h3>Test Admin Login:</h3>";
echo "<form method='post' action='/auth/processLogin' style='max-width: 400px; margin: 20px 0;'>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Email:</label>";
echo "<input type='email' name='email' value='admin@internship.com' style='width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;'>";
echo "</div>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px; font-weight: bold;'>Password:</label>";
echo "<input type='password' name='password' value='admin123' style='width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;'>";
echo "</div>";
echo "<button type='submit' style='width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;'>Login as Admin</button>";
echo "</form>";
?>
