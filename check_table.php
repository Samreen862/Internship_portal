<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'internship';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Show table structure
echo "=== application_details table structure ===\n";
$result = $conn->query("DESCRIBE application_details");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . " | Null: " . $row['Null'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
