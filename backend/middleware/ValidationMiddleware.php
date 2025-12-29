<?php

/**
 * ValidationMiddleware - Handle request validation and sanitization
 */
class ValidationMiddleware {
    
    /**
     * Validate JSON request body
     */
    public function validateJson() {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') === false) {
            $this->badRequest("Content-Type must be application/json");
            return false;
        }
        
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->badRequest("Invalid JSON: " . json_last_error_msg());
            return false;
        }
        
        return $data;
    }
    
    /**
     * Validate required fields
     */
    public function validateRequired($data, $requiredFields) {
        $missing = [];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            $this->badRequest("Missing required fields: " . implode(', ', $missing));
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate email format
     */
    public function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->badRequest("Invalid email format");
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate integer
     */
    public function validateInteger($value, $fieldName = 'value') {
        if (!is_numeric($value) || intval($value) != $value) {
            $this->badRequest("$fieldName must be an integer");
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate positive integer
     */
    public function validatePositiveInteger($value, $fieldName = 'value') {
        if (!$this->validateInteger($value, $fieldName)) {
            return false;
        }
        
        if (intval($value) <= 0) {
            $this->badRequest("$fieldName must be positive");
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate enum value
     */
    public function validateEnum($value, $allowedValues, $fieldName = 'value') {
        if (!in_array($value, $allowedValues)) {
            $this->badRequest("$fieldName must be one of: " . implode(', ', $allowedValues));
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate date format (Y-m-d)
     */
    public function validateDate($date, $fieldName = 'date') {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        
        if (!$d || $d->format('Y-m-d') !== $date) {
            $this->badRequest("$fieldName must be in format YYYY-MM-DD");
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate datetime format (Y-m-d H:i:s)
     */
    public function validateDateTime($datetime, $fieldName = 'datetime') {
        $d = \DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
        
        if (!$d || $d->format('Y-m-d H:i:s') !== $datetime) {
            $this->badRequest("$fieldName must be in format YYYY-MM-DD HH:MM:SS");
            return false;
        }
        
        return true;
    }
    
    /**
     * Sanitize string input
     */
    public function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        
        if (is_string($data)) {
            return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }
    
    /**
     * Validate string length
     */
    public function validateLength($value, $min, $max, $fieldName = 'value') {
        $length = strlen($value);
        
        if ($length < $min || $length > $max) {
            $this->badRequest("$fieldName must be between $min and $max characters");
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate pagination parameters
     */
    public function validatePagination($page, $limit) {
        if ($page !== null && (!is_numeric($page) || intval($page) < 1)) {
            $this->badRequest("Page must be a positive integer");
            return false;
        }
        
        if ($limit !== null && (!is_numeric($limit) || intval($limit) < 1 || intval($limit) > 100)) {
            $this->badRequest("Limit must be between 1 and 100");
            return false;
        }
        
        return true;
    }
    
    /**
     * Send 400 Bad Request response
     */
    private function badRequest($message = "Bad Request") {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $message
        ]);
        exit;
    }
}