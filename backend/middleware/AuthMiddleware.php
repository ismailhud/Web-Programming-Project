<?php
namespace App\Middleware;

use App\Auth\JWTHelper;
use App\Utils\Response;
/**
 * AuthMiddleware - Handle JWT authentication and authorization
 */
class AuthMiddleware {
    private $jwtHelper;
    private $config;
    
    public function __construct($config) {
        $this->jwtHelper = new JWTHelper($config);
        $this->config = $config;
    }
    
    /**
     * Require authentication - validate JWT token
     */
    public function requireAuth() {
        $token = $this->extractToken();
        
        if (!$token) {
            $this->unauthorized("No token provided");
            return false;
        }
        
        $payload = $this->jwtHelper->validateToken($token);
        
        if (!$payload) {
            $this->unauthorized("Invalid or expired token");
            return false;
        }
        
        // Store user data in Flight for this request
        \Flight::set('user', [
            'user_id' => $payload['user_id'],
            'email' => $payload['email'],
            'role' => $payload['role']
        ]);
        
        return true;
    }
    
    /**
     * Require specific role(s)
     */
    public function requireRole($roles) {
        if (!$this->requireAuth()) {
            return false;
        }
        
        $currentUser = \Flight::get('user');
        
        if (is_string($roles)) {
            $roles = [$roles];
        }
        
        if (!in_array($currentUser['role'], $roles)) {
            $this->forbidden("Insufficient permissions");
            return false;
        }
        
        return true;
    }
    
    /**
     * Require admin role
     */
    public function requireAdmin() {
        return $this->requireRole('admin');
    }
    
    /**
     * Require staff or admin role
     */
    public function requireStaff() {
        return $this->requireRole(['admin', 'staff']);
    }
    
    /**
     * Check if current user has role
     */
    public function hasRole($role) {
        $user = \Flight::get('user');
        if (!$user) {
            return false;
        }
        
        return $user['role'] === $role;
    }
    
    /**
     * Get current authenticated user
     */
    public function getCurrentUser() {
        return \Flight::get('user');
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated() {
        return \Flight::get('user') !== null;
    }
    
    /**
     * Extract token from Authorization header
     */
    private function extractToken() {
        // Method 1: getallheaders()
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (isset($headers['Authorization'])) {
                if (preg_match('/Bearer\s+(.*)$/i', $headers['Authorization'], $matches)) {
                    return $matches[1];
                }
            }
        }
        
        // Method 2: $_SERVER['HTTP_AUTHORIZATION']
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            if (preg_match('/Bearer\s+(.*)$/i', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
                return $matches[1];
            }
        }
        
        // Method 3: apache_request_headers()
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                if (preg_match('/Bearer\s+(.*)$/i', $headers['Authorization'], $matches)) {
                    return $matches[1];
                }
            }
        }
        
        return null;
    }
    
    /**
     * Send 401 Unauthorized response
     */
    private function unauthorized($message = "Unauthorized") {
        Response::json([
            'success' => false,
            'error' => $message,
            'message' => 'Authentication required'
        ], 401);
        exit;
    }
    
    /**
     * Send 403 Forbidden response
     */
    private function forbidden($message = "Forbidden") {
        Response::json([
            'success' => false,
            'error' => $message,
            'message' => 'You do not have permission to access this resource'
        ], 403);
        exit;
    }
    
    /**
     * Optional auth - doesn't block if no token, but validates if present
     */
    public function optionalAuth() {
        $token = $this->extractToken();
        
        if ($token) {
            $payload = $this->jwtHelper->validateToken($token);
            
            if ($payload) {
                \Flight::set('user', [
                    'user_id' => $payload['user_id'],
                    'email' => $payload['email'],
                    'role' => $payload['role']
                ]);
            }
        }
        
        return true;
    }
}