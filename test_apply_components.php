<?php
// Test the apply route directly

// Start CodeIgniter
require_once 'vendor/autoload.php';

// Boot CodeIgniter
$app = require_once 'app/Config/Paths.php';

// Verify database connection
$db = \Config\Database::connect();

echo "<h2>Database Connection Test:</h2>";
try {
    $result = $db->query("SELECT COUNT(*) as count FROM internships");
    $row = $result->getRow();
    echo "✓ Database connected. Internships count: " . $row->count . "<br>";
} catch (\Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>Internship Data Test:</h2>";
$internship = $db->query("SELECT * FROM internships WHERE id = 1")->getRow(true);
if ($internship) {
    echo "✓ Found internship: " . $internship['title'] . "<br>";
    echo "  Company ID: " . $internship['company_id'] . "<br>";
    
    echo "<h2>Company Data Test:</h2>";
    $company = $db->query("SELECT * FROM companies WHERE id = " . $internship['company_id'])->getRow(true);
    if ($company) {
        echo "✓ Found company: " . $company['name'] . "<br>";
    } else {
        echo "✗ Company not found<br>";
    }
} else {
    echo "✗ Internship not found<br>";
}

echo "<h2>View File Test:</h2>";
$viewPath = 'app/Views/student/apply-form.php';
if (file_exists($viewPath)) {
    echo "✓ View file exists: " . $viewPath . "<br>";
    // Check for PHP syntax errors in view
    $content = file_get_contents($viewPath);
    if (strpos($content, '<?') === false) {
        echo "✗ No PHP tags found in view<br>";
    } else {
        echo "✓ PHP tags found<br>";
    }
} else {
    echo "✗ View file not found: " . $viewPath . "<br>";
}

echo "<h2>Controller Test:</h2>";
$controllerPath = 'app/Controllers/Student.php';
if (file_exists($controllerPath)) {
    echo "✓ Student controller exists<br>";
    $content = file_get_contents($controllerPath);
    if (strpos($content, 'public function apply') !== false) {
        echo "✓ apply() method exists<br>";
    } else {
        echo "✗ apply() method not found<br>";
    }
} else {
    echo "✗ Student controller not found<br>";
}
?>
