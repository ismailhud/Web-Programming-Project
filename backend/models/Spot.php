<?php
// Spot model
class Spot {
    public $id;
    public $zone_id;
    public $spot_number;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->zone_id = $data['zone_id'] ?? null;
        $this->spot_number = $data['spot_number'] ?? '';
        $this->status = $data['status'] ?? 'available';
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }
}
