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

echo "<h2>All Users in Database:</h2>";

// Check students
echo "<h3>Students:</h3>";
$result = $conn->query("SELECT id, name, email, status FROM students ORDER BY id DESC LIMIT 5");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " | Name: " . $row["name"]. " | Email: " . htmlspecialchars($row["email"]) . " | Status: " . $row["status"] . "<br>";
    }
} else {
    echo "No students found<br>";
}

// Check companies
echo "<h3>Companies:</h3>";
$result = $conn->query("SELECT id, name, email, status FROM companies ORDER BY id DESC LIMIT 5");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " | Name: " . $row["name"]. " | Email: " . htmlspecialchars($row["email"]) . " | Status: " . $row["status"] . "<br>";
    }
} else {
    echo "No companies found<br>";
}

// Check admins
echo "<h3>Admins:</h3>";
$result = $conn->query("SELECT id, name, email FROM admin ORDER BY id DESC LIMIT 5");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " | Name: " . $row["name"]. " | Email: " . htmlspecialchars($row["email"]) . "<br>";
    }
} else {
    echo "No admins found<br>";
}

$conn->close();

// Test password verification
echo "<h2>Test Password Verification:</h2>";
echo "<form method='post'>";
echo "Email: <input type='text' name='test_email' placeholder='Enter email to test'><br>";
echo "Password: <input type='password' name='test_password' placeholder='Enter password to test'><br>";
echo "Role: <select name='test_role'>";
echo "<option value='student'>Student</option>";
echo "<option value='company'>Company</option>";
echo "<option value='admin'>Admin</option>";
echo "</select><br>";
echo "<input type='submit' value='Test Login'>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_email = $_POST['test_email'];
    $test_password = $_POST['test_password'];
    $test_role = $_POST['test_role'];

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $table = '';
    switch ($test_role) {
        case 'student': $table = 'students'; break;
        case 'company': $table = 'companies'; break;
        case 'admin': $table = 'admin'; break;
    }

    if ($table) {
        $stmt = $conn->prepare("SELECT id, name, email, password, status FROM $table WHERE email = ?");
        $stmt->bind_param("s", $test_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "<h3>Test Results for: " . htmlspecialchars($test_email) . "</h3>";
            echo "User found: " . $user['name'] . "<br>";
            echo "Status: " . $user['status'] . "<br>";
            echo "Password hash in DB: " . substr($user['password'], 0, 20) . "...<br>";

            if (password_verify($test_password, $user['password'])) {
                echo "<span style='color: green;'>✓ Password matches!</span><br>";
            } else {
                echo "<span style='color: red;'>✗ Password does not match</span><br>";
            }

            if ($user['status'] == 'active') {
                echo "<span style='color: green;'>✓ Account is active</span><br>";
            } else {
                echo "<span style='color: red;'>✗ Account is blocked</span><br>";
            }
        } else {
            echo "<span style='color: red;'>✗ User not found in $table table</span><br>";
        }
        $stmt->close();
    }
    $conn->close();
}
?>