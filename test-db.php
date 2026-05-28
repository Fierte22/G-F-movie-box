<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

echo "<h2>Database Connection Test</h2>";
echo "<pre>";

try {
    $pdo = db();
    echo "✓ Connected to database: " . DB_NAME . "\n";
    
    $result = $pdo->query('SELECT COUNT(*) as count FROM movies')->fetch();
    echo "✓ Movies table has " . $result['count'] . " movies\n";
    
    $users = $pdo->query('SELECT COUNT(*) as count FROM users')->fetch();
    echo "✓ Users table has " . $users['count'] . " users\n";
    
    echo "\n<strong>✓ Database is working perfectly!</strong>\n";
} catch (Exception $e) {
    echo "✗ Connection Error: " . $e->getMessage() . "\n";
    echo "Make sure:\n";
    echo "1. MySQL is running in XAMPP\n";
    echo "2. database.sql has been imported in phpMyAdmin\n";
    echo "3. Database credentials in config.php are correct\n";
}

echo "</pre>";
?>
