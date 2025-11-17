<?php
namespace App\Services;

require_once __DIR__ . '/BaseService.php';

class VehicleService extends BaseService {
    
    public function getAllVehicles($filters = []) {
        try {
            if (isset($filters['user_id'])) {
                $vehicles = $this->dao->getByUser($filters['user_id']);
            } elseif (isset($filters['type'])) {
                $vehicles = $this->dao->getByType($filters['type']);
            } else {
                $vehicles = $this->dao->getAllWithOwners();
            }
            return $this->success($vehicles);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch vehicles: " . $e->getMessage());
        }
    }
    
    public function getVehicleById($id) {
        try {
            if (!$this->validateInteger($id, 'Vehicle ID', 1)) {
                return $this->error("Invalid vehicle ID");
            }
            $vehicle = $this->dao->getByIdWithOwner($id);
            if (!$vehicle) {
                return $this->error("Vehicle not found");
            }
            return $this->success($vehicle);
        } catch (\Exception $e) {
            return $this->error("Failed to fetch vehicle: " . $e->getMessage());
        }
    }
    
    public function createVehicle($data) {
        try {
            $this->clearErrors();
            $data = $this->sanitizeInput($data);
            
            if (!$this->validateRequired($data, ['user_id', 'plate_number', 'type'])) {
                return $this->error("Validation failed");
            }
            
            if (!$this->validateInteger($data['user_id'], 'User ID', 1)) {
                return $this->error("Validation failed");
            }
            
            // Validate plate number format
            $plateRegex = $this->config['validation']['vehicle']['plate_regex'];
            if (!preg_match($plateRegex, $data['plate_number'])) {
                $this->errors[] = "Invalid plate number format. Use: XX-X-XXX or XXX-X-XXX";
                return $this->error("Validation failed");
            }
            
            // Check if plate number already exists
            if ($this->dao->plateNumberExists($data['plate_number'])) {
                return $this->error("Plate number already registered");
            }
            
            $validTypes = $this->config['validation']['vehicle']['valid_types'];
            if (!$this->validateEnum($data['type'], 'Type', $validTypes)) {
                return $this->error("Validation failed");
            }
            
            $vehicleId = $this->dao->create($data['user_id'], $data['plate_number'], $data['type']);
            
            if ($vehicleId) {
                return $this->success(['id' => $vehicleId], "Vehicle registered successfully");
            } else {
                return $this->error("Failed to register vehicle");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to register vehicle: " . $e->getMessage());
        }
    }
    
    public function updateVehicle($id, $data) {
        try {
            $this->clearErrors();
            
            if (!$this->validateInteger($id, 'Vehicle ID', 1)) {
                return $this->error("Invalid vehicle ID");
            }
            
            $existingVehicle = $this->dao->getById($id);
            if (!$existingVehicle) {
                return $this->error("Vehicle not found");
            }
            
            $data = $this->sanitizeInput($data);
            
            if (isset($data['plate_number'])) {
                $plateRegex = $this->config['validation']['vehicle']['plate_regex'];
                if (!preg_match($plateRegex, $data['plate_number'])) {
                    $this->errors[] = "Invalid plate number format";
                    return $this->error("Validation failed");
                }
                
                if ($this->dao->plateNumberExists($data['plate_number'], $id)) {
                    return $this->error("Plate number already registered");
                }
            }
            
            if (isset($data['type'])) {
                $validTypes = $this->config['validation']['vehicle']['valid_types'];
                if (!$this->validateEnum($data['type'], 'Type', $validTypes)) {
                    return $this->error("Validation failed");
                }
            }
            
            $userId = isset($data['user_id']) ? $data['user_id'] : $existingVehicle['user_id'];
            $plateNumber = isset($data['plate_number']) ? $data['plate_number'] : $existingVehicle['plate_number'];
            $type = isset($data['type']) ? $data['type'] : $existingVehicle['type'];
            
            $success = $this->dao->update($id, $userId, $plateNumber, $type);
            
            if ($success) {
                return $this->success(['id' => $id], "Vehicle updated successfully");
            } else {
                return $this->error("Failed to update vehicle");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to update vehicle: " . $e->getMessage());
        }
    }
    
    public function deleteVehicle($id) {
        try {
            if (!$this->validateInteger($id, 'Vehicle ID', 1)) {
                return $this->error("Invalid vehicle ID");
            }
            
            $vehicle = $this->dao->getById($id);
            if (!$vehicle) {
                return $this->error("Vehicle not found");
            }
            
            $success = $this->dao->delete($id);
            
            if ($success) {
                return $this->success(null, "Vehicle deleted successfully");
            } else {
                return $this->error("Failed to delete vehicle");
            }
        } catch (\Exception $e) {
            return $this->error("Failed to delete vehicle: " . $e->getMessage());
        }
    }
}