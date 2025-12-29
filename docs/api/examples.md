# API Usage Examples

## Create a User
```http
POST /users
Content-Type: application/json
{
  "name": "Alice Student",
  "email": "alice@student.edu.ba",
  "password": "yourpassword",
  "role": "student"
}
```

## Get All Zones
```http
GET /zones
```

## Create a Reservation
```http
POST /reservations
Content-Type: application/json
{
  "user_id": 1,
  "spot_id": 1,
  "vehicle_id": 1,
  "start_time": "2025-11-17 08:00:00",
  "end_time": "2025-11-17 10:00:00"
}
```
