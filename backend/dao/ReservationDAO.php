<?php
namespace App\DAO;
/**
 * ReservationDAO - Data Access Object for Reservations table
 * Provides CRUD operations for parking reservation management
 */
class ReservationDAO {
    private $conn;
    
    /**
     * Constructor
     * @param mysqli $conn Database connection
     */
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * CREATE - Create a new reservation
     * @param int $user_id User ID
     * @param int $spot_id Parking spot ID
     * @param int $vehicle_id Vehicle ID
     * @param string $start_time Start datetime (YYYY-MM-DD HH:MM:SS)
     * @param string $end_time End datetime (YYYY-MM-DD HH:MM:SS)
     * @param string $status Reservation status (pending, active, completed, cancelled)
     * @return int|false Returns inserted ID on success, false on failure
     */
    public function create($user_id, $spot_id, $vehicle_id, $start_time, $end_time, $status = 'pending') {
        $stmt = $this->conn->prepare(
            "INSERT INTO Reservations (user_id, spot_id, vehicle_id, start_time, end_time, status) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iiisss", $user_id, $spot_id, $vehicle_id, $start_time, $end_time, $status);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    /**
     * READ - Get reservation by ID
     * @param int $id Reservation ID
     * @return array|null Reservation data or null if not found
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM Reservations WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get reservation with full details
     * @param int $id Reservation ID
     * @return array|null Reservation data with user, spot, zone, and vehicle information
     */
    public function getByIdWithDetails($id) {
        $sql = "SELECT r.*, 
                u.name as user_name, u.email as user_email, u.role as user_role,
                s.spot_number, s.status as spot_status,
                z.name as zone_name, z.location as zone_location,
                v.plate_number, v.type as vehicle_type
                FROM Reservations r
                JOIN Users u ON r.user_id = u.id
                JOIN Spots s ON r.spot_id = s.id
                JOIN Zones z ON s.zone_id = z.id
                JOIN Vehicles v ON r.vehicle_id = v.id
                WHERE r.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
    
    /**
     * READ - Get all reservations
     * @return array Array of reservations
     */
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM Reservations ORDER BY start_time DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get all reservations with details
     * @return array Array of reservations with full details
     */
    public function getAllWithDetails() {
        $sql = "SELECT r.*, 
                u.name as user_name, u.email as user_email,
                s.spot_number,
                z.name as zone_name,
                v.plate_number
                FROM Reservations r
                JOIN Users u ON r.user_id = u.id
                JOIN Spots s ON r.spot_id = s.id
                JOIN Zones z ON s.zone_id = z.id
                JOIN Vehicles v ON r.vehicle_id = v.id
                ORDER BY r.start_time DESC";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get reservations by user
     * @param int $user_id User ID
     * @return array Array of user's reservations
     */
    public function getByUser($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, 
             s.spot_number,
             z.name as zone_name,
             v.plate_number
             FROM Reservations r
             JOIN Spots s ON r.spot_id = s.id
             JOIN Zones z ON s.zone_id = z.id
             JOIN Vehicles v ON r.vehicle_id = v.id
             WHERE r.user_id = ?
             ORDER BY r.start_time DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get reservations by status
     * @param string $status Reservation status
     * @return array Array of reservations with the specified status
     */
    public function getByStatus($status) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, 
             u.name as user_name,
             s.spot_number,
             z.name as zone_name,
             v.plate_number
             FROM Reservations r
             JOIN Users u ON r.user_id = u.id
             JOIN Spots s ON r.spot_id = s.id
             JOIN Zones z ON s.zone_id = z.id
             JOIN Vehicles v ON r.vehicle_id = v.id
             WHERE r.status = ?
             ORDER BY r.start_time DESC"
        );
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get active reservations for a specific spot
     * @param int $spot_id Spot ID
     * @return array Array of active reservations for the spot
     */
    public function getActiveBySpot($spot_id) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, u.name as user_name, v.plate_number 
             FROM Reservations r
             JOIN Users u ON r.user_id = u.id
             JOIN Vehicles v ON r.vehicle_id = v.id
             WHERE r.spot_id = ? AND r.status IN ('pending', 'active')
             ORDER BY r.start_time"
        );
        $stmt->bind_param("i", $spot_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * READ - Get reservations within a date range
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array Array of reservations within the date range
     */
    public function getByDateRange($start_date, $end_date) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, 
             u.name as user_name,
             s.spot_number,
             z.name as zone_name,
             v.plate_number
             FROM Reservations r
             JOIN Users u ON r.user_id = u.id
             JOIN Spots s ON r.spot_id = s.id
             JOIN Zones z ON s.zone_id = z.id
             JOIN Vehicles v ON r.vehicle_id = v.id
             WHERE DATE(r.start_time) >= ? AND DATE(r.end_time) <= ?
             ORDER BY r.start_time"
        );
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * UPDATE - Update reservation information
     * @param int $id Reservation ID
     * @param int $user_id User ID
     * @param int $spot_id Spot ID
     * @param int $vehicle_id Vehicle ID
     * @param string $start_time Start datetime
     * @param string $end_time End datetime
     * @param string $status Reservation status
     * @return bool True on success, false on failure
     */
    public function update($id, $user_id, $spot_id, $vehicle_id, $start_time, $end_time, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE Reservations 
             SET user_id=?, spot_id=?, vehicle_id=?, start_time=?, end_time=?, status=? 
             WHERE id=?"
        );
        $stmt->bind_param("iiisssi", $user_id, $spot_id, $vehicle_id, $start_time, $end_time, $status, $id);
        return $stmt->execute();
    }
    
    /**
     * UPDATE - Update only reservation status
     * @param int $id Reservation ID
     * @param string $status New status
     * @return bool True on success, false on failure
     */
    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE Reservations SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }
    
    /**
     * DELETE - Delete a reservation
     * @param int $id Reservation ID
     * @return bool True on success, false on failure
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM Reservations WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    /**
     * Count total reservations
     * @return int Total number of reservations
     */
    public function count() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM Reservations");
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Count reservations by status
     * @param string $status Reservation status
     * @return int Number of reservations with the specified status
     */
    public function countByStatus($status) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM Reservations WHERE status = ?");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Count active reservations for a user
     * @param int $user_id User ID
     * @return int Number of active reservations
     */
    public function countActiveByUser($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM Reservations 
             WHERE user_id = ? AND status IN ('pending', 'active')"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'];
    }
    
    /**
     * Check if spot has overlapping reservations
     * @param int $spot_id Spot ID
     * @param string $start_time Start datetime
     * @param string $end_time End datetime
     * @param int|null $excludeId Reservation ID to exclude (for updates)
     * @return bool True if there are overlapping reservations, false otherwise
     */
    public function hasOverlappingReservations($spot_id, $start_time, $end_time, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM Reservations 
                WHERE spot_id = ? 
                AND status IN ('pending', 'active')
                AND (
                    (start_time <= ? AND end_time >= ?) OR
                    (start_time <= ? AND end_time >= ?) OR
                    (start_time >= ? AND end_time <= ?)
                )";
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("isssssi", $spot_id, $start_time, $start_time, $end_time, $end_time, $start_time, $end_time, $excludeId);
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issssss", $spot_id, $start_time, $start_time, $end_time, $end_time, $start_time, $end_time);
        }
        
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)$row['total'] > 0;
    }
    
    /**
     * Get upcoming reservations
     * @param int|null $limit Maximum number of results
     * @return array Array of upcoming reservations
     */
    public function getUpcoming($limit = null) {
        $sql = "SELECT r.*, 
                u.name as user_name,
                s.spot_number,
                z.name as zone_name,
                v.plate_number
                FROM Reservations r
                JOIN Users u ON r.user_id = u.id
                JOIN Spots s ON r.spot_id = s.id
                JOIN Zones z ON s.zone_id = z.id
                JOIN Vehicles v ON r.vehicle_id = v.id
                WHERE r.start_time > NOW() AND r.status = 'pending'
                ORDER BY r.start_time ASC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
        }
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}