<?php
/**
 * Main Entry Point - FlightPHP Application
 * Burch University Parking Management System
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS headers for frontend access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle OPTIONS request for CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Autoload dependencies
require __DIR__ . '/../../../vendor/autoload.php';

// Load configuration
$config = require __DIR__ . '/../../../config/config.php';

// Get database connection
use App\Utils\Database;
$conn = Database::getInstance();

// Check database connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit();
}

// Import controllers
use App\Controllers\UserController;
use App\Controllers\VehicleController;
use App\Controllers\SpotController;
use App\Controllers\ZoneController;
use App\Controllers\ReservationController;
use App\Controllers\StatisticsController;
use App\Controllers\AuthController;

// Import middleware
use App\Middleware\AuthMiddleware;

// Initialize middleware
$authMiddleware = new AuthMiddleware($config);

// Set FlightPHP view path
Flight::set('flight.views.path', __DIR__ . '/views');

// ============================================================================
// API ROUTES - Version 1
// ============================================================================

// ============================================================================
// AUTHENTICATION ROUTES (Public - No Auth Required)
// ============================================================================

// Register new user
Flight::route('POST /api/v1/auth/register', function() use ($conn, $config) {
    $controller = new AuthController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->register($data);
});

// Login
Flight::route('POST /api/v1/auth/login', function() use ($conn, $config) {
    $controller = new AuthController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->login($data);
});

// Get current user (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/auth/me', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new AuthController($conn, $config);
    $controller->me();
});

// ============================================================================
// USER ROUTES
// ============================================================================

// Get all users (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/users', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new UserController($conn, $config);
    $controller->getAll($_GET);
});

// Get user by ID (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/users/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new UserController($conn, $config);
    $controller->getById($id);
});

// Create user (PROTECTED - Admin Only)
Flight::route('POST /api/v1/users', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new UserController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->create($data);
});

// Update user (PROTECTED - Admin Only)
Flight::route('PUT /api/v1/users/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new UserController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->update($id, $data);
});

// Delete user (PROTECTED - Admin Only)
Flight::route('DELETE /api/v1/users/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new UserController($conn, $config);
    $controller->delete($id);
});

// ============================================================================
// VEHICLE ROUTES
// ============================================================================

// Get all vehicles (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/vehicles', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new VehicleController($conn, $config);
    $controller->getAll($_GET);
});

// Get vehicle by ID (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/vehicles/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new VehicleController($conn, $config);
    $controller->getById($id);
});

// Create vehicle (PROTECTED - Requires Authentication)
Flight::route('POST /api/v1/vehicles', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new VehicleController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->create($data);
});

// Update vehicle (PROTECTED - Requires Authentication)
Flight::route('PUT /api/v1/vehicles/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new VehicleController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->update($id, $data);
});

// Delete vehicle (PROTECTED - Admin Only)
Flight::route('DELETE /api/v1/vehicles/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new VehicleController($conn, $config);
    $controller->delete($id);
});

// ============================================================================
// SPOT ROUTES
// ============================================================================

// Get all spots (Public - No Auth)
Flight::route('GET /api/v1/spots', function() use ($conn, $config) {
    $controller = new SpotController($conn, $config);
    $controller->getAll($_GET);
});

// Get spot by ID (Public - No Auth)
Flight::route('GET /api/v1/spots/@id', function($id) use ($conn, $config) {
    $controller = new SpotController($conn, $config);
    $controller->getById($id);
});

// Create spot (PROTECTED - Admin Only)
Flight::route('POST /api/v1/spots', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new SpotController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->create($data);
});

// Update spot (PROTECTED - Staff or Admin)
Flight::route('PUT /api/v1/spots/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireStaff()) {
        return;
    }
    $controller = new SpotController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->update($id, $data);
});

// Delete spot (PROTECTED - Admin Only)
Flight::route('DELETE /api/v1/spots/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new SpotController($conn, $config);
    $controller->delete($id);
});

// ============================================================================
// ZONE ROUTES
// ============================================================================

// Get all zones (Public - No Auth)
Flight::route('GET /api/v1/zones', function() use ($conn, $config) {
    $controller = new ZoneController($conn, $config);
    $controller->getAll();
});

// Get zone by ID (Public - No Auth)
Flight::route('GET /api/v1/zones/@id', function($id) use ($conn, $config) {
    $controller = new ZoneController($conn, $config);
    $controller->getById($id);
});

// Create zone (PROTECTED - Admin Only)
Flight::route('POST /api/v1/zones', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new ZoneController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->create($data);
});

// Update zone (PROTECTED - Admin Only)
Flight::route('PUT /api/v1/zones/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new ZoneController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->update($id, $data);
});

// Delete zone (PROTECTED - Admin Only)
Flight::route('DELETE /api/v1/zones/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new ZoneController($conn, $config);
    $controller->delete($id);
});

// ============================================================================
// RESERVATION ROUTES
// ============================================================================

// Get all reservations (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/reservations', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new ReservationController($conn, $config);
    $controller->getAll($_GET);
});

// Get reservation by ID (PROTECTED - Requires Authentication)
Flight::route('GET /api/v1/reservations/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new ReservationController($conn, $config);
    $controller->getById($id);
});

// Create reservation (PROTECTED - Requires Authentication)
Flight::route('POST /api/v1/reservations', function() use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new ReservationController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->create($data);
});

// Update reservation (PROTECTED - Requires Authentication)
Flight::route('PUT /api/v1/reservations/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAuth()) {
        return;
    }
    $controller = new ReservationController($conn, $config);
    $data = Flight::request()->data->getData();
    $controller->update($id, $data);
});

// Delete reservation (PROTECTED - Admin Only)
Flight::route('DELETE /api/v1/reservations/@id', function($id) use ($conn, $config, $authMiddleware) {
    if (!$authMiddleware->requireAdmin()) {
        return;
    }
    $controller = new ReservationController($conn, $config);
    $controller->delete($id);
});

// ============================================================================
// STATISTICS ROUTES
// ============================================================================

// Get dashboard statistics (PROTECTED - Staff or Admin)
Flight::route('GET /api/v1/statistics/dashboard', function() use ($conn, $authMiddleware) {
    if (!$authMiddleware->requireStaff()) {
        return;
    }
    $controller = new StatisticsController($conn);
    $controller->dashboard();
});

// ============================================================================
// HEALTH CHECK & INFO (Public)
// ============================================================================

Flight::route('GET /api/v1/health', function() {
    Flight::json([
        'success' => true,
        'status' => 'healthy',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => '1.0.0'
    ]);
});

Flight::route('GET /api/v1', function() {
    Flight::json([
        'success' => true,
        'message' => 'Burch Parking Management API v1.0',
        'endpoints' => [
            'auth' => [
                'register' => '/api/v1/auth/register (POST - Public)',
                'login' => '/api/v1/auth/login (POST - Public)',
                'me' => '/api/v1/auth/me (GET - Protected)'
            ],
            'users' => '/api/v1/users (GET: Auth, POST/PUT/DELETE: Admin)',
            'vehicles' => '/api/v1/vehicles (GET/POST/PUT: Auth, DELETE: Admin)',
            'spots' => '/api/v1/spots (GET: Public, POST/DELETE: Admin, PUT: Staff)',
            'zones' => '/api/v1/zones (GET: Public, POST/PUT/DELETE: Admin)',
            'reservations' => '/api/v1/reservations (All: Auth, DELETE: Admin)',
            'statistics' => '/api/v1/statistics/dashboard (Staff/Admin)',
            'health' => '/api/v1/health (Public)'
        ]
    ]);
});

// VIEW ROUTES
Flight::route('/', function() {
    Flight::render('pages/home');
});

Flight::route('/dashboard', function() {
    Flight::render('pages/dashboard');
});

// ERROR HANDLERS
Flight::map('notFound', function() {
    Flight::json([
        'success' => false,
        'error' => 'Route not found',
        'message' => 'The requested endpoint does not exist'
    ], 404);
});

Flight::map('error', function($e) {
    Flight::json([
        'success' => false,
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ], 500);
});

// START THE APPLICATION
Flight::start();