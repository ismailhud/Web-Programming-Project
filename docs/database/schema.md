Add a real Swagger UI (static files) to docs/openapi/swagger-ui/# Database Schema Documentation

This document describes the database tables and relationships for the Burch University Parking Management System.

## Tables
- **Users**: Stores user information (students, staff, admin)
- **Zones**: Parking zones with location and capacity
- **Spots**: Individual parking spots linked to zones
- **Vehicles**: Registered vehicles linked to users
- **Reservations**: Parking reservations linked to users, spots, and vehicles

## Relationships
- Each Spot belongs to a Zone
- Each Vehicle belongs to a User
- Each Reservation links a User, Spot, and Vehicle

Refer to `schema.sql` for full table definitions and foreign keys.
