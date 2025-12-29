<?php
// Reservation model
class Reservation {
    public $id;
    public $user_id;
    public $spot_id;
    public $vehicle_id;
    public $start_time;
    public $end_time;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->spot_id = $data['spot_id'] ?? null;
        $this->vehicle_id = $data['vehicle_id'] ?? null;
        $this->start_time = $data['start_time'] ?? null;
        $this->end_time = $data['end_time'] ?? null;
        $this->status = $data['status'] ?? 'pending';
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }
}
