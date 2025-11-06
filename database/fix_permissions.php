<?php
/**
 * Fix database permissions
 * Run this once via browser: http://localhost/frekans_web/database/fix_permissions.php
 */

header('Content-Type: text/plain; charset=utf-8');

$dbPath = __DIR__ . '/frequencies.db';
$dbDir = __DIR__;

echo "=== Database Permissions Fix ===\n\n";

echo "Database path: $dbPath\n";
echo "Database directory: $dbDir\n\n";

// Check if database exists
if (file_exists($dbPath)) {
    echo "✓ Database file exists\n";
    echo "Current permissions: " . substr(sprintf('%o', fileperms($dbPath)), -4) . "\n";
    echo "Current owner: " . posix_getpwuid(fileowner($dbPath))['name'] . "\n\n";
} else {
    echo "✗ Database file does not exist - it will be created by Database class\n\n";
}

// Check directory permissions
if (is_writable($dbDir)) {
    echo "✓ Database directory is writable\n";
} else {
    echo "✗ Database directory is NOT writable\n";
    echo "Please set permissions: chmod 777 database/\n\n";
}

// Try to create/write a test file
$testFile = $dbDir . '/test_write.txt';
if (@file_put_contents($testFile, 'test')) {
    echo "✓ Can write to database directory\n";
    @unlink($testFile);
} else {
    echo "✗ Cannot write to database directory\n";
}

echo "\n=== Attempting to initialize database ===\n\n";

require_once __DIR__ . '/../config/config.php';

try {
    $db = new Database();
    $pdo = $db->getConnection();
    
    // Test write
    $testStmt = $pdo->prepare("SELECT COUNT(*) FROM diseases");
    $testStmt->execute();
    $count = $testStmt->fetchColumn();
    
    echo "✓ Database connection successful\n";
    echo "Current diseases count: $count\n\n";
    
    if ($count == 0) {
        echo "⚠ No diseases found. Please run init_medical_diseases.php\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Done ===\n";
?>

