<?php
namespace App\DAO;
/**
 * UserDAO - Data Access Object for Users table
 * Provides CRUD operations for user management
 */
class UserDAO {
    private $conn;
    
    /**
     * Constructor
     * @param mysqli $conn Database connection
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * CREATE - Insert a new user
     * @param string $name User's full name
     * @param string $email User's email address
     * @param string $password Hashed password
     * @param string $role User role (student, staff, admin)
     * @return int|false Returns inserted ID on success, false on failure
     */
    public function create($name, $email, $password, $role = 'student') {
        $stmt = $this->conn->prepare(
            "INSERT INTO Users (name, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * READ - Get user by ID
     * @param int $id User ID
     * @return array|null User data or null if not found
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE id = ?");
        
        if (!$stmt) {
            error_log("Prepare failed (getById): " . $this->conn->error);
            return null;
        }
        
        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            error_log("Execute failed (getById): " . $stmt->error);
            return null;
        }
        
        $result = $stmt->get_result();
        
        if (!$result) {
            error_log("Get result failed (getById): " . $stmt->error);
            return null;
        }
        
        $row = $result->fetch_assoc();
        return $row ?: null;
    }
    
    /**
     * READ - Get user by email
     * @param string $email User's email
     * @return array|null User data or null if not found
     */
    public function getByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE email = ? LIMIT 1");
        
        if (!$stmt) {
            error_log("Prepare failed (getByEmail): " . $this->conn->error);
            return null;
        }
        
        $stmt->bind_param("s", $email);
        
        if (!$stmt->execute()) {
            error_log("Execute failed (getByEmail): " . $stmt->error);
            return null;
        }
        
        $result = $stmt->get_result();
        
        if (!$result) {
            error_log("Get result failed (getByEmail): " . $stmt->error);
            return null;
        }
        
        $row = $result->fetch_assoc();
        return $row ?: null;
    }
    
    /**
     * READ - Get all users
     * @param int|null $limit Maximum number of results
     * @param int|null $offset Starting position
     * @return array Array of users
     */
    public function getAll($limit = null, $offset = null) {
        $sql = "SELECT * FROM Users ORDER BY created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
            if ($offset !== null) {
                $sql .= " OFFSET " . intval($offset);
            }
        }
        
        $result = $this->conn->query($sql);
        
        if (!$result) {
            error_log("Query failed (getAll): " . $this->conn->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get users by role
     * @param string $role User role
     * @return array Array of users
     */
    public function getByRole($role) {
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE role = ? ORDER BY name");
        
        if (!$stmt) {
            error_log("Prepare failed (getByRole): " . $this->conn->error);
            return [];
        }
        
        $stmt->bind_param("s", $role);
        
        if (!$stmt->execute()) {
            error_log("Execute failed (getByRole): " . $stmt->error);
            return [];
        }
        
        $result = $stmt->get_result();
        
        if (!$result) {
            error_log("Get result failed (getByRole): " . $stmt->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * UPDATE - Update user information
     * @param int $id User ID
     * @param string $name User's full name
     * @param string $email User's email address
     * @param string $password Hashed password
     * @param string $role User role
     * @return bool True on success, false on failure
     */
    public function update($id, $name, $email, $password, $role) {
        $stmt = $this->conn->prepare(
            "UPDATE Users SET name=?, email=?, password=?, role=? WHERE id=?"
        );
        $stmt->bind_param("ssssi", $name, $email, $password, $role, $id);
        return $stmt->execute();
    }
    
    /**
     * UPDATE - Update user without changing password
     * @param int $id User ID
     * @param string $name User's full name
     * @param string $email User's email address
     * @param string $role User role
     * @return bool True on success, false on failure
     */
    public function updateWithoutPassword($id, $name, $email, $role) {
        $stmt = $this->conn->prepare(
            "UPDATE Users SET name=?, email=?, role=? WHERE id=?"
        );
        $stmt->bind_param("sssi", $name, $email, $role, $id);
        return $stmt->execute();
    }
    
    /**
     * DELETE - Delete a user
     * @param int $id User ID
     * @return bool True on success, false on failure
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM Users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Count total users
     * @return int Total number of users
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM Users");
        
        if (!$result) {
            error_log("Query failed (count): " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Check if email exists
     * @param string $email Email to check
     * @param int|null $excludeId User ID to exclude (for updates)
     * @return bool True if email exists, false otherwise
     */
    public function emailExists($email, $excludeId = null) {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare("SELECT id FROM Users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt = $this->conn->prepare("SELECT id FROM Users WHERE email = ?");
            $stmt->bind_param("s", $email);
        }
        
        if (!$stmt->execute()) {
            error_log("Execute failed (emailExists): " . $stmt->error);
            return false;
        }
        
        $result = $stmt->get_result();
        
        if (!$result) {
            error_log("Get result failed (emailExists): " . $stmt->error);
            return false;
        }
        
        return $result->num_rows > 0;
    }
}