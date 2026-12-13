# RaftBook – Adventure Tour Booking System

## Project Description

RaftBook is a web application designed for exploring and booking outdoor adventures in the Foča region of Bosnia and Herzegovina, including rafting, hiking and canyoning.

The goal of the application is to help tourists discover available adventures and manage their bookings online.

## Technologies

- HTML5 and CSS3
- JavaScript (SPA)
- PHP and FlightPHP
- MySQL / MariaDB
- PDO and Composer
- Swagger / OpenAPI
- JWT Authentication
- Open-Meteo API

## Main Features

- Responsive Single Page Application
- Dynamic tour listings and details
- User registration and login
- JWT authentication and role-based authorization
- User dashboard and personal profile
- Booking creation and management
- Administrative booking management
- REST API CRUD operations
- Live weather information
- Swagger API documentation

## User Roles

**Guest:** Can browse tours, view tour details, check the weather, register and log in.

**Customer:** Can access a personal dashboard, create bookings and view personal reservations and profile information.

**Admin:** Can manage bookings and access administrative API endpoints for tours, categories, users and reviews.

## Database Design

![RaftBook ER Diagram](docs/ERD.png)

The relational database contains five main entities:

- Users
- Categories
- Tours
- Bookings
- Reviews

The database uses primary keys, foreign keys and data validation constraints.

## How to Run

1. Clone the repository.
2. Start MySQL in XAMPP.
3. Import `database/raftbook.sql` into a new database.
4. Copy `backend/config/config.example.php` to `backend/config/config.php` and configure the database credentials.
5. Open PowerShell in the `backend` directory and install dependencies:

   `composer install`

6. Generate a JWT secret:

   `$env:JWT_SECRET = & "C:\xampp\php\php.exe" -r "echo bin2hex(random_bytes(32));"`

7. Start the backend in the same terminal:

   `& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 router.php`

8. Open `frontend/index.html` using VS Code Live Server on port 5500.

New customers can register through the application. The initial demo accounts do not have valid login passwords. For local admin testing, assign the admin role to a dedicated registered account in the database.

## API Documentation

Swagger UI: http://127.0.0.1:8000/api/swagger

OpenAPI JSON: http://127.0.0.1:8000/api/docs

Protected endpoints require a valid JWT Bearer token.

## Project Milestones

- **Milestone 1:** Static SPA frontend and responsive design.
- **Milestone 2:** Database integration and DAO layer.
- **Milestone 3:** Service layer, REST API, Swagger documentation and external API integration.
- **Milestone 4:** JWT authentication, authorization and frontend integration.

Final testing is in progress.

## Author

Miona Milić

International Burch University – Web Programming Course