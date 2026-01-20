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

// Read and execute SQL file
$sql = file_get_contents('create_application_details_table.sql');

if ($conn->query($sql)) {
    echo "Table 'application_details' created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
