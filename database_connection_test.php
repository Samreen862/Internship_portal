<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        p { font-size: 16px; }
    </style>
</head>
<body>
    <?php
    require_once 'db.php';
    
    try {
        $db = getDB();
        echo "<p>Database connection successful!</p>";
    } catch (Exception $e) {
        echo "<p>Database connection failed: " . $e->getMessage() . "</p>";
    }
    ?>
</body>
</html>
