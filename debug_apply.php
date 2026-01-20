<?php
// Test apply function directly
require_once 'vendor/autoload.php';
require_once 'app/Config/Database.php';

$db = \Config\Database::connect();

// Test 1: Check if internship with ID 1 exists
$internship = $db->query("SELECT * FROM internships WHERE id = 1")->getRow(true);
echo "Internship ID 1: " . json_encode($internship) . "\n\n";

if ($internship) {
    // Test 2: Check if company exists
    $company = $db->query("SELECT * FROM companies WHERE id = " . $internship['company_id'])->getRow(true);
    echo "Company ID " . $internship['company_id'] . ": " . json_encode($company) . "\n\n";
    
    // Test 3: Check application_details table structure
    $result = $db->query("DESCRIBE application_details");
    echo "Application Details Table Structure:\n";
    foreach ($result->getResult(true) as $row) {
        echo "  " . $row['Field'] . ": " . $row['Type'] . "\n";
    }
}
?>
