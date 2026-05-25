<?php
// Force show ALL errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Step 1: PHP is working ✅</h2>";

// Step 2: Load config - Use absolute path like index.php
$configPath = __DIR__ . '/../app/config/config.php';

if (!file_exists($configPath)) {
    die("<h2 style='color:red'>❌ config.php not found at: " . $configPath . "</h2>");
}

require_once $configPath;
echo "<h2>Step 2: config.php loaded ✅</h2>";
echo "<p>DB_HOST = " . DB_HOST . "</p>";
echo "<p>DB_NAME = " . DB_NAME . "</p>";
echo "<p>DB_USER = " . DB_USER . "</p>";
echo "<p>APPROOT = " . APPROOT . "</p>";
echo "<p>URLROOT = " . URLROOT . "</p>";

// Step 3: Load Database class
$dbPath = APPROOT . '/core/Database.php';

if (!file_exists($dbPath)) {
    die("<h2 style='color:red'>❌ Database.php not found at: " . $dbPath . "</h2>");
}

require_once $dbPath;
echo "<h2>Step 3: Database.php loaded ✅</h2>";

// Step 4: Try connecting
try {
    $db = new Database();
    echo "<h2 style='color:green'>Step 4: ✅ Database connected successfully!</h2>";
    echo "<p>Connected to: <strong>" . DB_NAME . "</strong> on <strong>" . DB_HOST . "</strong></p>";
} catch (Exception $e) {
    echo "<h2 style='color:red'>Step 4: ❌ Connection failed!</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>