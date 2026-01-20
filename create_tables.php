<?php
/**
 * Create All Tables via SQL
 * Direct database table creation
 */

include 'db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Create Database Tables</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 900px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 5px; }
            .success { background-color: #d4edda; border: 2px solid #28a745; padding: 15px; margin: 10px 0; }
            .error { background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 15px; margin: 10px 0; }
            h2 { color: #333; }
            table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            th { background-color: #007bff; color: white; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>🗄️ Create Database Tables</h1>\n";
    
    // Define all SQL statements
    $tables = [
        'admin' => "CREATE TABLE IF NOT EXISTS admin (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            KEY idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'students' => "CREATE TABLE IF NOT EXISTS students (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password TEXT NOT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'active',
            KEY idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'companies' => "CREATE TABLE IF NOT EXISTS companies (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password TEXT NOT NULL,
            description TEXT,
            status VARCHAR(50) NOT NULL DEFAULT 'active',
            KEY idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'internships' => "CREATE TABLE IF NOT EXISTS internships (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            company_id INT UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            requirements TEXT,
            location VARCHAR(255),
            duration VARCHAR(100),
            stipend VARCHAR(100),
            deadline DATE,
            status VARCHAR(50) NOT NULL DEFAULT 'active',
            KEY idx_company (company_id),
            FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'jobs' => "CREATE TABLE IF NOT EXISTS jobs (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            company_id INT UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            requirements TEXT,
            location VARCHAR(255),
            salary VARCHAR(100),
            deadline DATE,
            employment_type VARCHAR(100),
            status VARCHAR(50) NOT NULL DEFAULT 'active',
            KEY idx_company (company_id),
            FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'applications' => "CREATE TABLE IF NOT EXISTS applications (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            student_id INT UNSIGNED NOT NULL,
            internship_id INT UNSIGNED,
            job_id INT UNSIGNED,
            status VARCHAR(50) NOT NULL DEFAULT 'pending',
            KEY idx_student (student_id),
            KEY idx_internship (internship_id),
            KEY idx_job (job_id),
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
            FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE ON UPDATE CASCADE,
            FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        'student_profiles' => "CREATE TABLE IF NOT EXISTS student_profiles (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            student_id INT UNSIGNED NOT NULL UNIQUE,
            about TEXT,
            education_institution VARCHAR(255),
            education_degree VARCHAR(100),
            education_field VARCHAR(100),
            education_start_year INT,
            education_end_year INT,
            experience_position VARCHAR(255),
            experience_company VARCHAR(255),
            experience_description TEXT,
            experience_start_year INT,
            experience_end_year INT,
            skills TEXT,
            address VARCHAR(255),
            phone VARCHAR(20),
            profile_picture VARCHAR(255),
            KEY idx_student (student_id),
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    echo "<table><tr><th>Table</th><th>Status</th></tr>\n";
    
    $allSuccess = true;
    foreach ($tables as $name => $sql) {
        try {
            $db->query($sql);
            echo "<tr><td><strong>$name</strong></td><td><span style='color: green;'>✓ Created</span></td></tr>\n";
        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "<tr><td><strong>$name</strong></td><td><span style='color: blue;'>ℹ Already exists</span></td></tr>\n";
            } else {
                echo "<tr><td><strong>$name</strong></td><td><span style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</span></td></tr>\n";
                $allSuccess = false;
            }
        }
    }
    
    echo "</table>\n";
    
    if ($allSuccess) {
        echo "<div class='success'>\n";
        echo "<h2>✅ SUCCESS!</h2>\n";
        echo "<p>All database tables have been created successfully!</p>\n";
        echo "</div>\n";
        
        echo "<h2>Next Steps:</h2>\n";
        echo "<ol>\n";
        echo "<li><strong>Register a new user:</strong> <a href='/internship_portal/index.php/auth/register'>Go to Registration →</a></li>\n";
        echo "<li><strong>Login:</strong> <a href='/internship_portal/index.php/auth/login'>Go to Login →</a></li>\n";
        echo "<li><strong>Start using the application!</strong></li>\n";
        echo "</ol>\n";
    } else {
        echo "<div class='error'>\n";
        echo "<h2>⚠️ Some tables failed to create</h2>\n";
        echo "<p>Check the errors above and try again.</p>\n";
        echo "</div>\n";
    }
    
    echo "</div>\n";
    echo "</body></html>\n";
    
} catch (\Exception $e) {
    echo "<div class='error'>\n";
    echo "<h2>❌ Database Error</h2>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "</div>\n";
}
?>
