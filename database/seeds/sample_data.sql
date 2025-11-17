-- Sample Data for Burch University Parking Management System

-- Users
INSERT INTO Users (name, email, password, role) VALUES
	('Alice Student', 'alice@student.edu.ba', 'hashedpassword1', 'student'),
	('Bob Staff', 'bob@staff.edu.ba', 'hashedpassword2', 'staff'),
	('Carol Admin', 'carol@admin.edu.ba', 'hashedpassword3', 'admin');

-- Zones
INSERT INTO Zones (name, location, capacity) VALUES
	('Zone A', 'North Lot', 50),
	('Zone B', 'East Lot', 30);

-- Spots
INSERT INTO Spots (zone_id, spot_number, status) VALUES
	(1, 'A-01', 'available'),
	(1, 'A-02', 'occupied'),
	(2, 'B-01', 'reserved'),
	(2, 'B-02', 'maintenance');

-- Vehicles
INSERT INTO Vehicles (user_id, plate_number, type) VALUES
	(1, '12-A-123', 'car'),
	(2, '34-B-456', 'motorcycle'),
	(3, '56-C-789', 'bicycle');

-- Reservations
INSERT INTO Reservations (user_id, spot_id, vehicle_id, start_time, end_time, status) VALUES
	(1, 1, 1, '2025-11-17 08:00:00', '2025-11-17 10:00:00', 'active'),
	(2, 2, 2, '2025-11-17 09:00:00', '2025-11-17 11:00:00', 'pending'),
	(3, 3, 3, '2025-11-17 12:00:00', '2025-11-17 14:00:00', 'completed');
