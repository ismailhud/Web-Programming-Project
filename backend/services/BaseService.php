<?php
namespace App\Services;

/**
 * BaseService - Base class for all service classes
 * Provides common functionality like validation and error handling
 */
abstract class BaseService {
    protected $dao;
    protected $config;
    protected $errors = [];
    
    public function __construct($dao, $config) {
        $this->dao = $dao;
        $this->config = $config;
    }
    
    /**
     * Validate required fields
     */
    protected function validateRequired($data, $requiredFields) {
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '') {
                $this->errors[] = "Field '$field' is required";
            }
        }
        return empty($this->errors);
    }
    
    /**
     * Validate email format
     */
    protected function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "Invalid email format";
            return false;
        }
        return true;
    }
    
    /**
     * Validate string length
     */
    protected function validateLength($value, $field, $min, $max) {
        $length = strlen($value);
        if ($length < $min) {
            $this->errors[] = "$field must be at least $min characters";
            return false;
        }
        if ($length > $max) {
            $this->errors[] = "$field must not exceed $max characters";
            return false;
        }
        return true;
    }
    
    /**
     * Validate value is in allowed list
     */
    protected function validateEnum($value, $field, $allowedValues) {
        if (!in_array($value, $allowedValues)) {
            $allowed = implode(', ', $allowedValues);
            $this->errors[] = "$field must be one of: $allowed";
            return false;
        }
        return true;
    }
    
    /**
     * Validate integer value
     */
    protected function validateInteger($value, $field, $min = null, $max = null) {
        if (!is_numeric($value) || (int)$value != $value) {
            $this->errors[] = "$field must be an integer";
            return false;
        }
        
        if ($min !== null && $value < $min) {
            $this->errors[] = "$field must be at least $min";
            return false;
        }
        
        if ($max !== null && $value > $max) {
            $this->errors[] = "$field must not exceed $max";
            return false;
        }
        
        return true;
    }
    
    /**
     * Validate datetime format
     */
    protected function validateDateTime($datetime, $field) {
        $d = \DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
        if (!$d || $d->format('Y-m-d H:i:s') !== $datetime) {
            $this->errors[] = "$field must be in format: YYYY-MM-DD HH:MM:SS";
            return false;
        }
        return true;
    }
    
    /**
     * Validate date is in future
     */
    protected function validateFutureDate($datetime, $field) {
        $date = new \DateTime($datetime);
        $now = new \DateTime();
        
        if ($date <= $now) {
            $this->errors[] = "$field must be in the future";
            return false;
        }
        return true;
    }
    
    /**
     * Get validation errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Clear validation errors
     */
    protected function clearErrors() {
        $this->errors = [];
    }
    
    /**
     * Format success response
     */
    protected function success($data = null, $message = 'Operation successful') {
        return [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
    }
    
    /**
     * Format error response
     */
    protected function error($message, $errors = null) {
        return [
            'success' => false,
            'error' => $message,
            'details' => $errors ?? $this->errors
        ];
    }
    
    /**
     * Sanitize input data
     */
    protected function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
}