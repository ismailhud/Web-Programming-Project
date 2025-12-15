<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/config.php';

use App\Utils\Database;
$conn = Database::getInstance();

use App\Controllers\AuthController;

echo "=== Testing Registration ===<br><br>";

try {
    $controller = new AuthController($conn, $config);
    
    $data = [
        'name' => 'Test Admin',
        'email' => 'admin@burch.edu.ba',
        'password' => 'Admin123!',
        'role' => 'admin'
    ];
    
    echo "Controller created successfully<br>";
    echo "Calling register method...<br><br>";
    
    $controller->register($data);
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}