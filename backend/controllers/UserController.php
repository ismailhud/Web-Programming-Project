<?php
namespace App\Controllers;

use App\Services\UserService;
use App\Utils\Response;

// UserController: handles user endpoints
class UserController {
    private $service;

    public function __construct($conn, $config) {
        $this->service = new UserService($conn, $config);
    }

    // GET /users
    public function getAll($filters = []) {
        $result = $this->service->getAllUsers($filters);
        Response::json($result);
    }

    // GET /users/{id}
    public function getById($id) {
        $result = $this->service->getUserById($id);
        Response::json($result);
    }

    // POST /users
    public function create($data) {
        $result = $this->service->createUser($data);
        Response::json($result);
    }

    // PUT /users/{id}
    public function update($id, $data) {
        $result = $this->service->updateUser($id, $data);
        Response::json($result);
    }

    // DELETE /users/{id}
    public function delete($id) {
        $result = $this->service->deleteUser($id);
        Response::json($result);
    }
}
