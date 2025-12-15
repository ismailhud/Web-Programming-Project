<?php
namespace App\Auth;

require_once __DIR__ . '/JWTHelper.php';

/**
 * AuthService - Handle user authentication (register, login)
 */
class AuthService {
    private $userDAO;
    private $jwtHelper;
    private $config;
    
    public function __construct($userDAO, $config) {
        $this->userDAO = $userDAO;
        $this->config = $config;
        $this->jwtHelper = new JWTHelper($config['jwt']['secret']);
    }
    
    /**
     * Register new user
     */
    public function register($data) {
        try {
            // Validate required fields
            if (empty($data['name']) || empty($data['email']) || 
                empty($data['password'])) {
                return $this->error("All fields are required");
            }
            
            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->error("Invalid email format");
            }
            
            // Check if email exists
            if ($this->userDAO->getByEmail($data['email'])) {
                return $this->error("Email already registered");
            }
            
            // Validate password length
            if (strlen($data['password']) < 8) {
                return $this->error("Password must be at least 8 characters");
            }
            
            // Set default role
            $role = isset($data['role']) ? $data['role'] : 'student';
            
            // Validate role
            $validRoles = ['student', 'staff', 'admin'];
            if (!in_array($role, $validRoles)) {
                return $this->error("Invalid role");
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Create user
            $userId = $this->userDAO->create(
                $data['name'],
                $data['email'],
                $hashedPassword,
                $role
            );
            
            if (!$userId) {
                return $this->error("Failed to create user");
            }
            
            // Generate token
            $token = $this->jwtHelper->generateToken(
                $userId,
                $data['email'],
                $role
            );
            
            return [
                'success' => true,
                'message' => 'User registered successfully',
                'data' => [
                    'user_id' => $userId,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'role' => $role,
                    'token' => $token
                ]
            ];
            
        } catch (\Exception $e) {
            return $this->error("Registration failed: " . $e->getMessage());
        }
    }
    
    /**
     * Login user
     */
    public function login($data) {
        try {
            // Validate required fields
            if (empty($data['email']) || empty($data['password'])) {
                return $this->error("Email and password are required");
            }
            
            // Get user by email
            $user = $this->userDAO->getByEmail($data['email']);
            
            if (!$user) {
                return $this->error("Invalid credentials");
            }
            
            // Verify password
            if (!password_verify($data['password'], $user['password'])) {
                return $this->error("Invalid credentials");
            }
            
            // Generate token
            $token = $this->jwtHelper->generateToken(
                $user['id'],
                $user['email'],
                $user['role']
            );
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user_id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'token' => $token
                ]
            ];
            
        } catch (\Exception $e) {
            return $this->error("Login failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get current authenticated user
     */
    public function getCurrentUser() {
        $userData = $this->jwtHelper->getCurrentUser();
        
        if (!$userData) {
            return null;
        }
        
        // Get full user details
        $user = $this->userDAO->getById($userData['user_id']);
        
        if (!$user) {
            return null;
        }
        
        // Remove password
        unset($user['password']);
        
        return $user;
    }
    
    /**
     * Validate token
     */
    public function validateToken($token) {
        return $this->jwtHelper->validateToken($token);
    }
    
    /**
     * Check if user has required role
     */
    public function hasRole($requiredRoles) {
        $user = $this->getCurrentUser();
        
        if (!$user) {
            return false;
        }
        
        if (is_string($requiredRoles)) {
            $requiredRoles = [$requiredRoles];
        }
        
        return in_array($user['role'], $requiredRoles);
    }
    
    private function error($message) {
        return [
            'success' => false,
            'error' => $message
        ];
    }
}