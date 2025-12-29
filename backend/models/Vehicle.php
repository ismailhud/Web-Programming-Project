<?php
// Vehicle model
class Vehicle {
    public $id;
    public $user_id;
    public $plate_number;
    public $type;
    public $created_at;
    public $updated_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->plate_number = $data['plate_number'] ?? '';
        $this->type = $data['type'] ?? 'car';
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }
}
