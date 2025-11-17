# 🚗 Web Programming Project: Ismail Huduti

A comprehensive web-based parking management system built for efficient parking space allocation and management at Burch University.

**Project Name:** Web Programming Project Ismail Huduti
**URL (suggested for deployment):** https://web-programming-ismail-huduti.example.com

## 📋 Project Overview


This project, "Web Programming Project Ismail Huduti", is designed specifically for Burch University's parking operations. The system provides real-time parking availability, reservation capabilities, and administrative tools for comprehensive parking management. Built as part of the Web Programming Course.

## ✨ Features (Milestone 1-3)

### 🎨 Frontend Implementation
- Beautiful, modern SPA design (Bootstrap 5)
- Responsive layout, Nexa-style pricing cards
- Authentication, dashboard, management, and info pages
- Custom SPA router and form validation

### 🛠️ Backend Implementation
- **PHP 8 + FlightPHP** REST API
- **DAO Layer**: Full CRUD for Users, Vehicles, Spots, Reservations, Zones
- **Service Layer**: Business logic, validation, constraints
- **Controllers**: Presentation layer for API endpoints
- **OpenAPI Documentation**: `docs/openapi/openapi.yaml`
- **Swagger UI**: Visual API docs at `docs/openapi/swagger-ui/index.html`
- **Database**: MySQL schema (`burch_parking_schema.sql`)

## 📁 Project Structure

```
BEST-OCT19-RECONSTRUCTION/
├── frontend/               # Frontend application
│   ├── views/              # HTML pages (5 implemented)
│   │   ├── index.html      # Main homepage (1502 lines) - Beautiful Nexa design
│   │   ├── login.html      # Standalone login (312 lines) - Dark gradient theme
│   │   ├── register.html   # Standalone registration (411 lines) - Enhanced styling
│   │   ├── dashboard.html  # Administrative dashboard
│   │   └── reservations.html # Reservation system interface
│   ├── css/                # Styling files (4 CSS files)
│   │   ├── main.css        # Core application styles
│   │   ├── blue-theme.css  # Primary blue color theme
│   │   ├── pricing.css     # Nexa-style pricing cards
│   │   └── dashboard-stats.css # Dashboard statistics styling
│   ├── js/                 # JavaScript functionality (5 files)
│   │   ├── spa-router.js   # Custom SPA router (270 lines)
│   │   ├── main.js         # Core application logic
│   │   ├── theme-main.js   # Theme management system
│   │   ├── validation.js   # Form validation logic
│   │   └── main_ORIGINAL_BACKUP.js # Backup of original main.js
│   └── assets/             # Static assets
│       └── img/            # Image resources
│           ├── about/      # About page imagery
│           │   ├── premium_photo-1683568217401-41b7038ddd9c.avif
│           │   ├── wmremove-transformed.jpeg
│           │   └── online-application-finding-parking-spaces-[...].png
│           ├── services/   # Service illustrations
│           │   └── wmremove-transformed (1).jpeg
│           ├── favicon.png # Site favicon
│           ├── apple-touch-icon.png # iOS app icon
│           └── logo.webp   # Site logo
├── backend/                # Backend structure (ready for Milestone 2)
│   ├── dao/                # Data Access Object layer
│   │   └── index.php       # Database interaction interface
│   ├── routes/             # API routing layer
│   │   └── index.php       # REST API endpoint definitions
│   └── services/           # Business logic services
│       └── index.php       # Service layer implementation
├── docs/                   # Documentation and diagrams
│   └── campus-parking.drawio # Project diagrams and flowcharts
├── DATABASE_SCHEMA.md      # Complete database design with ERD (5 entities)
└── README.md               # Project documentation (this file)
```
```
```

## 🗄️ Database Schema (Documented)

The system includes 5 main entities as documented in `DATABASE_SCHEMA.md` and implemented in MySQL (`burch_parking_schema.sql`):

1. **Users** - System users with authentication and role management
2. **Zones** - Parking areas and capacity
3. **Spots** - Individual parking spaces
4. **Vehicles** - Registered vehicles
5. **Reservations** - Booking system with time slots and status tracking

**Entity Relationship Diagram**: Complete ERD with foreign key relationships documented

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript ES6+, Bootstrap 5
- **Backend**: PHP 8, FlightPHP, Composer
- **Database**: MySQL
- **Documentation**: OpenAPI 3.0, Swagger UI

## 🚀 Getting Started

### Prerequisites
- Local web server (XAMPP, WAMP, or similar)
- PHP 8+
- MySQL
- Modern web browser

### Quick Start
1. Clone/download the project files
2. Place in your web server directory (e.g., `htdocs/`)
3. Import the database schema from `burch_parking_schema.sql` using phpMyAdmin or MySQL CLI
4. Configure database connection in `backend/config/database.php`
5. Start Apache and MySQL
6. Access frontend: `http://localhost/IsmailHuduti/Recovered-Oct19-Files/WebProgrammingProject/frontend/views/index.html`
7. Access backend API: `http://localhost/IsmailHuduti/Recovered-Oct19-Files/WebProgrammingProject/public/`
8. View API docs: `docs/openapi/swagger-ui/index.html`

## 📑 API Documentation
- All endpoints documented in `docs/openapi/openapi.yaml`
- Visual docs: `docs/openapi/swagger-ui/index.html`

## 🧑‍💻 Contributing
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request
6. Add collaborators via GitHub settings

## License

This project is developed as part of a Web Programming course assignment.

## Contact

Project maintainer: Ismail Huduti
- GitHub: [@ismailhud](https://github.com/ismailhud)
- Project Link: [https://github.com/ismailhud/Web-Programming-Project](https://github.com/ismailhud/Web-Programming-Project)
