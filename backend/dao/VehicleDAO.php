<?php
namespace App\DAO;
/**
 * VehicleDAO - Data Access Object for Vehicles table
 * Provides CRUD operations for vehicle management
 */
class VehicleDAO {
    private $conn;
    
    /**
     * Constructor
     * @param mysqli $conn Database connection
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * CREATE - Register a new vehicle
     * @param int $user_id User ID
     * @param string $plate_number License plate number
     * @param string $type Vehicle type (car, motorcycle, bicycle, other)
     * @return int|false Returns inserted ID on success, false on failure
     */
    public function create($user_id, $plate_number, $type = 'car') {
        $stmt = $this->conn->prepare(
            "INSERT INTO Vehicles (user_id, plate_number, type) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iss", $user_id, $plate_number, $type);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * READ - Get vehicle by ID
     * @param int $id Vehicle ID
     * @return array|null Vehicle data or null if not found
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Vehicles WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get vehicle with owner information
     * @param int $id Vehicle ID
     * @return array|null Vehicle data with owner information
     */
    public function getByIdWithOwner($id) {
        $sql = "SELECT v.*, u.name as owner_name, u.email as owner_email, u.role as owner_role 
                FROM Vehicles v 
                JOIN Users u ON v.user_id = u.id 
                WHERE v.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get vehicle by plate number
     * @param string $plate_number License plate number
     * @return array|null Vehicle data or null if not found
     */
    public function getByPlateNumber($plate_number) {
        $stmt = $this->conn->prepare("SELECT * FROM Vehicles WHERE plate_number = ?");
        $stmt->bind_param("s", $plate_number);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get all vehicles
     * @return array Array of vehicles
     */
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM Vehicles ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get all vehicles with owner information
     * @return array Array of vehicles with owner information
     */
    public function getAllWithOwners() {
        $sql = "SELECT v.*, u.name as owner_name, u.email as owner_email, u.role as owner_role 
                FROM Vehicles v 
                JOIN Users u ON v.user_id = u.id 
                ORDER BY v.created_at DESC";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get vehicles by user
     * @param int $user_id User ID
     * @return array Array of vehicles owned by the user
     */
    public function getByUser($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM Vehicles WHERE user_id = ? ORDER BY created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get vehicles by type
     * @param string $type Vehicle type
     * @return array Array of vehicles of the specified type
     */
    public function getByType($type) {
        $stmt = $this->conn->prepare(
            "SELECT v.*, u.name as owner_name 
             FROM Vehicles v 
             JOIN Users u ON v.user_id = u.id 
             WHERE v.type = ? 
             ORDER BY v.plate_number"
        );
        $stmt->bind_param("s", $type);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * UPDATE - Update vehicle information
     * @param int $id Vehicle ID
     * @param int $user_id User ID
     * @param string $plate_number License plate number
     * @param string $type Vehicle type
     * @return bool True on success, false on failure
     */
    public function update($id, $user_id, $plate_number, $type) {
        $stmt = $this->conn->prepare(
            "UPDATE Vehicles SET user_id=?, plate_number=?, type=? WHERE id=?"
        );
        $stmt->bind_param("issi", $user_id, $plate_number, $type, $id);
        return $stmt->execute();
    }
    
    /**
     * UPDATE - Update only plate number
     * @param int $id Vehicle ID
     * @param string $plate_number New plate number
     * @return bool True on success, false on failure
     */
    public function updatePlateNumber($id, $plate_number) {
        $stmt = $this->conn->prepare("UPDATE Vehicles SET plate_number=? WHERE id=?");
        $stmt->bind_param("si", $plate_number, $id);
        return $stmt->execute();
    }
    
    /**
     * DELETE - Delete a vehicle
     * @param int $id Vehicle ID
     * @return bool True on success, false on failure
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM Vehicles WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Count total vehicles
     * @return int Total number of vehicles
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM Vehicles");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Count vehicles by user
     * @param int $user_id User ID
     * @return int Number of vehicles owned by the user
     */
    public function countByUser($user_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM Vehicles WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Count vehicles by type
     * @param string $type Vehicle type
     * @return int Number of vehicles of the specified type
     */
    public function countByType($type) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM Vehicles WHERE type = ?");
        $stmt->bind_param("s", $type);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Check if plate number exists
     * @param string $plate_number Plate number to check
     * @param int|null $excludeId Vehicle ID to exclude (for updates)
     * @return bool True if plate exists, false otherwise
     */
    public function plateNumberExists($plate_number, $excludeId = null) {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare(
                "SELECT id FROM Vehicles WHERE plate_number = ? AND id != ?"
            );
            $stmt->bind_param("si", $plate_number, $excludeId);
        } else {
            $stmt = $this->conn->prepare("SELECT id FROM Vehicles WHERE plate_number = ?");
            $stmt->bind_param("s", $plate_number);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
    
    /**
     * Check if vehicle belongs to user
     * @param int $vehicle_id Vehicle ID
     * @param int $user_id User ID
     * @return bool True if vehicle belongs to user, false otherwise
     */
    public function belongsToUser($vehicle_id, $user_id) {
        $stmt = $this->conn->prepare("SELECT id FROM Vehicles WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $vehicle_id, $user_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}