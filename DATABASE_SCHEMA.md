# Campus Parking Management System - Database Schema

## Overview
This is a simplified campus parking management system with user registration, parking area management, and reservation functionality.

## Database Entities

### 1. Users
Stores user information for the parking system.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| user_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| first_name | VARCHAR(50) | NOT NULL | User's first name |
| last_name | VARCHAR(50) | NOT NULL | User's last name |
| email | VARCHAR(100) | UNIQUE, NOT NULL | User's email address |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| plate_number | VARCHAR(20) | UNIQUE, NOT NULL | Vehicle plate number |
| role | ENUM('student', 'faculty', 'staff', 'visitor') | NOT NULL | User role |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration date |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Last update |

### 2. Vehicles
Stores vehicle information for users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| vehicle_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique vehicle identifier |
| user_id | INT | FOREIGN KEY REFERENCES Users(user_id) | Owner of the vehicle |
| plate_number | VARCHAR(20) | UNIQUE, NOT NULL | Vehicle plate number |
| type | VARCHAR(50) | NULL | Type or model of the vehicle |

### 3. Parking_Areas
Defines available parking areas on campus.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| area_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique area identifier |
| area_name | VARCHAR(100) | UNIQUE, NOT NULL | Name of parking area |
| description | TEXT | NULL | Description of the area |
| total_capacity | INT | NOT NULL, DEFAULT 0 | Total parking spots in area |
| hourly_rate | DECIMAL(5,2) | DEFAULT 0.00 | Cost per hour (if applicable) |
| is_active | BOOLEAN | DEFAULT TRUE | Whether area is currently available |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Area creation date |

### 4. Zones
Logical divisions within parking areas to organize spots.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| zone_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique zone identifier |
| area_id | INT | FOREIGN KEY REFERENCES Parking_Areas(area_id) | Associated parking area |
| zone_name | VARCHAR(100) | NOT NULL | Name of the zone |
| capacity | INT | NOT NULL, DEFAULT 0 | Total spots in the zone |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Zone creation date |

### 5. Spots
Individual parking spots within zones.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| spot_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique spot identifier |
| zone_id | INT | FOREIGN KEY REFERENCES Zones(zone_id) | Associated zone |
| spot_number | VARCHAR(10) | NOT NULL | Identifier for the spot within the zone |
| status | ENUM('available', 'reserved', 'occupied') | DEFAULT 'available' | Current status of the spot |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Spot creation date |

### 6. Reservations
Stores parking reservations made by users.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| reservation_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique reservation identifier |
| user_id | INT | FOREIGN KEY REFERENCES Users(user_id) | User who made reservation |
| spot_id | INT | FOREIGN KEY REFERENCES Spots(spot_id) | Reserved parking spot |
| vehicle_id | INT | FOREIGN KEY REFERENCES Vehicles(vehicle_id) | Vehicle for the reservation |
| start_time | DATETIME | NOT NULL | Reservation start time |
| end_time | DATETIME | NOT NULL | Reservation end time |
| status | ENUM('active', 'completed', 'cancelled') | DEFAULT 'active' | Reservation status |
| total_cost | DECIMAL(8,2) | DEFAULT 0.00 | Total cost of reservation |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Reservation creation date |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Last status update |

### 7. System_Settings
Configuration settings for the parking system.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| setting_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique setting identifier |
| setting_key | VARCHAR(100) | UNIQUE, NOT NULL | Setting name/key |
| setting_value | TEXT | NOT NULL | Setting value |
| description | TEXT | NULL | Setting description |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Last update |

### 8. Activity_Logs
Tracks important system activities and user actions.

| Field | Type | Constraints | Description |
|-------|------|-------------|-------------|
| log_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique log identifier |
| user_id | INT | FOREIGN KEY REFERENCES Users(user_id) | User who performed action |
| action_type | VARCHAR(50) | NOT NULL | Type of action performed |
| description | TEXT | NOT NULL | Detailed description of action |
| ip_address | VARCHAR(45) | NULL | User's IP address |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Action timestamp |

## Relationships

1. **Users → Vehicles**: One-to-Many
   - One user can register multiple vehicles
   - Each vehicle belongs to one user

2. **Parking_Areas → Zones**: One-to-Many
   - One parking area can contain multiple zones
   - Each zone belongs to one parking area

3. **Zones → Spots**: One-to-Many
   - One zone can have multiple parking spots
   - Each spot is located in one zone

4. **Users → Reservations**: One-to-Many
   - One user can have multiple reservations
   - Each reservation belongs to one user

5. **Spots → Reservations**: One-to-Many
   - One parking spot can have multiple reservations over time
   - Each reservation is for one specific spot

6. **Vehicles → Reservations**: One-to-Many
   - One vehicle can be associated with multiple reservations
   - Each reservation is linked to one vehicle

7. **Users → Activity_Logs**: One-to-Many
   - One user can have multiple activity log entries
   - Each log entry belongs to one user

## Sample Data

### Default Parking Areas
```sql
INSERT INTO Parking_Areas (area_name, description, total_capacity, hourly_rate) VALUES
('Main Entrance', 'Main campus entrance parking area', 50, 2.00),
('Student Building', 'Parking area near student services building', 30, 1.50),
('Library Parking', 'Dedicated parking for library visitors', 25, 1.00),
('Sports Complex', 'Parking area for sports and recreation facilities', 40, 2.50),
('Dormitory Parking', 'Residential parking area for dormitory students', 60, 1.00);
```

### Default System Settings
```sql
INSERT INTO System_Settings (setting_key, setting_value, description) VALUES
('max_reservation_hours', '24', 'Maximum hours a single reservation can last'),
('advance_booking_days', '7', 'How many days in advance users can book'),
('default_hourly_rate', '2.00', 'Default parking rate per hour'),
('system_maintenance', 'false', 'Whether system is in maintenance mode');
```

## Database Creation Script

```sql
-- Create database
CREATE DATABASE campus_parking_db;
USE campus_parking_db;

-- Create Users table
CREATE TABLE Users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    plate_number VARCHAR(20) UNIQUE NOT NULL,
    role ENUM('student', 'faculty', 'staff', 'visitor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Vehicles table
CREATE TABLE Vehicles (
    vehicle_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    type VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE
);

-- Create Parking_Areas table
CREATE TABLE Parking_Areas (
    area_id INT PRIMARY KEY AUTO_INCREMENT,
    area_name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    total_capacity INT NOT NULL DEFAULT 0,
    hourly_rate DECIMAL(5,2) DEFAULT 0.00,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Zones table
CREATE TABLE Zones (
    zone_id INT PRIMARY KEY AUTO_INCREMENT,
    area_id INT NOT NULL,
    zone_name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (area_id) REFERENCES Parking_Areas(area_id) ON DELETE CASCADE
);

-- Create Spots table
CREATE TABLE Spots (
    spot_id INT PRIMARY KEY AUTO_INCREMENT,
    zone_id INT NOT NULL,
    spot_number VARCHAR(10) NOT NULL,
    status ENUM('available','reserved','occupied') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (zone_id) REFERENCES Zones(zone_id) ON DELETE CASCADE
);

-- Create Reservations table
CREATE TABLE Reservations (
    reservation_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    spot_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    status ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
    total_cost DECIMAL(8,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (spot_id) REFERENCES Spots(spot_id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(vehicle_id) ON DELETE CASCADE
);

-- Create System_Settings table
CREATE TABLE System_Settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Activity_Logs table
CREATE TABLE Activity_Logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action_type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE SET NULL
);

-- Insert default parking areas
INSERT INTO Parking_Areas (area_name, description, total_capacity, hourly_rate) VALUES
('Main Entrance', 'Main campus entrance parking area', 50, 2.00),
('Student Building', 'Parking area near student services building', 30, 1.50),
('Library Parking', 'Dedicated parking for library visitors', 25, 1.00),
('Sports Complex', 'Parking area for sports and recreation facilities', 40, 2.50),
('Dormitory Parking', 'Residential parking area for dormitory students', 60, 1.00);

-- Insert default system settings
INSERT INTO System_Settings (setting_key, setting_value, description) VALUES
('max_reservation_hours', '24', 'Maximum hours a single reservation can last'),
('advance_booking_days', '7', 'How many days in advance users can book'),
('default_hourly_rate', '2.00', 'Default parking rate per hour'),
('system_maintenance', 'false', 'Whether system is in maintenance mode');
```

## Notes

- This schema supports exactly 8 entities as required for Milestone 2
- All entities have proper primary keys and relationships
- The system is simplified but functional for campus parking management
- Foreign key constraints ensure data integrity
- Timestamps track when records are created and updated
- Enum types ensure data consistency for roles and statuses
- The schema matches the current frontend implementation with parking areas instead of complex zones/spots
- payment_status
- created_at
- updated_at

## Relationships

1. **Users ↔ Roles**: Many-to-One (Many users can have one role)
2. **Users ↔ Vehicles**: One-to-Many (One user can have multiple vehicles)
3. **Users ↔ Reservations**: One-to-Many (One user can have multiple reservations)
4. **Zones ↔ Spots**: One-to-Many (One zone contains multiple spots)
5. **Spots ↔ Reservations**: One-to-Many (One spot can have multiple reservations over time)
6. **Vehicles ↔ Reservations**: One-to-Many (One vehicle can have multiple reservations)

## Business Rules

- Each user must have a role
- Each spot belongs to exactly one zone
- Each reservation must have a user, spot, and vehicle
- Reservations cannot overlap for the same spot
- Users can only reserve spots in zones they have access to based on their role
- Each vehicle must belong to a user
- Payment must be completed before reservation is confirmed