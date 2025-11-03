<?php
// Routes index file - handles routing and API endpoints

// Enable CORS for frontend integration
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include required files
require_once __DIR__ . '/../services/index.php';
require_once __DIR__ . '/../dao/index.php';

// Router class for handling API endpoints
class Router {
    private $routes = [];
    private $middlewares = [];
    
    public function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler
        ];
    }
    
    public function addMiddleware($middleware) {
        $this->middlewares[] = $middleware;
    }
    
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if needed
        $basePath = '/IsmailHuduti/Web-Programming-Project/backend';
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        
        // Apply middlewares
        foreach ($this->middlewares as $middleware) {
            if (!$middleware()) {
                return;
            }
        }
        
        // Find matching route
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path)) {
                $handler = $route['handler'];
                if (is_callable($handler)) {
                    call_user_func($handler);
                    return;
                }
            }
        }
        
        // No route found
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
    
    private function matchPath($routePath, $requestPath) {
        // Simple path matching - can be enhanced with parameters
        return $routePath === $requestPath;
    }
}

// Initialize router
$router = new Router();

// Define API routes
$router->addRoute('GET', '/api/users', function() {
    // Get all users endpoint
    echo json_encode(['message' => 'Get all users']);
});

$router->addRoute('POST', '/api/users/login', function() {
    // User login endpoint
    $input = json_decode(file_get_contents('php://input'), true);
    echo json_encode(['message' => 'User login attempt', 'data' => $input]);
});

$router->addRoute('POST', '/api/users/register', function() {
    // User registration endpoint
    $input = json_decode(file_get_contents('php://input'), true);
    echo json_encode(['message' => 'User registration attempt', 'data' => $input]);
});

$router->addRoute('GET', '/api/vehicles', function() {
    // Get vehicles endpoint
    echo json_encode(['message' => 'Get all vehicles']);
});

$router->addRoute('GET', '/api/parking-spots', function() {
    // Get parking spots endpoint
    echo json_encode(['message' => 'Get all parking spots']);
});

$router->addRoute('GET', '/api/reservations', function() {
    // Get reservations endpoint
    echo json_encode(['message' => 'Get all reservations']);
});

$router->addRoute('GET', '/api/zones', function() {
    // Get zones endpoint
    echo json_encode(['message' => 'Get all zones']);
});

$router->addRoute('GET', '/api/categories', function() {
    // Get categories endpoint
    echo json_encode(['message' => 'Get all categories']);
});

// Health check endpoint
$router->addRoute('GET', '/api/health', function() {
    echo json_encode([
        'status' => 'OK',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => '1.0.0'
    ]);
});

// Handle the request
$router->handleRequest();
?>