<?php

/**
 * LogDAO - Data Access Object for Logs table
 * Handles all database operations for the audit logging system
 */
class LogDAO extends BaseDAO {
    
    public function __construct($db) {
        parent::__construct($db, 'Logs');
    }
    
    /**
     * Create a new log entry
     */
    public function create($userId, $action, $entityType, $entityId, $description, $ipAddress, $userAgent, $requestMethod, $requestUri, $statusCode) {
        $sql = "INSERT INTO {$this->table} 
                (user_id, action, entity_type, entity_id, description, ip_address, user_agent, request_method, request_uri, status_code, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            'isssissssi',
            $userId,
            $action,
            $entityType,
            $entityId,
            $description,
            $ipAddress,
            $userAgent,
            $requestMethod,
            $requestUri,
            $statusCode
        );
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        
        return false;
    }
    
    /**
     * Get log by ID
     */
    public function getById($id) {
        $sql = "SELECT l.*, u.name as user_name, u.email as user_email 
                FROM {$this->table} l 
                LEFT JOIN Users u ON l.user_id = u.id 
                WHERE l.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get all logs with optional filters and pagination
     */
    public function getAll($filters = [], $limit = 100, $offset = 0) {
        $sql = "SELECT l.*, u.name as user_name, u.email as user_email 
                FROM {$this->table} l 
                LEFT JOIN Users u ON l.user_id = u.id 
                WHERE 1=1";
        
        $params = [];
        $types = '';
        
        // Apply filters
        if (!empty($filters['user_id'])) {
            $sql .= " AND l.user_id = ?";
            $params[] = $filters['user_id'];
            $types .= 'i';
        }
        
        if (!empty($filters['action'])) {
            $sql .= " AND l.action = ?";
            $params[] = $filters['action'];
            $types .= 's';
        }
        
        if (!empty($filters['entity_type'])) {
            $sql .= " AND l.entity_type = ?";
            $params[] = $filters['entity_type'];
            $types .= 's';
        }
        
        if (!empty($filters['entity_id'])) {
            $sql .= " AND l.entity_id = ?";
            $params[] = $filters['entity_id'];
            $types .= 's';
        }
        
        if (!empty($filters['ip_address'])) {
            $sql .= " AND l.ip_address = ?";
            $params[] = $filters['ip_address'];
            $types .= 's';
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND l.created_at >= ?";
            $params[] = $filters['date_from'];
            $types .= 's';
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND l.created_at <= ?";
            $params[] = $filters['date_to'];
            $types .= 's';
        }
        
        // Order by most recent
        $sql .= " ORDER BY l.created_at DESC";
        
        // Add pagination
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';
        
        $stmt = $this->db->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
    
    /**
     * Get logs by user ID
     */
    public function getByUser($userId, $limit = 50, $offset = 0) {
        return $this->getAll(['user_id' => $userId], $limit, $offset);
    }
    
    /**
     * Get logs by action type
     */
    public function getByAction($action, $limit = 50, $offset = 0) {
        return $this->getAll(['action' => $action], $limit, $offset);
    }
    
    /**
     * Get logs by entity type
     */
    public function getByEntityType($entityType, $limit = 50, $offset = 0) {
        return $this->getAll(['entity_type' => $entityType], $limit, $offset);
    }
    
    /**
     * Get logs for a specific entity
     */
    public function getByEntity($entityType, $entityId, $limit = 50, $offset = 0) {
        return $this->getAll([
            'entity_type' => $entityType,
            'entity_id' => $entityId
        ], $limit, $offset);
    }
    
    /**
     * Get logs by date range
     */
    public function getByDateRange($dateFrom, $dateTo, $limit = 100, $offset = 0) {
        return $this->getAll([
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ], $limit, $offset);
    }
    
    /**
     * Get logs by IP address
     */
    public function getByIpAddress($ipAddress, $limit = 50, $offset = 0) {
        return $this->getAll(['ip_address' => $ipAddress], $limit, $offset);
    }
    
    /**
     * Get recent logs
     */
    public function getRecent($limit = 50) {
        return $this->getAll([], $limit, 0);
    }
    
    /**
     * Count total logs
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        
        $params = [];
        $types = '';
        
        // Apply filters
        if (!empty($filters['user_id'])) {
            $sql .= " AND user_id = ?";
            $params[] = $filters['user_id'];
            $types .= 'i';
        }
        
        if (!empty($filters['action'])) {
            $sql .= " AND action = ?";
            $params[] = $filters['action'];
            $types .= 's';
        }
        
        if (!empty($filters['entity_type'])) {
            $sql .= " AND entity_type = ?";
            $params[] = $filters['entity_type'];
            $types .= 's';
        }
        
        $stmt = $this->db->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'];
    }
    
    /**
     * Count logs by user
     */
    public function countByUser($userId) {
        return $this->count(['user_id' => $userId]);
    }
    
    /**
     * Get user activity summary
     */
    public function getUserActivitySummary($userId) {
        $sql = "SELECT 
                    COUNT(*) as total_actions,
                    COUNT(DISTINCT DATE(created_at)) as active_days,
                    COUNT(CASE WHEN action LIKE 'reservation.%' THEN 1 END) as reservations_count,
                    COUNT(CASE WHEN action LIKE 'vehicle.%' THEN 1 END) as vehicles_count,
                    COUNT(CASE WHEN action = 'auth.login.success' THEN 1 END) as logins_count,
                    MAX(created_at) as last_activity
                FROM {$this->table} 
                WHERE user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get system statistics
     */
    public function getSystemStats() {
        $sql = "SELECT 
                    COUNT(*) as total_logs,
                    COUNT(DISTINCT user_id) as unique_users,
                    COUNT(CASE WHEN action = 'auth.login.success' THEN 1 END) as total_logins,
                    COUNT(CASE WHEN action = 'auth.login.failed' THEN 1 END) as failed_logins,
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today_logs,
                    MAX(created_at) as last_activity
                FROM {$this->table}";
        
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }
    
    /**
     * Get action breakdown (count by action type)
     */
    public function getActionBreakdown($limit = 10) {
        $sql = "SELECT 
                    action,
                    COUNT(*) as count,
                    MAX(created_at) as last_occurrence
                FROM {$this->table} 
                GROUP BY action 
                ORDER BY count DESC 
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $breakdown = [];
        
        while ($row = $result->fetch_assoc()) {
            $breakdown[] = $row;
        }
        
        return $breakdown;
    }
    
    /**
     * Get failed authentication attempts
     */
    public function getFailedAuth($limit = 50, $offset = 0) {
        return $this->getAll(['action' => 'auth.login.failed'], $limit, $offset);
    }
    
    /**
     * Search logs by description
     */
    public function search($searchTerm, $limit = 50, $offset = 0) {
        $sql = "SELECT l.*, u.name as user_name, u.email as user_email 
                FROM {$this->table} l 
                LEFT JOIN Users u ON l.user_id = u.id 
                WHERE l.description LIKE ? 
                   OR l.action LIKE ? 
                   OR u.name LIKE ? 
                   OR u.email LIKE ?
                ORDER BY l.created_at DESC 
                LIMIT ? OFFSET ?";
        
        $searchPattern = "%{$searchTerm}%";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssssii', $searchPattern, $searchPattern, $searchPattern, $searchPattern, $limit, $offset);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $logs = [];
        
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
    
    /**
     * Delete old logs (for maintenance)
     */
    public function deleteOldLogs($daysToKeep = 90) {
        $sql = "DELETE FROM {$this->table} 
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $daysToKeep);
        
        if ($stmt->execute()) {
            return $stmt->affected_rows;
        }
        
        return false;
    }
    
    /**
     * Delete logs by user (when user is deleted)
     */
    public function deleteByUser($userId) {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        
        if ($stmt->execute()) {
            return $stmt->affected_rows;
        }
        
        return false;
    }
}