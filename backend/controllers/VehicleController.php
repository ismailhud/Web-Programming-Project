<?php
namespace App\Controllers;

use App\Services\VehicleService;
use App\Utils\Response;

// VehicleController: handles vehicle endpoints
class VehicleController {
    private $service;

    public function __construct($conn, $config) {
        $this->service = new VehicleService($conn, $config);
    }

    // GET /vehicles
    public function getAll($filters = []) {
        $result = $this->service->getAllVehicles($filters);
        Response::json($result);
    }

    // GET /vehicles/{id}
    public function getById($id) {
        $result = $this->service->getVehicleById($id);
        Response::json($result);
    }

    // POST /vehicles
    public function create($data) {
        $result = $this->service->createVehicle($data);
        Response::json($result);
    }

    // PUT /vehicles/{id}
    public function update($id, $data) {
        $result = $this->service->updateVehicle($id, $data);
        Response::json($result);
    }

    // DELETE /vehicles/{id}
    public function delete($id) {
        $result = $this->service->deleteVehicle($id);
        Response::json($result);
    }
}
