# Car Service Booking System

A simple web-based appointment booking system for car servicing. Users can book appointments by providing their details, selecting a mechanic, and choosing a date. The system prevents double-booking and ensures that each mechanic can only accept a limited number of appointments per day.

## Features

- **Appointment Booking Form**
- **Mechanic Specialties Stored in Database**
- **Prevents Duplicate Bookings**
  - Car license number must be unique
  - Engine number must be unique
- **Mechanic Slot Limit**
  - A mechanic can only be booked up to 4 times per day
- **Admin Login Panel**
  - View and manage appointments

## Technologies Used

- **PHP**
- **MySQL / MariaDB**
- **HTML / CSS**
- **JavaScript (basic)**

## Database Structure

### `appointments` Table
| Column | Type | Description |
|--------|-------|-------------|
| id | INT (PK, Auto Increment) | Unique appointment ID |
| name | VARCHAR(100) | Customer full name |
| phone | VARCHAR(20) | Contact number |
| car_license | VARCHAR(50) | Car license number (unique) |
| engine_number | VARCHAR(50) | Engine number (unique) |
| appointment_date | DATE | Appointment date |
| mechanic | VARCHAR(100) | Selected mechanic name |
| message | TEXT | Extra notes (optional) |

### `mechanics` Table
| Column | Type | Description |
|--------|-------|-------------|
| id | INT (PK, Auto Increment) | Mechanic ID |
| name | VARCHAR(100) | Mechanic name |
| specialty | VARCHAR(100) | Area of expertise |

## Setup Instructions

1. Clone or download this project.
2. Import the database tables using your SQL tool (phpMyAdmin, MySQL Workbench, etc.).
3. Update the database connection in your PHP file:
   ```php
   $conn = new mysqli("localhost", "root", "", "your_database_name");
