<?php
require_once 'vendor/autoload.php';
require_once 'app/Config/Database.php';

$db = \Config\Database::connect();

// Alter table to increase field sizes
$alterQueries = [
    "ALTER TABLE `application_details` MODIFY COLUMN `full_name` VARCHAR(255) NOT NULL",
    "ALTER TABLE `application_details` MODIFY COLUMN `email` VARCHAR(255) NOT NULL",
    "ALTER TABLE `application_details` MODIFY COLUMN `university` VARCHAR(255) NOT NULL",
    "ALTER TABLE `application_details` MODIFY COLUMN `phone` VARCHAR(20) NULL DEFAULT NULL",
    "ALTER TABLE `application_details` MODIFY COLUMN `location` VARCHAR(255) NULL DEFAULT NULL",
    "ALTER TABLE `application_details` MODIFY COLUMN `degree` VARCHAR(255) NULL DEFAULT NULL",
];

foreach ($alterQueries as $query) {
    try {
        $db->query($query);
        echo "✓ Executed: $query\n";
    } catch (\Exception $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nTable structure fixed!\n";
?>
