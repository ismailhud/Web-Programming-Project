<?php
// Application configuration
return [
    'app' => [
        'timezone' => 'Europe/Sarajevo',
        'name' => 'Burch Parking System',
    ],
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'password' => '',
        'dbname' => 'burch_parking',
    ],
    'validation' => [
        'user' => [
            'roles' => ['student', 'staff', 'admin'],
        ],
        'spot' => [
            'valid_statuses' => ['available', 'occupied', 'reserved', 'maintenance'],
        ],
        'vehicle' => [
            'valid_types' => ['car', 'motorcycle', 'bicycle', 'other'],
            'plate_regex' => '/^[A-Z]{2,3}-[A-Z]-[0-9]{3,4}$/',
        ],
        'reservation' => [
            'valid_statuses' => ['pending', 'confirmed', 'cancelled'],
        ],
    ],
];
