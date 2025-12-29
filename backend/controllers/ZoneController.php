<?php
namespace App\Controllers;

use App\Services\ZoneService;
use App\Utils\Response;

// ZoneController: handles zone endpoints
class ZoneController {
    private $service;

    public function __construct($conn, $config) {
        $this->service = new ZoneService($conn, $config);
    }

    // GET /zones
    public function getAll() {
        $result = $this->service->getAll();
        Response::json($result);
    }

    // GET /zones/{id}
    public function getById($id) {
        $result = $this->service->getById($id);
        Response::json($result);
    }

    // POST /zones
    public function create($data) {
        $result = $this->service->create($data);
        Response::json($result);
    }

    // PUT /zones/{id}
    public function update($id, $data) {
        $result = $this->service->update($id, $data);
        Response::json($result);
    }

    // DELETE /zones/{id}
    public function delete($id) {
        $result = $this->service->delete($id);
        Response::json($result);
    }
}
