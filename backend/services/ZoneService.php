<?php
namespace App\Services;

use App\DAO\ZoneDAO;

class ZoneService {
    private $dao;
    private $config;
    public function __construct($conn, $config) {
        $this->dao = new ZoneDAO($conn);
        $this->config = $config;
    }

    public function validate($data) {
        $errors = [];
        if (empty($data['name'])) $errors[] = 'name is required';
        if (empty($data['location'])) $errors[] = 'location is required';
        if (!isset($data['capacity']) || !is_numeric($data['capacity'])) $errors[] = 'capacity is required and must be a number';
        return $errors;
    }

    public function create($data) {
        $errors = $this->validate($data);
        if (!empty($errors)) return ['errors' => $errors];
        $ok = $this->dao->create($data['name'], $data['location'], (int)$data['capacity']);
        return $ok ? ['success' => true] : ['errors' => ['Failed to create zone']];
    }

    public function getAll() { return $this->dao->getAll(); }
    public function getById($id) { return $this->dao->getById($id); }

    public function update($id, $data) {
        $existing = $this->dao->getById($id);
        if (!$existing) return ['errors' => ['Zone not found']];
        $name = $data['name'] ?? $existing['name'];
        $location = $data['location'] ?? $existing['location'];
        $capacity = $data['capacity'] ?? $existing['capacity'];
        $ok = $this->dao->update($id, $name, $location, (int)$capacity);
        return $ok ? ['success' => true] : ['errors' => ['Failed to update zone']];
    }

    public function delete($id) {
        $existing = $this->dao->getById($id);
        if (!$existing) return ['errors' => ['Zone not found']];
        $ok = $this->dao->delete($id);
        return $ok ? ['success' => true] : ['errors' => ['Failed to delete zone']];
    }
}
