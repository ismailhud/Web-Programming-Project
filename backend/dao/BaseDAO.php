<?php
// BaseDAO with common methods (optional)
class BaseDAO {
    protected $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    // Common DAO methods can be added here
}
