<?php
namespace App\DAO;
/**
 * ZoneDAO - Data Access Object for Zones table
 * Provides CRUD operations for parking zone management
 */
class ZoneDAO {
    private $conn;
    
    /**
     * Constructor
     * @param mysqli $conn Database connection
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * CREATE - Insert a new zone
     * @param string $name Zone name
     * @param string $location Zone location
     * @param int $capacity Zone capacity
     * @return int|false Returns inserted ID on success, false on failure
     */
    public function create($name, $location, $capacity) {
        $stmt = $this->conn->prepare(
            "INSERT INTO Zones (name, location, capacity) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $name, $location, $capacity);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * READ - Get zone by ID
     * @param int $id Zone ID
     * @return array|null Zone data or null if not found
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Zones WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get all zones
     * @return array Array of zones
     */
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM Zones ORDER BY name");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get zone with spot statistics
     * @param int $id Zone ID
     * @return array|null Zone data with statistics
     */
    public function getWithStats($id) {
        $sql = "SELECT z.*, 
                COUNT(s.id) as total_spots,
                COUNT(CASE WHEN s.status = 'available' THEN 1 END) as available_spots,
                COUNT(CASE WHEN s.status = 'occupied' THEN 1 END) as occupied_spots,
                COUNT(CASE WHEN s.status = 'reserved' THEN 1 END) as reserved_spots,
                COUNT(CASE WHEN s.status = 'maintenance' THEN 1 END) as maintenance_spots
                FROM Zones z
                LEFT JOIN Spots s ON z.id = s.zone_id
                WHERE z.id = ?
                GROUP BY z.id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get all zones with statistics
     * @return array Array of zones with statistics
     */
    public function getAllWithStats() {
        $sql = "SELECT z.*, 
                COUNT(s.id) as total_spots,
                COUNT(CASE WHEN s.status = 'available' THEN 1 END) as available_spots,
                COUNT(CASE WHEN s.status = 'occupied' THEN 1 END) as occupied_spots,
                COUNT(CASE WHEN s.status = 'reserved' THEN 1 END) as reserved_spots,
                COUNT(CASE WHEN s.status = 'maintenance' THEN 1 END) as maintenance_spots
                FROM Zones z
                LEFT JOIN Spots s ON z.id = s.zone_id
                GROUP BY z.id
                ORDER BY z.name";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * UPDATE - Update zone information
     * @param int $id Zone ID
     * @param string $name Zone name
     * @param string $location Zone location
     * @param int $capacity Zone capacity
     * @return bool True on success, false on failure
     */
    public function update($id, $name, $location, $capacity) {
        $stmt = $this->conn->prepare(
            "UPDATE Zones SET name=?, location=?, capacity=? WHERE id=?"
        );
        $stmt->bind_param("ssii", $name, $location, $capacity, $id);
        return $stmt->execute();
    }
    
    /**
     * DELETE - Delete a zone
     * @param int $id Zone ID
     * @return bool True on success, false on failure
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM Zones WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Count total zones
     * @return int Total number of zones
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM Zones");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Get zones with available spots
     * @return array Array of zones that have available spots
     */
    public function getZonesWithAvailableSpots() {
        $sql = "SELECT z.*, COUNT(s.id) as available_count
                FROM Zones z
                INNER JOIN Spots s ON z.id = s.zone_id
                WHERE s.status = 'available'
                GROUP BY z.id
                HAVING available_count > 0
                ORDER BY z.name";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}