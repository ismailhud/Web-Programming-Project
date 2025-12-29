<?php
// Application configuration
return [
    'app' => [
        'timezone' => 'Europe/Sarajevo',
        'name' => 'Burch Parking System',
    ],
    'db' => [
    'host' => 'sql309.infinityfree.com',
    'port' => 3306,  
    'user' => 'if0_40782169',
    'password' => 'V9AoccPmO3Ldkuy',
    'dbname' => 'if0_40782169_burch_parking',
    ],
    'validation' => [
        'user' => [
            'name_min_length' => 2,
            'name_max_length' => 100,
            'password_min_length' => 6,
            'valid_roles' => ['student', 'staff', 'admin'],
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
    'jwt' => [
        'secret' => 'your-secret-key-change-this-in-production-12345',
        'expiry' => 86400, // 24 hours
    ],
];