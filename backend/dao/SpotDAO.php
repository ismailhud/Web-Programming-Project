<?php
namespace App\DAO;
/**
 * SpotDAO - Data Access Object for Spots table
 * Provides CRUD operations for parking spot management
 */
class SpotDAO {
    private $conn;
    
    /**
     * Constructor
     * @param mysqli $conn Database connection
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * CREATE - Insert a new parking spot
     * @param int $zone_id Zone ID
     * @param string $spot_number Spot number
     * @param string $status Spot status (available, occupied, reserved, maintenance)
     * @return int|false Returns inserted ID on success, false on failure
     */
    public function create($zone_id, $spot_number, $status = 'available') {
        $stmt = $this->conn->prepare(
            "INSERT INTO Spots (zone_id, spot_number, status) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iss", $zone_id, $spot_number, $status);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * READ - Get spot by ID
     * @param int $id Spot ID
     * @return array|null Spot data or null if not found
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Spots WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get spot with zone information
     * @param int $id Spot ID
     * @return array|null Spot data with zone information
     */
    public function getByIdWithZone($id) {
        $sql = "SELECT s.*, z.name as zone_name, z.location as zone_location 
                FROM Spots s 
                JOIN Zones z ON s.zone_id = z.id 
                WHERE s.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get all spots
     * @return array Array of spots
     */
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM Spots ORDER BY zone_id, spot_number");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get all spots with zone information
     * @return array Array of spots with zone information
     */
    public function getAllWithZone() {
        $sql = "SELECT s.*, z.name as zone_name, z.location as zone_location 
                FROM Spots s 
                JOIN Zones z ON s.zone_id = z.id 
                ORDER BY z.name, s.spot_number";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get spots by zone
     * @param int $zone_id Zone ID
     * @return array Array of spots in the specified zone
     */
    public function getByZone($zone_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM Spots WHERE zone_id = ? ORDER BY spot_number"
        );
        $stmt->bind_param("i", $zone_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get spots by status
     * @param string $status Spot status
     * @return array Array of spots with the specified status
     */
    public function getByStatus($status) {
        $stmt = $this->conn->prepare(
            "SELECT s.*, z.name as zone_name 
             FROM Spots s 
             JOIN Zones z ON s.zone_id = z.id 
             WHERE s.status = ? 
             ORDER BY z.name, s.spot_number"
        );
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get available spots in a zone
     * @param int $zone_id Zone ID
     * @return array Array of available spots
     */
    public function getAvailableByZone($zone_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM Spots WHERE zone_id = ? AND status = 'available' ORDER BY spot_number"
        );
        $stmt->bind_param("i", $zone_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * UPDATE - Update spot information
     * @param int $id Spot ID
     * @param int $zone_id Zone ID
     * @param string $spot_number Spot number
     * @param string $status Spot status
     * @return bool True on success, false on failure
     */
    public function update($id, $zone_id, $spot_number, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE Spots SET zone_id=?, spot_number=?, status=? WHERE id=?"
        );
        $stmt->bind_param("issi", $zone_id, $spot_number, $status, $id);
        return $stmt->execute();
    }
    
    /**
     * UPDATE - Update only spot status
     * @param int $id Spot ID
     * @param string $status New status
     * @return bool True on success, false on failure
     */
    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE Spots SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }
    
    /**
     * DELETE - Delete a spot
     * @param int $id Spot ID
     * @return bool True on success, false on failure
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM Spots WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Count total spots
     * @return int Total number of spots
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM Spots");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Count spots by status
     * @param string $status Spot status
     * @return int Number of spots with the specified status
     */
    public function countByStatus($status) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM Spots WHERE status = ?");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Check if spot number exists in zone
     * @param int $zone_id Zone ID
     * @param string $spot_number Spot number
     * @param int|null $excludeId Spot ID to exclude (for updates)
     * @return bool True if spot exists, false otherwise
     */
    public function spotNumberExists($zone_id, $spot_number, $excludeId = null) {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare(
                "SELECT id FROM Spots WHERE zone_id = ? AND spot_number = ? AND id != ?"
            );
            $stmt->bind_param("isi", $zone_id, $spot_number, $excludeId);
        } else {
            $stmt = $this->conn->prepare(
                "SELECT id FROM Spots WHERE zone_id = ? AND spot_number = ?"
            );
            $stmt->bind_param("is", $zone_id, $spot_number);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}