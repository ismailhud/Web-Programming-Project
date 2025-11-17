<?php
namespace App\Controllers;

use App\Services\SpotService;
use App\Utils\Response;

// SpotController: handles spot endpoints
class SpotController {
    private $service;

    public function __construct($conn, $config) {
        $this->service = new SpotService($conn, $config);
    }

    // GET /spots
    public function getAll($filters = []) {
        $result = $this->service->getAllSpots($filters);
        if ($result === null) {
            Response::json(['success' => false, 'error' => 'No spots found']);
        } else {
            Response::json($result);
        }
    }

    // GET /spots/{id}
    public function getById($id) {
        $result = $this->service->getSpotById($id);
        Response::json($result);
    }

    // POST /spots
    public function create($data) {
        $result = $this->service->createSpot($data);
        Response::json($result);
    }

    // PUT /spots/{id}
    public function update($id, $data) {
        $result = $this->service->updateSpot($id, $data);
        Response::json($result);
    }

    // DELETE /spots/{id}
    public function delete($id) {
        $result = $this->service->deleteSpot($id);
        Response::json($result);
    }
}
