# API Endpoints

This document lists all available API endpoints for the Burch University Parking Management System.

## Users
- `GET /users` - List all users
- `POST /users` - Create a new user
- `GET /users/{id}` - Get user by ID
- `PUT /users/{id}` - Update user
- `DELETE /users/{id}` - Delete user

## Zones
- `GET /zones` - List all zones
- `POST /zones` - Create a new zone
- `GET /zones/{id}` - Get zone by ID
- `PUT /zones/{id}` - Update zone
- `DELETE /zones/{id}` - Delete zone

## Spots
- `GET /spots` - List all spots
- `POST /spots` - Create a new spot
- `GET /spots/{id}` - Get spot by ID
- `PUT /spots/{id}` - Update spot
- `DELETE /spots/{id}` - Delete spot

## Vehicles
- `GET /vehicles` - List all vehicles
- `POST /vehicles` - Register a new vehicle
- `GET /vehicles/{id}` - Get vehicle by ID
- `PUT /vehicles/{id}` - Update vehicle
- `DELETE /vehicles/{id}` - Delete vehicle

## Reservations
- `GET /reservations` - List all reservations
- `POST /reservations` - Create a new reservation
- `GET /reservations/{id}` - Get reservation by ID
- `PUT /reservations/{id}` - Update reservation
- `DELETE /reservations/{id}` - Cancel reservation

## Statistics
- `GET /statistics/dashboard` - Get dashboard statistics
