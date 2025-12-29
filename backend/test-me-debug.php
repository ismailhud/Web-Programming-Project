<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';

$config = require __DIR__ . '/config/config.php';

use App\Utils\Database;
$conn = Database::getInstance();

use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;

echo "=== Testing /auth/me Endpoint ===<br><br>";

// Simulate Authorization header
$_SERVER['HTTP_AUTHORIZATION'] = 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJidXJjaC1wYXJraW5nLXN5c3RlbSIsImlhdCI6MTc2NTc0ODk3OSwiZXhwIjoxNzY1ODM1Mzc5LCJ1c2VyX2lkIjoxLCJlbWFpbCI6ImFkbWluQGJ1cmNoLmVkdS5iYSIsInJvbGUiOiJhZG1pbiJ9.XcfXcYr0RBGdYL16_3SA9P752mQsq0KVXhHZqhmo0dI';

try {
    // Test middleware
    echo "Step 1: Testing AuthMiddleware...<br>";
    $authMiddleware = new AuthMiddleware($config);
    $result = $authMiddleware->requireAuth();
    echo "Middleware result: " . ($result ? "SUCCESS" : "FAILED") . "<br><br>";
    
    // Check if user was set
    $user = Flight::get('user');
    echo "Step 2: User from Flight::get('user'):<br>";
    echo "<pre>" . print_r($user, true) . "</pre><br>";
    
    // Test controller
    echo "Step 3: Testing AuthController->me()...<br>";
    $controller = new AuthController($conn, $config);
    $controller->me();
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}