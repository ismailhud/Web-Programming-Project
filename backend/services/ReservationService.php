<?php
namespace App\Services;

require_once __DIR__ . '/BaseService.php';

class ReservationService extends BaseService {
    
    public function getAllReservations($filters = []) {
        try {
            if (isset($filters['user_id'])) {
                $reservations = $this->dao->getByUser($filters['user_id']);
            } elseif (isset($filters['status'])) {
                $reservations = $this->dao->getByStatus($filters['status']);
            } elseif (isset($filters['start_date'])) {
                $endDate = isset($filters['end_date']) ? $filters['end_date'] : $filters['start_date'];
                $reservations = $this->dao->getByDateRange($filters['start_date'], $endDate);
            } else {
                $reservations = $this->dao->getAllWithDetails();
            }
            return $this->success($reservations);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch reservations: " . $e->getMessage());
        }
    }
    
    public function getReservationById($id) {
        try {
            if (!$this->validateInteger($id, 'Reservation ID', 1)) {
                return $this->error("Invalid reservation ID");
            }
            $reservation = $this->dao->getByIdWithDetails($id);
            if (!$reservation) {
                return $this->error("Reservation not found");
            }
            return $this->success($reservation);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch reservation: " . $e->getMessage());
        }
    }
    
    public function createReservation($data) {
        try {
            $this->clearErrors();
            $data = $this->sanitizeInput($data);
            
            if (!$this->validateRequired($data, ['user_id', 'spot_id', 'vehicle_id', 'start_time', 'end_time'])) {
                return $this->error("Validation failed");
            }
            
            // Validate IDs
            if (!$this->validateInteger($data['user_id'], 'User ID', 1)) {
                return $this->error("Validation failed");
            }
            if (!$this->validateInteger($data['spot_id'], 'Spot ID', 1)) {
                return $this->error("Validation failed");
            }
            if (!$this->validateInteger($data['vehicle_id'], 'Vehicle ID', 1)) {
                return $this->error("Validation failed");
            }
            
            // Validate datetime formats
            if (!$this->validateDateTime($data['start_time'], 'Start time')) {
                return $this->error("Validation failed");
            }
            if (!$this->validateDateTime($data['end_time'], 'End time')) {
                return $this->error("Validation failed");
            }
            
            // Validate future dates
            if (!$this->validateFutureDate($data['start_time'], 'Start time')) {
                return $this->error("Validation failed");
            }
            
            // Validate end time is after start time
            if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
                $this->errors[] = "End time must be after start time";
                return $this->error("Validation failed");
            }
            
            // Check for overlapping reservations
            if ($this->dao->hasOverlappingReservations($data['spot_id'], $data['start_time'], $data['end_time'])) {
                return $this->error("Spot is already reserved for this time period");
            }
            
            $status = isset($data['status']) ? $data['status'] : 'pending';
            
            $reservationId = $this->dao->create(
                $data['user_id'],
                $data['spot_id'],
                $data['vehicle_id'],
                $data['start_time'],
                $data['end_time'],
                $status
            );
            
            if ($reservationId) {
                return $this->success(['id' => $reservationId], "Reservation created successfully");
            } else {
                return $this->error("Failed to create reservation");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to create reservation: " . $e->getMessage());
        }
    }
    
    public function updateReservation($id, $data) {
        try {
            $this->clearErrors();
            
            if (!$this->validateInteger($id, 'Reservation ID', 1)) {
                return $this->error("Invalid reservation ID");
            }
            
            $existingReservation = $this->dao->getById($id);
            if (!$existingReservation) {
                return $this->error("Reservation not found");
            }
            
            $data = $this->sanitizeInput($data);
            
            // If updating times, validate and check for conflicts
            if (isset($data['start_time']) || isset($data['end_time'])) {
                $startTime = isset($data['start_time']) ? $data['start_time'] : $existingReservation['start_time'];
                $endTime = isset($data['end_time']) ? $data['end_time'] : $existingReservation['end_time'];
                $spotId = isset($data['spot_id']) ? $data['spot_id'] : $existingReservation['spot_id'];
                
                if ($this->dao->hasOverlappingReservations($spotId, $startTime, $endTime, $id)) {
                    return $this->error("Spot is already reserved for this time period");
                }
            }
            
            $userId = isset($data['user_id']) ? $data['user_id'] : $existingReservation['user_id'];
            $spotId = isset($data['spot_id']) ? $data['spot_id'] : $existingReservation['spot_id'];
            $vehicleId = isset($data['vehicle_id']) ? $data['vehicle_id'] : $existingReservation['vehicle_id'];
            $startTime = isset($data['start_time']) ? $data['start_time'] : $existingReservation['start_time'];
            $endTime = isset($data['end_time']) ? $data['end_time'] : $existingReservation['end_time'];
            $status = isset($data['status']) ? $data['status'] : $existingReservation['status'];
            
            $success = $this->dao->update($id, $userId, $spotId, $vehicleId, $startTime, $endTime, $status);
            
            if ($success) {
                return $this->success(['id' => $id], "Reservation updated successfully");
            } else {
                return $this->error("Failed to update reservation");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to update reservation: " . $e->getMessage());
        }
    }
    
    public function deleteReservation($id) {
        try {
            if (!$this->validateInteger($id, 'Reservation ID', 1)) {
                return $this->error("Invalid reservation ID");
            }
            
            $reservation = $this->dao->getById($id);
            if (!$reservation) {
                return $this->error("Reservation not found");
            }
            
            // Option: Update status to 'cancelled' instead of deleting
            // $success = $this->dao->updateStatus($id, 'cancelled');
            
            $success = $this->dao->delete($id);
            
            if ($success) {
                return $this->success(null, "Reservation cancelled successfully");
            } else {
                return $this->error("Failed to cancel reservation");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to cancel reservation: " . $e->getMessage());
        }
    }
}