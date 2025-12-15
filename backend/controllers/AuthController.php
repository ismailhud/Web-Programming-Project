<?php
namespace App\Controllers;

use App\Services\UserService;
use App\Auth\JWTHelper;
use App\Utils\Response;
use Flight;

class AuthController {
    private $userService;
    private $jwtHelper;
    
    public function __construct($conn, $config) {
        $this->userService = new UserService($conn, $config);
        $this->jwtHelper = new JWTHelper($config);  // ← FIXED: Added $config parameter
    }
    
    /**
     * Register a new user
     * POST /api/v1/auth/register
     */
    public function register($data) {
        // Validate required fields
        if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
            Response::json([
                'success' => false,
                'error' => 'Missing required fields: name, email, password'
            ], 400);
            return;
        }
        
        // Set default role to 'student' if not provided
        if (!isset($data['role'])) {
            $data['role'] = 'student';
        }
        
        // Create user through service (password will be hashed in service)
        $result = $this->userService->createUser($data);
        
        if ($result['success']) {
            // Generate JWT token for the new user
            $userId = $result['data']['id'];
            $token = $this->jwtHelper->generateToken(
                $userId,
                $data['email'],
                $data['role']
            );
            
            Response::json([
                'success' => true,
                'message' => 'User registered successfully',
                'data' => [
                    'user_id' => $userId,
                    'email' => $data['email'],
                    'role' => $data['role'],
                    'token' => $token
                ]
            ], 201);
        } else {
            Response::json($result, 400);
        }
    }
    
    /**
     * Login user
     * POST /api/v1/auth/login
     */
    public function login($data) {
        // Validate required fields
        if (!isset($data['email']) || !isset($data['password'])) {
            Response::json([
                'success' => false,
                'error' => 'Missing required fields: email, password'
            ], 400);
            return;
        }
        
        // Authenticate user
        $result = $this->userService->authenticateUser($data['email'], $data['password']);
        
        if ($result['success']) {
            $user = $result['data'];
            
            // Generate JWT token
            $token = $this->jwtHelper->generateToken(
                $user['id'],
                $user['email'],
                $user['role']
            );
            
            Response::json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ],
                    'token' => $token
                ]
            ]);
        } else {
            Response::json($result, 401);
        }
    }
    
    /**
     * Get current user info (requires authentication)
     * GET /api/v1/auth/me
     */
    public function me() {
        // This will be called after AuthMiddleware, so we have access to the user
        $user = Flight::get('user');
        
        if (!$user) {
            Response::json([
                'success' => false,
                'error' => 'User not authenticated'
            ], 401);
            return;
        }
        
        // Get full user details
        $result = $this->userService->getUserById($user['user_id']);
        Response::json($result);
    }
}