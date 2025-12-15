<?php

/**
 * LoggingMiddleware - Handle request/response logging and audit trail
 */
class LoggingMiddleware {
    private $logDAO;
    private $config;
    private $requestStartTime;
    
    public function __construct($logDAO, $config) {
        $this->logDAO = $logDAO;
        $this->config = $config;
        $this->requestStartTime = microtime(true);
    }
    
    /**
     * Log incoming request
     */
    public function logRequest() {
        $this->log([
            'action' => 'request',
            'entity_type' => 'system',
            'description' => $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI']
        ]);
    }
    
    /**
     * Log response
     */
    public function logResponse($statusCode, $message = '') {
        $executionTime = microtime(true) - $this->requestStartTime;
        
        $this->log([
            'action' => $statusCode >= 400 ? 'response.error' : 'response.success',
            'entity_type' => 'system',
            'description' => "Response: $statusCode - $message (${executionTime}s)",
            'status_code' => $statusCode
        ]);
    }
    
    /**
     * Log error
     */
    public function logError($error, $statusCode = 500) {
        $this->log([
            'action' => 'error',
            'entity_type' => 'system',
            'description' => $error,
            'status_code' => $statusCode
        ]);
    }
    
    /**
     * Log authentication attempt
     */
    public function logAuth($action, $email, $success = true) {
        $this->log([
            'action' => $success ? "auth.$action.success" : "auth.$action.failed",
            'entity_type' => 'auth',
            'description' => ($success ? 'Successful' : 'Failed') . " $action for $email"
        ]);
    }
    
    /**
     * Log CRUD operation
     */
    public function logCrud($action, $entityType, $entityId, $description = '') {
        $actions = [
            'create' => 'created',
            'read' => 'viewed',
            'update' => 'updated',
            'delete' => 'deleted'
        ];
        
        $actionText = $actions[$action] ?? $action;
        
        $this->log([
            'action' => "$entityType.$action",
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description ?: ucfirst($entityType) . " $actionText"
        ]);
    }
    
    /**
     * Main log function
     */
    public function log($data) {
        // Get current user if authenticated
        $userId = null;
        if (isset($_SESSION['current_user'])) {
            $userId = $_SESSION['current_user']['user_id'];
        }
        
        // Get client IP
        $ipAddress = $this->getClientIp();
        
        // Get user agent
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        // Get request details
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Get status code
        $statusCode = $data['status_code'] ?? http_response_code();
        
        // Database logging
        if ($this->config['logging']['database_enabled'] ?? true) {
            try {
                $this->logDAO->create(
                    $userId,
                    $data['action'],
                    $data['entity_type'],
                    $data['entity_id'] ?? null,
                    $data['description'],
                    $ipAddress,
                    substr($userAgent, 0, 255),
                    $requestMethod,
                    $requestUri,
                    $statusCode
                );
            } catch (Exception $e) {
                // Fallback to file logging if database fails
                $this->logToFile("[DB LOG FAILED] " . $e->getMessage());
            }
        }
        
        // File logging
        if ($this->config['logging']['file_enabled'] ?? false) {
            $logMessage = sprintf(
                "[%s] %s - User: %s - Action: %s - %s\n",
                date('Y-m-d H:i:s'),
                $ipAddress,
                $userId ?? 'guest',
                $data['action'],
                $data['description']
            );
            
            $this->logToFile($logMessage);
        }
    }
    
    /**
     * Log to file
     */
    private function logToFile($message) {
        $logFile = __DIR__ . '/../../logs/app.log';
        $logDir = dirname($logFile);
        
        // Create logs directory if it doesn't exist
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, $message, FILE_APPEND);
    }
    
    /**
     * Get client IP address
     */
    private function getClientIp() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 
                   'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 
                   'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (isset($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                
                // Handle multiple IPs (take first one)
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                
                // Validate IP
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        
        return 'unknown';
    }
    
    /**
     * Get recent logs
     */
    public function getRecentLogs($limit = 50) {
        return $this->logDAO->getRecent($limit);
    }
    
    /**
     * Get user logs
     */
    public function getUserLogs($userId, $limit = 50) {
        return $this->logDAO->getByUser($userId, $limit);
    }
    
    /**
     * Get failed auth attempts
     */
    public function getFailedAuthAttempts($limit = 50) {
        return $this->logDAO->getFailedAuth($limit);
    }
    
    /**
     * Get system statistics
     */
    public function getSystemStats() {
        return $this->logDAO->getSystemStats();
    }
}