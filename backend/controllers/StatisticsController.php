<?php
namespace App\Controllers;

use App\Utils\Response;
use App\DAO\UserDAO;
use App\DAO\ZoneDAO;
use App\DAO\SpotDAO;
use App\DAO\VehicleDAO;
use App\DAO\ReservationDAO;

class StatisticsController {
    private $userDAO;
    private $zoneDAO;
    private $spotDAO;
    private $vehicleDAO;
    private $reservationDAO;

    public function __construct($conn) {
        $this->userDAO = new UserDAO($conn);
        $this->zoneDAO = new ZoneDAO($conn);
        $this->spotDAO = new SpotDAO($conn);
        $this->vehicleDAO = new VehicleDAO($conn);
        $this->reservationDAO = new ReservationDAO($conn);
    }

    public function dashboard() {
        $stats = [
            'total_users' => count($this->userDAO->getAll()),
            'total_zones' => count($this->zoneDAO->getAll()),
            'total_spots' => count($this->spotDAO->getAll()),
            'available_spots' => count(array_filter($this->spotDAO->getAll(), function($s) { return $s['status'] === 'available'; })),
            'total_vehicles' => count($this->vehicleDAO->getAll()),
            'active_reservations' => count(array_filter($this->reservationDAO->getAll(), function($r) { return $r['status'] === 'active'; }))
        ];
        Response::json(['success' => true, 'data' => $stats]);
    }
}
