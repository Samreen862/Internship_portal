<?php
// Simple test to check if apply method works

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Config/Database.php';

$db = \Config\Database::connect();

// Check if there are internships
$result = $db->query("SELECT * FROM internships LIMIT 1");
$internship = $result->getRow(true);

if ($internship) {
    echo "Found internship: " . json_encode($internship) . "\n";
    
    // Check if company exists
    $company = $db->query("SELECT * FROM companies WHERE id = " . $internship['company_id'])->getRow(true);
    echo "Found company: " . json_encode($company) . "\n";
} else {
    echo "No internships found in database\n";
}

// Check jobs
$result = $db->query("SELECT * FROM jobs LIMIT 1");
$job = $result->getRow(true);

if ($job) {
    echo "Found job: " . json_encode($job) . "\n";
    
    // Check if company exists
    $company = $db->query("SELECT * FROM companies WHERE id = " . $job['company_id'])->getRow(true);
    echo "Found company: " . json_encode($company) . "\n";
} else {
    echo "No jobs found in database\n";
}
?>
