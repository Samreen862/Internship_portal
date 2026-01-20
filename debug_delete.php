<?php
/**
 * Debug script to check database status and test delete functionality
 */

require_once 'vendor/autoload.php';

$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';

require_once 'app/Config/Paths.php';
require_once 'system/bootstrap.php';

try {
    $db = db_connect();
    
    echo "=== Database Debug Check ===\n\n";
    
    // Check if tables exist
    $tables = ['internships', 'jobs', 'applications', 'companies'];
    
    foreach ($tables as $table) {
        $result = $db->table($table)->countAll();
        echo "✓ Table '$table' exists with $result rows\n";
    }
    
    // Check specific internship record
    echo "\n=== Checking Internship Records ===\n";
    $internships = $db->table('internships')->select('id, company_id, title')->get()->getResultArray();
    
    if (!empty($internships)) {
        echo "Found " . count($internships) . " internships:\n";
        foreach ($internships as $i) {
            echo "  - ID: {$i['id']}, Company: {$i['company_id']}, Title: {$i['title']}\n";
        }
    } else {
        echo "No internships found in database\n";
    }
    
    // Check if ApplicationModel has proper structure
    echo "\n=== Checking Application Structure ===\n";
    $applications = $db->table('applications')->countAll();
    echo "✓ Applications table has $applications rows\n";
    
    // Test delete query
    echo "\n=== Testing Delete Operations ===\n";
    
    // Try to get the first internship that would be deleted
    if (!empty($internships)) {
        $testId = $internships[0]['id'];
        echo "Would delete internship ID: $testId\n";
        
        // Check for related applications
        $relatedApps = $db->table('applications')
            ->where('internship_id', $testId)
            ->countAll();
        echo "  - Related applications: $relatedApps\n";
    }
    
    echo "\n✅ Database structure looks OK\n";
    
} catch (\Throwable $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack: " . $e->getTraceAsString() . "\n";
}
?>
