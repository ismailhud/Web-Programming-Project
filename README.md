# 🚗 Burch University Parking Management System

**Live Deployment:** https://burchparking.infinityfreeapp.com/frontend/views/login.html

A comprehensive web-based parking management system built for efficient parking space allocation and management at Burch University.

---

## 🌐 Deployment Information (Milestone 5)

### Live Application
- **Frontend URL:** https://burchparking.infinityfreeapp.com/frontend/views/login.html
- **Backend API:** https://burchparking.infinityfreeapp.com/backend/api/v1/
- **Hosting Platform:** InfinityFree (Free Hosting)
- **Database:** MySQL (Hosted on InfinityFree - sql309.infinityfree.com)

### Test Credentials
- **Email:** john.doe@burch.edu.ba
- **Password:** Student123!
- **Role:** Student

### Features Deployed
✅ User Authentication (JWT-based)  
✅ Role-Based Access Control (Admin/Staff/Student)  
✅ Frontend MVC Services  
✅ Client-Side Form Validations  
✅ Responsive Dashboard  
✅ Live Database Connection  

---

## 📋 Project Overview

This project is designed specifically for Burch University's parking operations. The system provides real-time parking availability, reservation capabilities, and administrative tools for comprehensive parking management.

**Built as part of Web Programming Course 2024/2025**

---

## ✨ Features

### Milestone 1-3: Core System
- Beautiful, modern SPA design (Bootstrap 5)
- Responsive layout with Nexa-style pricing cards
- Authentication pages (login/register)
- Dashboard and management interfaces
- Custom SPA router

### Milestone 4: Authentication & Authorization
✅ JWT-based authentication system  
✅ Password hashing (bcrypt)  
✅ Protected API routes with middleware  
✅ Role-based access control (Admin/Staff/Student)  
✅ Frontend-backend integration  

### Milestone 5: Services, Validations & Deployment
✅ Frontend MVC service layer (6 service classes)  
✅ Client-side form validations with real-time feedback  
✅ Input sanitization for XSS protection  
✅ Deployed to InfinityFree hosting  
✅ Live MySQL database  

---

## 📁 Project Structure
```
Web-Programming-Project/
├── frontend/
│   ├── views/              # HTML pages
│   │   ├── index.html      # Homepage
│   │   ├── login.html      # Login page (with validations)
│   │   ├── register.html   # Registration (with validations)
│   │   ├── dashboard.html  # User dashboard
│   │   └── reservations.html # Reservation system
│   ├── js/
│   │   ├── services/       # Frontend service layer (NEW - M5)
│   │   │   ├── BaseService.js
│   │   │   ├── UserService.js
│   │   │   ├── VehicleService.js
│   │   │   ├── SpotService.js
│   │   │   ├── ZoneService.js
│   │   │   └── ReservationService.js
│   │   ├── utils/          # Utility functions (NEW - M5)
│   │   │   └── Validator.js # Form validation utility
│   │   ├── auth.js         # Authentication manager
│   │   └── spa-router.js   # SPA routing
│   ├── css/                # Styling
│   └── assets/             # Images, icons
├── backend/
│   ├── api/
│   │   └── v1/
│   │       └── index.php   # All API routes
│   ├── controllers/        # API controllers
│   ├── services/           # Business logic
│   ├── dao/                # Data Access Objects
│   ├── middleware/         # Auth middleware (NEW - M4)
│   ├── auth/               # JWT helper (NEW - M4)
│   ├── models/             # Data models
│   ├── config/             # Configuration
│   └── vendor/             # Composer dependencies
├── burch_parking_schema.sql # Database schema
└── README.md
```

---

## 🗄️ Database Schema

5 main entities:

1. **Users** - Authentication and role management
2. **Zones** - Parking areas
3. **Spots** - Individual parking spaces
4. **Vehicles** - Registered vehicles
5. **Reservations** - Booking system

**Complete ERD available in project documentation**

---

## 🛠️ Technology Stack

### Frontend
- HTML5, CSS3, JavaScript ES6+
- Bootstrap 5.3
- Custom MVC Service Layer
- Client-side validation

### Backend
- PHP 8+
- FlightPHP (Micro-framework)
- JWT Authentication
- RESTful API
- Composer

### Database
- MySQL 8.0
- Relational schema with foreign keys

### Deployment
- InfinityFree hosting (PHP + MySQL)
- Git version control
- GitHub repository

---

## 🚀 Local Development Setup

### Prerequisites
- PHP 8+
- MySQL
- Composer
- Apache/XAMPP

### Installation

1. **Clone repository:**
```bash
git clone https://github.com/ismailhud/Web-Programming-Project.git
cd Web-Programming-Project
```

2. **Install dependencies:**
```bash
cd backend
composer install
```

3. **Setup database:**
```bash
mysql -u root -p < burch_parking_schema.sql
```

4. **Configure database:**

Edit `backend/config/database.php`:
```php
return [
    'host' => 'localhost',
    'user' => 'root',
    'password' => '',
    'dbname' => 'burch_parking',
];
```

5. **Start server:**
```bash
# Start Apache and MySQL via XAMPP
# Access: http://localhost/Web-Programming-Project/frontend/views/login.html
```

---

## 📚 API Documentation

### Authentication Endpoints
- `POST /api/v1/auth/register` - Register new user
- `POST /api/v1/auth/login` - Login
- `GET /api/v1/auth/me` - Get current user (Protected)

### Resource Endpoints
- `/api/v1/users` - User management (Admin)
- `/api/v1/vehicles` - Vehicle CRUD (Auth required)
- `/api/v1/spots` - Parking spots (Public read, Admin write)
- `/api/v1/zones` - Parking zones (Public read, Admin write)
- `/api/v1/reservations` - Reservation system (Auth required)

**Full API documentation:** `https://burchparking.infinityfreeapp.com/backend/api/v1/`

---

## 👨‍💻 Development Milestones

- ✅ **Milestone 1:** Frontend static pages
- ✅ **Milestone 2:** Backend API with DAO pattern
- ✅ **Milestone 3:** Service layer & OpenAPI docs
- ✅ **Milestone 4:** Authentication & authorization
- ✅ **Milestone 5:** Services, validations & deployment

---

## 📞 Contact

**Student:** Ismail Huduti  
**Course:** Web Programming 2024/2025  
**University:** International Burch University  

- GitHub: [@ismailhud](https://github.com/ismailhud)
- Repository: [Web-Programming-Project](https://github.com/ismailhud/Web-Programming-Project)

---

## 📄 License

This project is developed as part of a Web Programming course assignment at Burch University.

---

**© 2024-2025 Ismail Huduti - All Rights Reserved**