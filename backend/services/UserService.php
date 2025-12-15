<?php
namespace App\Services;

require_once __DIR__ . '/BaseService.php';

use App\DAO\UserDAO;

/**
 * UserService - Business logic for user management
 * Handles validation, password hashing, and user operations
 */
class UserService extends BaseService {
    
    /**
     * Constructor - Initialize UserDAO
     */
    public function __construct($conn, $config) {
        $dao = new UserDAO($conn);
        parent::__construct($dao, $config);
    }
    
    /**
     * Get all users with optional filtering
     */
    public function getAllUsers($filters = []) {
        try {
            if (isset($filters['role'])) {
                // Validate role
                $validRoles = $this->config['validation']['user']['valid_roles'];
                if (!in_array($filters['role'], $validRoles)) {
                    return $this->error("Invalid role filter");
                }
                $users = $this->dao->getByRole($filters['role']);
            } else {
                $limit = isset($filters['limit']) ? (int)$filters['limit'] : null;
                $offset = isset($filters['offset']) ? (int)$filters['offset'] : null;
                $users = $this->dao->getAll($limit, $offset);
            }
            
            // Remove password from response
            foreach ($users as &$user) {
                unset($user['password']);
            }
            
            return $this->success($users);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch users: " . $e->getMessage());
        }
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($id) {
        try {
            $this->clearErrors();
            
            if (!$this->validateInteger($id, 'User ID', 1)) {
                return $this->error("Invalid user ID");
            }
            
            $user = $this->dao->getById($id);
            
            if (!$user) {
                return $this->error("User not found");
            }
            
            // Remove password from response
            unset($user['password']);
            
            return $this->success($user);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch user: " . $e->getMessage());
        }
    }
    
    /**
     * Create new user
     */
    public function createUser($data) {
        try {
            $this->clearErrors();
            
            // Sanitize input
            $data = $this->sanitizeInput($data);
            
            // Validate required fields
            if (!$this->validateRequired($data, ['name', 'email', 'password', 'role'])) {
                return $this->error("Validation failed");
            }
            
            // Validate name length
            $minLength = $this->config['validation']['user']['name_min_length'];
            $maxLength = $this->config['validation']['user']['name_max_length'];
            if (!$this->validateLength($data['name'], 'Name', $minLength, $maxLength)) {
                return $this->error("Validation failed");
            }
            
            // Validate email
            if (!$this->validateEmail($data['email'])) {
                return $this->error("Validation failed");
            }
            
            // Check if email already exists
            if ($this->dao->emailExists($data['email'])) {
                return $this->error("Email already registered");
            }
            
            // Validate password length
            $minPasswordLength = $this->config['validation']['user']['password_min_length'];
            if (strlen($data['password']) < $minPasswordLength) {
                return $this->error("Password must be at least $minPasswordLength characters");
            }
            
            // Validate role
            $validRoles = $this->config['validation']['user']['valid_roles'];
            if (!$this->validateEnum($data['role'], 'Role', $validRoles)) {
                return $this->error("Validation failed");
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Create user
            $userId = $this->dao->create(
                $data['name'],
                $data['email'],
                $hashedPassword,
                $data['role']
            );
            
            if ($userId) {
                return $this->success(['id' => $userId], "User created successfully");
            } else {
                return $this->error("Failed to create user");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to create user: " . $e->getMessage());
        }
    }
    
    /**
     * Update user
     */
    public function updateUser($id, $data) {
        try {
            $this->clearErrors();
            
            // Validate ID
            if (!$this->validateInteger($id, 'User ID', 1)) {
                return $this->error("Invalid user ID");
            }
            
            // Check if user exists
            $existingUser = $this->dao->getById($id);
            if (!$existingUser) {
                return $this->error("User not found");
            }
            
            // Sanitize input
            $data = $this->sanitizeInput($data);
            
            // Validate name if provided
            if (isset($data['name'])) {
                $minLength = $this->config['validation']['user']['name_min_length'];
                $maxLength = $this->config['validation']['user']['name_max_length'];
                if (!$this->validateLength($data['name'], 'Name', $minLength, $maxLength)) {
                    return $this->error("Validation failed");
                }
            }
            
            // Validate email if provided
            if (isset($data['email'])) {
                if (!$this->validateEmail($data['email'])) {
                    return $this->error("Validation failed");
                }
                
                // Check if email already exists for another user
                if ($this->dao->emailExists($data['email'], $id)) {
                    return $this->error("Email already registered to another user");
                }
            }
            
            // Validate role if provided
            if (isset($data['role'])) {
                $validRoles = $this->config['validation']['user']['valid_roles'];
                if (!$this->validateEnum($data['role'], 'Role', $validRoles)) {
                    return $this->error("Validation failed");
                }
            }
            
            // Prepare update data
            $name = isset($data['name']) ? $data['name'] : $existingUser['name'];
            $email = isset($data['email']) ? $data['email'] : $existingUser['email'];
            $role = isset($data['role']) ? $data['role'] : $existingUser['role'];
            
            // Handle password update
            if (isset($data['password']) && !empty($data['password'])) {
                $minPasswordLength = $this->config['validation']['user']['password_min_length'];
                if (strlen($data['password']) < $minPasswordLength) {
                    return $this->error("Password must be at least $minPasswordLength characters");
                }
                $password = password_hash($data['password'], PASSWORD_DEFAULT);
                $success = $this->dao->update($id, $name, $email, $password, $role);
            } else {
                $success = $this->dao->updateWithoutPassword($id, $name, $email, $role);
            }
            
            if ($success) {
                return $this->success(['id' => $id], "User updated successfully");
            } else {
                return $this->error("Failed to update user");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to update user: " . $e->getMessage());
        }
    }
    
    /**
     * Delete user
     */
    public function deleteUser($id) {
        try {
            $this->clearErrors();
            
            // Validate ID
            if (!$this->validateInteger($id, 'User ID', 1)) {
                return $this->error("Invalid user ID");
            }
            
            // Check if user exists
            $user = $this->dao->getById($id);
            if (!$user) {
                return $this->error("User not found");
            }
            
            // Delete user
            $success = $this->dao->delete($id);
            
            if ($success) {
                return $this->success(null, "User deleted successfully");
            } else {
                return $this->error("Failed to delete user");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to delete user: " . $e->getMessage());
        }
    }
    
    /**
     * Get user statistics
     */
    public function getUserStatistics() {
        try {
            $stats = [
                'total' => $this->dao->count(),
                'students' => count($this->dao->getByRole('student')),
                'staff' => count($this->dao->getByRole('staff')),
                'admins' => count($this->dao->getByRole('admin'))
            ];
            
            return $this->success($stats);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch statistics: " . $e->getMessage());
        }
    }
    
    /**
     * Authenticate user with email and password
     */
    public function authenticateUser($email, $password) {
        try {
            $this->clearErrors();
            
            // Validate email format
            if (!$this->validateEmail($email, 'Email')) {
                return $this->error("Invalid email format");
            }
            
            // Get user by email
            $user = $this->dao->getByEmail($email);
            
            if (!$user) {
                return $this->error("Invalid email or password");
            }
            
            // Verify password
            if (!password_verify($password, $user['password'])) {
                return $this->error("Invalid email or password");
            }
            
            // Remove password from response
            unset($user['password']);
            
            return $this->success($user, "Authentication successful");
            
        } catch (\Exception $e) {
            return $this->error("Authentication failed: " . $e->getMessage());
        }
    }
}