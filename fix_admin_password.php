<?php
// Fix the admin password hash
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'internship';

$conn = new mysqli($host, $username, $password, $database);

$email = 'newadmin@company.com';
$newPassword = 'admin123';

// Create the correct hash for admin123
$correctHash = password_hash($newPassword, PASSWORD_DEFAULT);

echo "=== Fixing Admin Password ===\n";
echo "Email: " . $email . "\n";
echo "Password: " . $newPassword . "\n";
echo "New Hash: " . $correctHash . "\n\n";

// Update the password in database
$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $correctHash, $email);

if ($stmt->execute()) {
    echo "✅ Password updated successfully!\n";
    
    // Verify the update
    $result = $conn->query("SELECT password FROM admin WHERE email = '$email'");
    $row = $result->fetch_assoc();
    
    echo "Stored hash: " . $row['password'] . "\n";
    
    // Test the password
    if (password_verify($newPassword, $row['password'])) {
        echo "✅ Password verification SUCCESS!\n";
        echo "Login should now work with:\n";
        echo "Email: " . $email . "\n";
        echo "Password: " . $newPassword . "\n";
    } else {
        echo "❌ Password verification failed\n";
    }
} else {
    echo "❌ Failed to update password\n";
}

$stmt->close();
$conn->close();
?>
