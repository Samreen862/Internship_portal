<?php
/**
 * Direct SQL Setup for Student Profiles
 * This file creates the student_profiles table directly
 */

// Get database connection from CodeIgniter
$db = \Config\Database::connect();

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

try {
    $db->query($sql);
    echo "✅ SUCCESS! student_profiles table created successfully!";
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
?>
