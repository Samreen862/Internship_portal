<?php
/**
 * Quick test - verify company has internships/jobs
 */

require_once 'vendor/autoload.php';

$_SERVER['HTTP_HOST'] = 'localhost:8080';

require_once 'app/Config/Paths.php';
require_once 'system/bootstrap.php';

try {
    $db = db_connect();
    
    echo "=== Quick Company Data Check ===\n\n";
    
    // Get companies
    $companies = $db->table('companies')->select('id, name')->get()->getResultArray();
    
    if (empty($companies)) {
        echo "No companies in database!\n";
        exit;
    }
    
    echo "Companies found:\n";
    foreach ($companies as $company) {
        $internships = $db->table('internships')
            ->where('company_id', $company['id'])
            ->countAll();
        
        $jobs = $db->table('jobs')
            ->where('company_id', $company['id'])
            ->countAll();
        
        echo "  - ID: {$company['id']}, Name: {$company['name']}\n";
        echo "    - Internships: $internships\n";
        echo "    - Jobs: $jobs\n";
    }
    
    echo "\n✓ If you see company data above, the delete/edit should work\n";
    echo "  Make sure you're logged in as one of these companies\n";
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage();
}
?>
