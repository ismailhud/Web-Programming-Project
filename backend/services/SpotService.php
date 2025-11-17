<?php
namespace App\Services;

require_once __DIR__ . '/BaseService.php';

class SpotService extends BaseService {
    
    public function getAllSpots($filters = []) {
        try {
            if (isset($filters['zone_id'])) {
                $spots = $this->dao->getByZone($filters['zone_id']);
            } elseif (isset($filters['status'])) {
                $spots = $this->dao->getByStatus($filters['status']);
            } else {
                $spots = $this->dao->getAllWithZone();
            }
            return $this->success($spots);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch spots: " . $e->getMessage());
        }
    }
    
    public function getSpotById($id) {
        try {
            if (!$this->validateInteger($id, 'Spot ID', 1)) {
                return $this->error("Invalid spot ID");
            }
            $spot = $this->dao->getByIdWithZone($id);
            if (!$spot) {
                return $this->error("Spot not found");
            }
            return $this->success($spot);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch spot: " . $e->getMessage());
        }
    }
    
    public function createSpot($data) {
        try {
            $this->clearErrors();
            $data = $this->sanitizeInput($data);
            
            if (!$this->validateRequired($data, ['zone_id', 'spot_number'])) {
                return $this->error("Validation failed");
            }
            
            if (!$this->validateInteger($data['zone_id'], 'Zone ID', 1)) {
                return $this->error("Validation failed");
            }
            
            // Check if spot number already exists in zone
            // You can add this check if spotNumberExists method exists in DAO
            
            $status = isset($data['status']) ? $data['status'] : 'available';
            $validStatuses = $this->config['validation']['spot']['valid_statuses'];
            if (!$this->validateEnum($status, 'Status', $validStatuses)) {
                return $this->error("Validation failed");
            }
            
            $spotId = $this->dao->create($data['zone_id'], $data['spot_number'], $status);
            
            if ($spotId) {
                return $this->success(['id' => $spotId], "Spot created successfully");
            } else {
                return $this->error("Failed to create spot");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to create spot: " . $e->getMessage());
        }
    }
    
    public function updateSpot($id, $data) {
        try {
            $this->clearErrors();
            
            if (!$this->validateInteger($id, 'Spot ID', 1)) {
                return $this->error("Invalid spot ID");
            }
            
            $existingSpot = $this->dao->getById($id);
            if (!$existingSpot) {
                return $this->error("Spot not found");
            }
            
            $data = $this->sanitizeInput($data);
            
            if (isset($data['status'])) {
                $validStatuses = $this->config['validation']['spot']['valid_statuses'];
                if (!$this->validateEnum($data['status'], 'Status', $validStatuses)) {
                    return $this->error("Validation failed");
                }
            }
            
            $zoneId = isset($data['zone_id']) ? $data['zone_id'] : $existingSpot['zone_id'];
            $spotNumber = isset($data['spot_number']) ? $data['spot_number'] : $existingSpot['spot_number'];
            $status = isset($data['status']) ? $data['status'] : $existingSpot['status'];
            
            $success = $this->dao->update($id, $zoneId, $spotNumber, $status);
            
            if ($success) {
                return $this->success(['id' => $id], "Spot updated successfully");
            } else {
                return $this->error("Failed to update spot");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to update spot: " . $e->getMessage());
        }
    }
    
    public function deleteSpot($id) {
        try {
            if (!$this->validateInteger($id, 'Spot ID', 1)) {
                return $this->error("Invalid spot ID");
            }
            
            $spot = $this->dao->getById($id);
            if (!$spot) {
                return $this->error("Spot not found");
            }
            
            $success = $this->dao->delete($id);
            
            if ($success) {
                return $this->success(null, "Spot deleted successfully");
            } else {
                return $this->error("Failed to delete spot");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to delete spot: " . $e->getMessage());
        }
    }
}