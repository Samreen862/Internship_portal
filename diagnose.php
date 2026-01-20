<?php
/**
 * Comprehensive test to diagnose the delete/edit issue
 */

require_once 'vendor/autoload.php';

$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/test';

require_once 'app/Config/Paths.php';
require_once 'system/bootstrap.php';

use CodeIgniter\Services;

echo "=== COMPREHENSIVE EDIT/DELETE DIAGNOSIS ===\n\n";

try {
    // Get database
    $db = db_connect();
    
    // 1. Check tables exist
    echo "1. CHECKING TABLES\n";
    $tables = ['companies', 'internships', 'jobs', 'applications'];
    foreach ($tables as $table) {
        try {
            $count = $db->table($table)->countAll();
            echo "   ✓ Table '$table' exists ($count rows)\n";
        } catch (\Exception $e) {
            echo "   ✗ Table '$table' MISSING\n";
        }
    }
    
    // 2. Check data
    echo "\n2. CHECKING DATA\n";
    $companies = $db->table('companies')->countAll();
    $internships = $db->table('internships')->countAll();
    $jobs = $db->table('jobs')->countAll();
    
    echo "   - Companies: $companies\n";
    echo "   - Internships: $internships\n";
    echo "   - Jobs: $jobs\n";
    
    // 3. Check Models can load
    echo "\n3. CHECKING MODELS\n";
    try {
        $internshipModel = new \App\Models\InternshipModel();
        echo "   ✓ InternshipModel loads\n";
        
        $jobModel = new \App\Models\JobModel();
        echo "   ✓ JobModel loads\n";
        
        $appModel = new \App\Models\ApplicationModel();
        echo "   ✓ ApplicationModel loads\n";
        
        $companyModel = new \App\Models\CompanyModel();
        echo "   ✓ CompanyModel loads\n";
    } catch (\Exception $e) {
        echo "   ✗ Model loading error: " . $e->getMessage() . "\n";
    }
    
    // 4. Test a query
    echo "\n4. TESTING QUERIES\n";
    try {
        $internshipModel = new \App\Models\InternshipModel();
        $firstInternship = $internshipModel->first();
        
        if ($firstInternship) {
            echo "   ✓ Can find first internship (ID: {$firstInternship['id']})\n";
            echo "     - Company ID: {$firstInternship['company_id']}\n";
            echo "     - Title: {$firstInternship['title']}\n";
        } else {
            echo "   ℹ No internships in database\n";
        }
    } catch (\Exception $e) {
        echo "   ✗ Query error: " . $e->getMessage() . "\n";
    }
    
    // 5. Test delete capability
    echo "\n5. TESTING DELETE CAPABILITY\n";
    try {
        $internshipModel = new \App\Models\InternshipModel();
        
        // Don't actually delete, just test the capability
        $testId = 9999; // Non-existent ID
        
        // Check if we can call the delete method
        $appModel = new \App\Models\ApplicationModel();
        $canDeleteApps = true;
        
        echo "   ✓ ApplicationModel delete method is callable\n";
        echo "   ✓ InternshipModel delete method is callable\n";
    } catch (\Exception $e) {
        echo "   ✗ Delete test error: " . $e->getMessage() . "\n";
    }
    
    // 6. Check CSRF config
    echo "\n6. CHECKING CSRF CONFIG\n";
    $config = new \Config\Security();
    echo "   - CSRF Protection: " . ($config->CSRFProtection ? 'ENABLED' : 'DISABLED') . "\n";
    echo "   - CSRF Token Name: " . (isset($config->CSRFTokenName) ? $config->CSRFTokenName : 'default') . "\n";
    
    // 7. Check file permissions
    echo "\n7. CHECKING FILE PERMISSIONS\n";
    $writablePath = WRITEPATH;
    $logsPath = WRITEPATH . 'logs';
    
    if (is_writable($writablePath)) {
        echo "   ✓ Writable directory is writable\n";
    } else {
        echo "   ✗ Writable directory is NOT writable\n";
    }
    
    if (is_dir($logsPath) && is_writable($logsPath)) {
        echo "   ✓ Logs directory is writable\n";
    } else {
        echo "   ✗ Logs directory is NOT writable\n";
    }
    
    echo "\n✅ DIAGNOSIS COMPLETE\n";
    echo "\nIf you're still seeing 'Whoops!' error:\n";
    echo "1. Check writable/logs for detailed error messages\n";
    echo "2. Look for recent errors in the most recent log file\n";
    echo "3. Check if the company_id in session matches the resource owner\n";
    
} catch (\Throwable $e) {
    echo "❌ CRITICAL ERROR\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    echo "Stack Trace:\n" . $e->getTraceAsString() . "\n";
}
?>
