<?php
// Database migration script to add new columns to applications table

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "internship_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully<br>";

// SQL to add new columns to applications table
$sql = "ALTER TABLE applications 
ADD COLUMN full_name VARCHAR(255) NOT NULL AFTER student_id,
ADD COLUMN email VARCHAR(255) NOT NULL AFTER full_name,
ADD COLUMN phone VARCHAR(50) NOT NULL AFTER email,
ADD COLUMN location VARCHAR(255) NOT NULL AFTER phone,
ADD COLUMN university VARCHAR(255) NOT NULL AFTER location,
ADD COLUMN degree VARCHAR(255) NOT NULL AFTER university,
ADD COLUMN graduation_year INT NOT NULL AFTER degree,
ADD COLUMN gpa DECIMAL(3,2) NULL AFTER graduation_year,
ADD COLUMN skills TEXT NOT NULL AFTER gpa,
ADD COLUMN experience TEXT NULL AFTER skills,
ADD COLUMN availability VARCHAR(50) NOT NULL AFTER experience,
ADD COLUMN expected_salary VARCHAR(100) NULL AFTER availability,
ADD COLUMN cover_letter TEXT NOT NULL AFTER expected_salary";

// Check if columns already exist to avoid errors
$check_sql = "SHOW COLUMNS FROM applications LIKE 'full_name'";
$result = $conn->query($check_sql);

if ($result->num_rows == 0) {
    if ($conn->query($sql) === TRUE) {
        echo "Table applications updated successfully<br>";
    } else {
        echo "Error updating table: " . $conn->error . "<br>";
    }
} else {
    echo "Columns already exist in applications table<br>";
}

$conn->close();
echo "Migration completed!";
?>
