<?php
// Zone model
class Zone {
    public $id;
    public $name;
    public $location;
    public $capacity;
    public $created_at;
    public $updated_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->location = $data['location'] ?? '';
        $this->capacity = $data['capacity'] ?? 0;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }
}
