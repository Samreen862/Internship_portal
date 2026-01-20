<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "internship";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert default admin
$adminName = "Admin";
$adminEmail = "admin@example.com";
$adminPassword = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (name, email, password) VALUES ('$adminName', '$adminEmail', '$adminPassword') ON DUPLICATE KEY UPDATE name=name";

if ($conn->query($sql) === TRUE) {
    echo "Default admin inserted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>