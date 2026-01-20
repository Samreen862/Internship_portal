<?php
require_once 'db.php';

echo "<h2>Admin Password Type Check</h2>";

$conn = getDB();

// Check admin table
echo "<h3>Admin Users in Database:</h3>";
$stmt = $conn->query("SELECT id, name, email, password FROM admin");
$admins = $stmt->fetchAll();

if (count($admins) > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #007bff; color: white;'><th>ID</th><th>Name</th><th>Email</th><th>Password</th><th>Password Type</th><th>Login Method</th></tr>";
    
    foreach ($admins as $admin) {
        $password = $admin['password'];
        $passwordType = "Unknown";
        $loginMethod = "Unknown";
        
        // Check if password is hashed or plain text
        if (strlen($password) >= 60 && strpos($password, '$2y$') === 0) {
            $passwordType = "Hashed (Bcrypt)";
            $loginMethod = "Use password_verify()";
            
            // Test with common passwords
            if (password_verify('admin123', $password)) {
                $loginMethod .= " ✅ Try: admin123";
            } elseif (password_verify('password', $password)) {
                $loginMethod .= " ✅ Try: password";
            } elseif (password_verify('123456', $password)) {
                $loginMethod .= " ✅ Try: 123456";
            }
        } else {
            $passwordType = "Plain Text";
            $loginMethod = "Use direct comparison";
            
            // Show first few characters
            $displayPassword = strlen($password) > 10 ? substr($password, 0, 10) . '...' : $password;
            $loginMethod .= " ✅ Password: $displayPassword";
        }
        
        echo "<tr>";
        echo "<td style='padding: 8px;'>{$admin['id']}</td>";
        echo "<td style='padding: 8px;'>{$admin['name']}</td>";
        echo "<td style='padding: 8px;'>{$admin['email']}</td>";
        echo "<td style='padding: 8px; font-family: monospace;'>" . substr($password, 0, 20) . (strlen($password) > 20 ? '...' : '') . "</td>";
        echo "<td style='padding: 8px; color: " . (strpos($passwordType, 'Hashed') !== false ? 'orange' : 'green') . ";'>$passwordType</td>";
        echo "<td style='padding: 8px;'>$loginMethod</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} else {
    echo "❌ No admin users found in database<br>";
    
    // Create test admin
    echo "<h3>Creating Test Admin:</h3>";
    $plainPassword = 'admin123';
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
    
    try {
        $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
        $result = $stmt->execute(['Test Admin', 'admin@test.com', $hashedPassword]);
        
        if ($result) {
            echo "✅ Created test admin with hashed password<br>";
            echo "Email: admin@test.com<br>";
            echo "Password: admin123 (hashed in database)<br>";
            echo "<strong style='color: blue;'>Login with: admin@test.com / admin123</strong>";
        } else {
            echo "❌ Failed to create admin<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h2>Authentication Method in Code:</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #007bff;'>";
echo "<h3>Auth.php Controller:</h3>";
echo "<strong>Admin Login:</strong> Uses AdminModel::verifyPassword() method<br>";
echo "<strong>Student/Company Login:</strong> Uses direct comparison (===)<br><br>";

echo "<h3>AdminModel.php:</h3>";
echo "<strong>verifyPassword() method:</strong> Uses password_verify()<br>";
echo "<strong>hashPassword() method:</strong> Uses password_hash()<br><br>";

echo "<h3>Summary:</h3>";
echo "<strong>Admin:</strong> Uses HASHED passwords with password_verify()<br>";
echo "<strong>Students/Companies:</strong> Uses PLAIN TEXT passwords with direct comparison<br>";
echo "</div>";

echo "<hr>";
echo "<h2>How to Login as Admin:</h2>";
echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px;'>";
echo "<h3>If admin has HASHED password:</h3>";
echo "1. Go to: <a href='/auth/login'>auth/login</a><br>";
echo "2. Use admin email and password<br>";
echo "3. System will use password_verify() to check<br><br>";

echo "<h3>If admin has PLAIN TEXT password:</h3>";
echo "1. Go to: <a href='/auth/login_plain'>auth/login_plain</a><br>";
echo "2. Use admin email and password<br>";
echo "3. System will use direct comparison (===)<br>";
echo "</div>";
?>
