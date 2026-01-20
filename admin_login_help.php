<?php
require_once 'vendor/autoload.php';
require_once 'app/Config/Database.php';

$db = \Config\Database::connect();

echo "<h2>Admin Users in Database:</h2>";
$admins = $db->query("SELECT * FROM admin")->getResult(true);
if (!empty($admins)) {
    foreach ($admins as $admin) {
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    }
} else {
    echo "No admin users found. Creating default admin...<br>";
    
    // Create default admin
    $defaultAdmin = [
        'email' => 'admin@internship.com',
        'password' => '123456'  // Plain text as per your setup
    ];
    
    $result = $db->table('admin')->insert($defaultAdmin);
    if ($result) {
        echo "✓ Default admin created<br>";
        echo "Email: " . $defaultAdmin['email'] . "<br>";
        echo "Password: " . $defaultAdmin['password'] . "<br>";
    } else {
        echo "✗ Failed to create admin<br>";
    }
}

echo "<h2>Login Instructions:</h2>";
echo "1. Go to: http://localhost/internship_portal/auth/login<br>";
echo "2. Select 'Admin' from the role dropdown<br>";
echo "3. Enter admin email and password<br>";
?>
