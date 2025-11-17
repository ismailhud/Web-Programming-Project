# Burch University Parking Management System - Milestone 2

## Project Overview
This is the backend implementation for the Burch University Parking Management System, featuring a complete DAO (Data Access Object) layer with full CRUD operations for managing parking facilities.

## Database Schema

### Entities (5 Tables)

1. **Users** - System users (students, staff, admin)
2. **Zones** - Parking zones on campus
3. **Spots** - Individual parking spots within zones
4. **Vehicles** - Registered vehicles
5. **Reservations** - Parking reservations

### Entity Relationships
- Users → Vehicles (One-to-Many)
- Users → Reservations (One-to-Many)
- Zones → Spots (One-to-Many)
- Spots → Reservations (One-to-Many)
- Vehicles → Reservations (One-to-Many)

## Files Included

### Database Files
- `burch_parking_schema.sql` - Complete database schema with sample data
- `db.php` - Database connection configuration

### DAO Classes (All with Full CRUD)
- `UserDAO.php` - User management operations
- `ZoneDAO.php` - Parking zone operations
- `SpotDAO.php` - Parking spot operations
- `VehicleDAO.php` - Vehicle registration operations
- `ReservationDAO.php` - Reservation management operations

## Installation Instructions

### 1. Database Setup

```bash
# Import the database schema
mysql -u root -p < burch_parking_schema.sql
```

Or using phpMyAdmin:
1. Open phpMyAdmin
2. Create a new database named `burch_parking`
3. Import the `burch_parking_schema.sql` file

### 2. Configure Database Connection

Edit `db.php` with your database credentials:

```php
$host = 'localhost';
$user = 'root';          // Your MySQL username
$password = '';          // Your MySQL password
$dbname = 'burch_parking';
```

### 3. File Structure

```
project/
├── dao/
│   ├── db.php
│   ├── UserDAO.php
│   ├── ZoneDAO.php
│   ├── SpotDAO.php
│   ├── VehicleDAO.php
│   └── ReservationDAO.php
└── burch_parking_schema.sql
```

## CRUD Operations Documentation

### UserDAO

#### CREATE
```php
require_once 'db.php';
require_once 'UserDAO.php';

$userDAO = new UserDAO($conn);

// Create a new user
$password = password_hash('password123', PASSWORD_DEFAULT);
$userId = $userDAO->create('John Doe', 'john@ibu.edu.ba', $password, 'student');
```

#### READ
```php
// Get user by ID
$user = $userDAO->getById(1);

// Get user by email
$user = $userDAO->getByEmail('john@ibu.edu.ba');

// Get all users
$users = $userDAO->getAll();

// Get users by role
$students = $userDAO->getByRole('student');

// Check if email exists
$exists = $userDAO->emailExists('john@ibu.edu.ba');
```

#### UPDATE
```php
// Update user with password
$success = $userDAO->update(1, 'John Smith', 'john@ibu.edu.ba', $newPassword, 'staff');

// Update user without changing password
$success = $userDAO->updateWithoutPassword(1, 'John Smith', 'john@ibu.edu.ba', 'staff');
```

#### DELETE
```php
// Delete user
$success = $userDAO->delete(1);

// Count total users
$totalUsers = $userDAO->count();
```

### ZoneDAO

#### CREATE
```php
require_once 'ZoneDAO.php';

$zoneDAO = new ZoneDAO($conn);

// Create a new zone
$zoneId = $zoneDAO->create('Zone A', 'Main Campus - Building A', 50);
```

#### READ
```php
// Get zone by ID
$zone = $zoneDAO->getById(1);

// Get all zones
$zones = $zoneDAO->getAll();

// Get zone with statistics
$zoneStats = $zoneDAO->getWithStats(1);

// Get all zones with statistics
$allZonesStats = $zoneDAO->getAllWithStats();

// Get zones with available spots
$availableZones = $zoneDAO->getZonesWithAvailableSpots();
```

#### UPDATE
```php
// Update zone
$success = $zoneDAO->update(1, 'Zone A', 'Main Campus - Building A', 60);
```

#### DELETE
```php
// Delete zone
$success = $zoneDAO->delete(1);

// Count total zones
$totalZones = $zoneDAO->count();
```

### SpotDAO

#### CREATE
```php
require_once 'SpotDAO.php';

$spotDAO = new SpotDAO($conn);

// Create a new parking spot
$spotId = $spotDAO->create(1, 'A-001', 'available');
```

#### READ
```php
// Get spot by ID
$spot = $spotDAO->getById(1);

// Get spot with zone information
$spotWithZone = $spotDAO->getByIdWithZone(1);

// Get all spots
$spots = $spotDAO->getAll();

// Get all spots with zone information
$spotsWithZones = $spotDAO->getAllWithZone();

// Get spots by zone
$zoneSpots = $spotDAO->getByZone(1);

// Get spots by status
$availableSpots = $spotDAO->getByStatus('available');

// Get available spots in a zone
$availableInZone = $spotDAO->getAvailableByZone(1);

// Check if spot number exists
$exists = $spotDAO->spotNumberExists(1, 'A-001');
```

#### UPDATE
```php
// Update spot
$success = $spotDAO->update(1, 1, 'A-001', 'occupied');

// Update only spot status
$success = $spotDAO->updateStatus(1, 'maintenance');
```

#### DELETE
```php
// Delete spot
$success = $spotDAO->delete(1);

// Count spots by status
$occupiedCount = $spotDAO->countByStatus('occupied');
```

### VehicleDAO

#### CREATE
```php
require_once 'VehicleDAO.php';

$vehicleDAO = new VehicleDAO($conn);

// Register a new vehicle
$vehicleId = $vehicleDAO->create(1, 'A12-B-345', 'car');
```

#### READ
```php
// Get vehicle by ID
$vehicle = $vehicleDAO->getById(1);

// Get vehicle with owner information
$vehicleWithOwner = $vehicleDAO->getByIdWithOwner(1);

// Get vehicle by plate number
$vehicle = $vehicleDAO->getByPlateNumber('A12-B-345');

// Get all vehicles
$vehicles = $vehicleDAO->getAll();

// Get all vehicles with owners
$vehiclesWithOwners = $vehicleDAO->getAllWithOwners();

// Get vehicles by user
$userVehicles = $vehicleDAO->getByUser(1);

// Get vehicles by type
$cars = $vehicleDAO->getByType('car');

// Check if plate number exists
$exists = $vehicleDAO->plateNumberExists('A12-B-345');

// Check if vehicle belongs to user
$belongs = $vehicleDAO->belongsToUser(1, 1);
```

#### UPDATE
```php
// Update vehicle
$success = $vehicleDAO->update(1, 1, 'A12-B-345', 'motorcycle');

// Update only plate number
$success = $vehicleDAO->updatePlateNumber(1, 'A12-B-999');
```

#### DELETE
```php
// Delete vehicle
$success = $vehicleDAO->delete(1);

// Count vehicles by user
$userVehicleCount = $vehicleDAO->countByUser(1);
```

### ReservationDAO

#### CREATE
```php
require_once 'ReservationDAO.php';

$reservationDAO = new ReservationDAO($conn);

// Create a new reservation
$reservationId = $reservationDAO->create(
    1,                              // user_id
    5,                              // spot_id
    2,                              // vehicle_id
    '2024-11-20 08:00:00',         // start_time
    '2024-11-20 17:00:00',         // end_time
    'pending'                       // status
);
```

#### READ
```php
// Get reservation by ID
$reservation = $reservationDAO->getById(1);

// Get reservation with full details
$reservationDetails = $reservationDAO->getByIdWithDetails(1);

// Get all reservations
$reservations = $reservationDAO->getAll();

// Get all reservations with details
$reservationsWithDetails = $reservationDAO->getAllWithDetails();

// Get reservations by user
$userReservations = $reservationDAO->getByUser(1);

// Get reservations by status
$activeReservations = $reservationDAO->getByStatus('active');

// Get active reservations for a spot
$spotReservations = $reservationDAO->getActiveBySpot(5);

// Get reservations within date range
$dateRangeReservations = $reservationDAO->getByDateRange('2024-11-01', '2024-11-30');

// Get upcoming reservations
$upcoming = $reservationDAO->getUpcoming(10);

// Check for overlapping reservations
$hasOverlap = $reservationDAO->hasOverlappingReservations(
    5,                              // spot_id
    '2024-11-20 08:00:00',         // start_time
    '2024-11-20 17:00:00'          // end_time
);
```

#### UPDATE
```php
// Update reservation
$success = $reservationDAO->update(
    1,                              // reservation_id
    1,                              // user_id
    5,                              // spot_id
    2,                              // vehicle_id
    '2024-11-20 08:00:00',         // start_time
    '2024-11-20 18:00:00',         // end_time
    'active'                        // status
);

// Update only status
$success = $reservationDAO->updateStatus(1, 'completed');
```

#### DELETE
```php
// Delete reservation
$success = $reservationDAO->delete(1);

// Count reservations by status
$activeCount = $reservationDAO->countByStatus('active');

// Count active reservations for user
$userActiveCount = $reservationDAO->countActiveByUser(1);
```

## Complete Usage Example

```php
<?php
// Include database and DAO files
require_once 'db.php';
require_once 'UserDAO.php';
require_once 'ZoneDAO.php';
require_once 'SpotDAO.php';
require_once 'VehicleDAO.php';
require_once 'ReservationDAO.php';

// Initialize DAOs
$userDAO = new UserDAO($conn);
$zoneDAO = new ZoneDAO($conn);
$spotDAO = new SpotDAO($conn);
$vehicleDAO = new VehicleDAO($conn);
$reservationDAO = new ReservationDAO($conn);

// Example: Create a new user and make a reservation
try {
    // 1. Create user
    $password = password_hash('secure_password', PASSWORD_DEFAULT);
    $userId = $userDAO->create('Alice Johnson', 'alice@ibu.edu.ba', $password, 'student');
    
    // 2. Register vehicle
    $vehicleId = $vehicleDAO->create($userId, 'M99-X-777', 'car');
    
    // 3. Find available spot in Zone A
    $availableSpots = $spotDAO->getAvailableByZone(1);
    
    if (!empty($availableSpots)) {
        $spotId = $availableSpots[0]['id'];
        
        // 4. Check for overlapping reservations
        $startTime = '2024-11-20 09:00:00';
        $endTime = '2024-11-20 17:00:00';
        
        $hasOverlap = $reservationDAO->hasOverlappingReservations($spotId, $startTime, $endTime);
        
        if (!$hasOverlap) {
            // 5. Create reservation
            $reservationId = $reservationDAO->create(
                $userId,
                $spotId,
                $vehicleId,
                $startTime,
                $endTime,
                'pending'
            );
            
            // 6. Update spot status
            $spotDAO->updateStatus($spotId, 'reserved');
            
            echo "Reservation created successfully! ID: " . $reservationId;
        } else {
            echo "Time slot is not available.";
        }
    } else {
        echo "No available spots in this zone.";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Close database connection
$conn->close();
?>
```

## Sample Data

The database includes sample data:
- 5 Users (1 admin, 2 students, 2 staff)
- 5 Parking Zones
- 18 Parking Spots
- 5 Registered Vehicles
- 5 Sample Reservations

## Database Statistics Queries

All included in the schema file as commented examples:
- Available spots per zone
- Active reservations with details
- User vehicles
- Zone occupancy statistics

## Testing the Implementation

### Test User CRUD
```php
$userDAO = new UserDAO($conn);

// Create
$id = $userDAO->create('Test User', 'test@ibu.edu.ba', 'hash', 'student');

// Read
$user = $userDAO->getById($id);
print_r($user);

// Update
$userDAO->updateWithoutPassword($id, 'Test User Updated', 'test@ibu.edu.ba', 'staff');

// Delete
$userDAO->delete($id);
```

## Error Handling

All DAO methods return:
- `int|false` for CREATE operations (returns inserted ID or false)
- `array|null` for single READ operations (returns data or null)
- `array` for multiple READ operations (returns empty array if no results)
- `bool` for UPDATE and DELETE operations (returns true/false)

## Security Considerations

1. **Passwords**: Always hash passwords using `password_hash()` before storing
2. **SQL Injection**: All queries use prepared statements with parameter binding
3. **Validation**: Implement validation in your application layer
4. **Foreign Keys**: Database enforces referential integrity with CASCADE operations

## Requirements Met ✓

### 1. Database Creation (1pt)
- ✓ Relational database schema with 5 entities
- ✓ Proper relationships and constraints
- ✓ Indexes for performance
- ✓ Sample data included

### 2. DAO Layer (4pts)
- ✓ Complete DAO implementation for all 5 entities
- ✓ Full CRUD functionality:
  - ✓ **CREATE** (POST) - Insert operations
  - ✓ **READ** (GET) - Select operations with various filters
  - ✓ **UPDATE** (PUT/PATCH) - Modify operations
  - ✓ **DELETE** (DELETE) - Remove operations

## Additional Features

Beyond the basic requirements, the implementation includes:
- Advanced querying methods (with joins, filters, statistics)
- Relationship-aware operations
- Validation helpers (exists checks, overlap detection)
- Optimized database with indexes
- Comprehensive error handling
- Well-documented code with PHPDoc comments

## Author

Submitted for: Milestone 2 - Backend Setup and CRUD Operations  
Deadline: November 17, 2025
Course: Web Engineering / Software Engineering

## License

Educational project for Burch University