<?php
/**
 * Run Migrations via Web Browser
 * Access this file to create all database tables
 */

// Set environment
putenv('CI_ENVIRONMENT=development');

// Bootstrap CodeIgniter
require_once __DIR__ . '/system/bootstrap.php';

// Get the environment config
$_SERVER['argc'] = 2;
$_SERVER['argv'] = ['spark', 'migrate'];

try {
    // Create and run migrations
    $bootstrap = new \CodeIgniter\Boot();
    $app = $bootstrap
        ->loadEnvironment(__DIR__)
        ->startApp();
    
    // Get migration runner
    $runner = new \CodeIgniter\Database\MigrationRunner(
        config('Database'),
        new \CodeIgniter\Database\MigrationFileLocator(config('Migrations'))
    );
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Run Migrations</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 900px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 5px; }
            .success { background-color: #d4edda; border: 2px solid #28a745; padding: 20px; margin: 10px 0; }
            .error { background-color: #f8d7da; border: 2px solid #f5c6cb; padding: 20px; margin: 10px 0; }
            code { background-color: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
            pre { background-color: #f4f4f4; padding: 15px; overflow-x: auto; }
            h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        </style>
    </head>
    <body>
    <div class='container'>
    <h1>🗄️ Database Migrations</h1>\n";
    
    // Run migrations
    try {
        $runner->latest();
        
        echo "<div class='success'>\n";
        echo "<h2>✅ SUCCESS!</h2>\n";
        echo "<p>All database tables have been created successfully!</p>\n";
        echo "</div>\n";
        
        echo "<h2>Tables Created:</h2>\n";
        echo "<pre>\n";
        echo "✓ admin\n";
        echo "✓ students\n";
        echo "✓ companies\n";
        echo "✓ internships\n";
        echo "✓ jobs\n";
        echo "✓ applications\n";
        echo "✓ student_profiles\n";
        echo "</pre>\n";
        
        echo "<h2>Next Steps:</h2>\n";
        echo "<ol>\n";
        echo "<li>Register a new user: <a href='/internship_portal/index.php/auth/register'>Go to Registration</a></li>\n";
        echo "<li>Login with credentials: <a href='/internship_portal/index.php/auth/login'>Go to Login</a></li>\n";
        echo "<li>Start using the application</li>\n";
        echo "</ol>\n";
        
    } catch (\Exception $e) {
        echo "<div class='error'>\n";
        echo "<h2>❌ Migration Error</h2>\n";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
        echo "</div>\n";
    }
    
    echo "</div>\n";
    echo "</body></html>\n";
    
} catch (\Exception $e) {
    echo "<div class='error'>\n";
    echo "<h2>❌ Error</h2>\n";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>\n";
    echo "</div>\n";
}
?>
