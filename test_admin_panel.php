<?php
require_once 'db.php';

echo "Testing Admin Panel Functionality\n";
echo "================================\n\n";

// Test database connection
try {
    $pdo = getDB();
    echo "✅ Database connection successful\n";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Test admin table query
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admin");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Admin table accessible, found " . $result['count'] . " admin(s)\n";
} catch (Exception $e) {
    echo "❌ Admin table query failed: " . $e->getMessage() . "\n";
}

// Test other tables
$tables = ['students', 'companies', 'internships', 'jobs', 'applications'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ $table table accessible, found " . $result['count'] . " record(s)\n";
    } catch (Exception $e) {
        echo "❌ $table table query failed: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Admin panel database setup verification complete!\n";
echo "\nTo test the admin panel:\n";
echo "1. Start your web server (XAMPP Apache)\n";
echo "2. Go to: http://localhost/internship_portal/index.php/auth/login\n";
echo "3. Login with admin credentials (check insert_admin.php for default admin)\n";
echo "4. Access: http://localhost/internship_portal/index.php/admin/dashboard\n";
?>