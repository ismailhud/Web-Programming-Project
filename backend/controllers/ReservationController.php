<?php
namespace App\Controllers;

use App\Services\ReservationService;
use App\Utils\Response;

// ReservationController: handles reservation endpoints
class ReservationController {
    private $service;

    public function __construct($conn, $config) {
        $this->service = new ReservationService($conn, $config);
    }

    // GET /reservations
    public function getAll($filters = []) {
        $result = $this->service->getAllReservations($filters);
        Response::json($result);
    }

    // GET /reservations/{id}
    public function getById($id) {
        $result = $this->service->getReservationById($id);
        Response::json($result);
    }

    // POST /reservations
    public function create($data) {
        $result = $this->service->createReservation($data);
        Response::json($result);
    }

    // PUT /reservations/{id}
    public function update($id, $data) {
        $result = $this->service->updateReservation($id, $data);
        Response::json($result);
    }

    // DELETE /reservations/{id}
    public function delete($id) {
        $result = $this->service->deleteReservation($id);
        Response::json($result);
    }
}
