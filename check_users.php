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

echo "<h2>Students:</h2>";
$result = $conn->query("SELECT id, name, email, status FROM students");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. " - Email: " . htmlspecialchars($row["email"]). " - Status: " . $row["status"]. "<br>";
    }
} else {
    echo "No students found<br>";
}

echo "<h2>Companies:</h2>";
$result = $conn->query("SELECT id, name, email, status FROM companies");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. " - Email: " . $row["email"]. " - Status: " . $row["status"]. "<br>";
    }
} else {
    echo "No companies found<br>";
}

echo "<h2>Admins:</h2>";
$result = $conn->query("SELECT id, name, email FROM admin");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. " - Email: " . $row["email"]. "<br>";
    }
} else {
    echo "No admins found<br>";
}

$conn->close();
?>