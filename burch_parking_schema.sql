-- =============================================
-- Burch University Parking Management System
-- Database Schema
-- =============================================

-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS burch_parking;
CREATE DATABASE burch_parking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE burch_parking;

-- =============================================
-- Table: Users
-- Description: Stores user information (students, staff, admin)
-- =============================================
CREATE TABLE Users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'staff', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: Zones
-- Description: Parking zones (e.g., Zone A, Zone B, Faculty Zone)
-- =============================================
CREATE TABLE Zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    capacity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: Spots
-- Description: Individual parking spots within zones
-- =============================================
CREATE TABLE Spots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zone_id INT NOT NULL,
    spot_number VARCHAR(20) NOT NULL,
    status ENUM('available', 'occupied', 'reserved', 'maintenance') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (zone_id) REFERENCES Zones(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_zone_spot (zone_id, spot_number),
    INDEX idx_status (status),
    INDEX idx_zone_id (zone_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: Vehicles
-- Description: Registered vehicles for users
-- =============================================
CREATE TABLE Vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    type ENUM('car', 'motorcycle', 'bicycle', 'other') NOT NULL DEFAULT 'car',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_plate_number (plate_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: Reservations
-- Description: Parking spot reservations
-- =============================================
CREATE TABLE Reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    spot_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    status ENUM('pending', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (spot_id) REFERENCES Spots(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_spot_id (spot_id),
    INDEX idx_status (status),
    INDEX idx_start_time (start_time),
    INDEX idx_end_time (end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Sample Data for Testing
-- =============================================

-- Insert sample users (passwords should be hashed in production)
INSERT INTO Users (name, email, password, role) VALUES
('Admin User', 'admin@ibu.edu.ba', '$2y$10$YourHashedPasswordHere1', 'admin'),
('John Doe', 'john.doe@ibu.edu.ba', '$2y$10$YourHashedPasswordHere2', 'student'),
('Jane Smith', 'jane.smith@ibu.edu.ba', '$2y$10$YourHashedPasswordHere3', 'staff'),
('Bob Johnson', 'bob.johnson@ibu.edu.ba', '$2y$10$YourHashedPasswordHere4', 'student'),
('Alice Brown', 'alice.brown@ibu.edu.ba', '$2y$10$YourHashedPasswordHere5', 'staff');

-- Insert sample zones
INSERT INTO Zones (name, location, capacity) VALUES
('Zone A', 'Main Campus - Building A', 50),
('Zone B', 'Main Campus - Building B', 40),
('Faculty Zone', 'Faculty Parking Area', 30),
('Visitor Zone', 'Visitor Parking Area', 20),
('Student Zone', 'Student Parking Area', 60);

-- Insert sample spots
INSERT INTO Spots (zone_id, spot_number, status) VALUES
-- Zone A spots
(1, 'A-001', 'available'),
(1, 'A-002', 'available'),
(1, 'A-003', 'occupied'),
(1, 'A-004', 'reserved'),
(1, 'A-005', 'available'),
-- Zone B spots
(2, 'B-001', 'available'),
(2, 'B-002', 'available'),
(2, 'B-003', 'available'),
(2, 'B-004', 'maintenance'),
(2, 'B-005', 'available'),
-- Faculty Zone spots
(3, 'F-001', 'occupied'),
(3, 'F-002', 'available'),
(3, 'F-003', 'available'),
-- Visitor Zone spots
(4, 'V-001', 'available'),
(4, 'V-002', 'available'),
-- Student Zone spots
(5, 'S-001', 'available'),
(5, 'S-002', 'occupied'),
(5, 'S-003', 'available');

-- Insert sample vehicles
INSERT INTO Vehicles (user_id, plate_number, type) VALUES
(2, 'A12-B-345', 'car'),
(3, 'E67-C-890', 'car'),
(4, 'J11-D-234', 'motorcycle'),
(5, 'M45-E-678', 'car'),
(2, 'T89-F-012', 'bicycle');

-- Insert sample reservations
INSERT INTO Reservations (user_id, spot_id, vehicle_id, start_time, end_time, status) VALUES
(2, 3, 1, '2024-11-17 08:00:00', '2024-11-17 17:00:00', 'active'),
(3, 11, 2, '2024-11-17 09:00:00', '2024-11-17 18:00:00', 'active'),
(4, 17, 3, '2024-11-18 08:00:00', '2024-11-18 16:00:00', 'pending'),
(5, 4, 4, '2024-11-19 10:00:00', '2024-11-19 15:00:00', 'pending'),
(2, 16, 1, '2024-11-16 08:00:00', '2024-11-16 17:00:00', 'completed');