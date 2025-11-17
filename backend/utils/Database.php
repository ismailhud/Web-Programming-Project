<?php
namespace App\Utils;
// Database singleton
class Database {
    private static $instance = null;
    public static function getInstance() {
        if (self::$instance === null) {
            $cfg = require __DIR__ . '/../config/database.php';
            self::$instance = new \mysqli(
                $cfg['host'],
                $cfg['user'],
                $cfg['password'],
                $cfg['dbname']
            );
        }
        return self::$instance;
    }
}
