# Online Restaurant Reservation System

A web-based restaurant table reservation and management platform built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

- **Customer Portal**: Registration and login with bcrypt password hashing.
- **Real-Time Table Search & Booking**: Search available tables by date, time window, and party size with overlap conflict prevention.
- **Automatic Table Release**: Reserved tables automatically become available again once the booking time slot ends.
- **Booking History & Cancellation**: Customers can view upcoming/past bookings and cancel active reservations.
- **Admin Panel**:
  - Dashboard overview with reservation statistics.
  - Table CRUD management (table number, capacity, hall/garden/balcony location) and instant status control.
  - Walk-in and customer reservation booking directly from the admin panel.
  - Full reservation filtering and cancellation controls.

## Tech Stack

- **Backend**: PHP 8+, MySQLi
- **Database**: MySQL / MariaDB (`sql/schema.sql`)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript

## Setup

1. Create a MySQL database and import `sql/schema.sql` (creates `restaurant_reservation` with sample tables and a default admin account).
2. Update database credentials in `config/db.php` if needed (defaults to `localhost`, `root`, empty password).
3. Place the project in your local web server root (XAMPP/Laragon `htdocs` / `www`) or run:
   ```bash
   php -S localhost:8000
   ```
4. Sign in with the seeded admin account (`admin@restaurant.com` / `admin123`) or register a new customer account.
