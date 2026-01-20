<?php
/**
 * Check if application_details table exists
 */

require_once 'vendor/autoload.php';

$_SERVER['HTTP_HOST'] = 'localhost:8080';

require_once 'app/Config/Paths.php';
require_once 'system/bootstrap.php';

try {
    $db = db_connect();
    
    echo "=== Checking application_details table ===\n\n";
    
    // Try to access the table
    try {
        $count = $db->table('application_details')->countAll();
        echo "✓ Table 'application_details' exists with $count rows\n";
    } catch (\Exception $e) {
        echo "✗ Table 'application_details' DOES NOT EXIST\n";
        echo "  Error: " . $e->getMessage() . "\n";
        echo "\nThis table is optional and not required for delete/edit to work.\n";
    }
    
    // Check if the getApplicationsForCompany method works
    echo "\n=== Testing getApplicationsForCompany ===\n";
    try {
        $appModel = new \App\Models\ApplicationModel();
        
        // Test with company ID 1
        $apps = $appModel->getApplicationsForCompany(1);
        echo "✓ getApplicationsForCompany(1) returned " . count($apps) . " applications\n";
    } catch (\Exception $e) {
        echo "✗ getApplicationsForCompany error: " . $e->getMessage() . "\n";
    }
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage();
}
?>
