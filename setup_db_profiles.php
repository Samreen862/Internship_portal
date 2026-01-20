<?php
/**
 * Quick Setup: Student Profiles Database Table
 * 
 * Access this file in your browser:
 * http://localhost/internship_portal/setup_db_profiles.php
 */

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'internship';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection Failed: " . $conn->connect_error);
}

// SQL to create table
$sql = "
CREATE TABLE IF NOT EXISTS student_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL UNIQUE,
    about LONGTEXT NULL,
    education_institution VARCHAR(255) NULL,
    education_degree VARCHAR(255) NULL,
    education_field VARCHAR(255) NULL,
    education_start_year INT NULL,
    education_end_year INT NULL,
    experience_position VARCHAR(255) NULL,
    experience_company VARCHAR(255) NULL,
    experience_description LONGTEXT NULL,
    experience_start_year INT NULL,
    experience_end_year INT NULL,
    skills LONGTEXT NULL,
    location VARCHAR(255) NULL,
    address VARCHAR(255) NULL,
    phone VARCHAR(20) NULL,
    profile_picture VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id)
);
";

// Execute query
if ($conn->query($sql) === TRUE) {
    $result = "✅ SUCCESS! student_profiles table has been created/verified.";
    $status = "success";
} else {
    $result = "❌ ERROR: " . $conn->error;
    $status = "error";
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Student Profiles Table</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4A4A4A 0%, #688194 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #4A4A4A;
            margin-bottom: 20px;
            text-align: center;
            font-size: 2rem;
        }
        .status {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 1.1rem;
            font-weight: 500;
        }
        .status.success {
            background: #ECFDF5;
            border: 2px solid #10b981;
            color: #059669;
        }
        .status.error {
            background: #FEF2F2;
            border: 2px solid #ef4444;
            color: #dc2626;
        }
        .details {
            background: #F3F4F6;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.6;
            color: #374151;
        }
        .features {
            background: #FFFBEB;
            border-left: 4px solid #FBBF24;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 0.95rem;
        }
        .features h3 {
            color: #D97706;
            margin-bottom: 10px;
        }
        .features ul {
            margin-left: 20px;
            color: #92400E;
        }
        .features li {
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            color: #6B7280;
            font-size: 0.9rem;
        }
        a {
            color: #688194;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            color: #4A4A4A;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Student Profiles Setup</h1>
        
        <div class="status <?= $status ?>">
            <?= $result ?>
        </div>

        <div class="features">
            <h3>✅ What was set up:</h3>
            <ul>
                <li>Created <strong>student_profiles</strong> table with 20 columns</li>
                <li>Added UNIQUE constraint on student_id (one profile per student)</li>
                <li>Added FOREIGN KEY to students table (auto-cleanup on delete)</li>
                <li>Added automatic timestamps (created_at, updated_at)</li>
                <li>Added index on student_id for fast lookups</li>
            </ul>
        </div>

        <div class="details">
            <strong>Database Info:</strong><br>
            Host: <?= $host ?><br>
            Database: <?= $database ?><br>
            Table: student_profiles<br>
            Status: <?= $status === 'success' ? '✅ Ready' : '❌ Error' ?>
        </div>

        <div class="features">
            <h3>📝 Profile Fields Included:</h3>
            <ul>
                <li>Personal: about, location, address, phone, profile_picture</li>
                <li>Education: institution, degree, field, start_year, end_year</li>
                <li>Experience: position, company, description, start_year, end_year</li>
                <li>Skills: comma-separated list</li>
            </ul>
        </div>

        <div class="footer">
            <p>You can now <a href="index.php">go back to the portal</a> and test the profile system!</p>
            <p style="margin-top: 10px; font-size: 0.85rem;">
                • Login as a student<br>
                • Click "Edit Profile"<br>
                • Fill in your details<br>
                • Save and refresh to verify persistence
            </p>
        </div>
    </div>
</body>
</html>
