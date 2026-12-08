# Flight Booking Website

A flight booking web application built with **PHP**, **MySQL**, **HTML/CSS**, and **jQuery / jQuery UI**. It supports two types of users, **companies** (airlines) and **passengers**.

## Features

- **Registration & login** for companies and passengers, with hashed passwords and input validation
- **Company dashboard:** add flights, view the company's flights, and manage the profile and logo
- **Passenger dashboard:** view completed and pending flights, then search and book available flights
- **Account balance payments** for bookings
- **Messaging** between passengers and companies
- **File uploads** for company logos and passenger photos and passports

## Tech Stack

- Backend: PHP (mysqli)
- Database: MySQL
- Frontend: HTML, CSS, JavaScript, jQuery, jQuery UI

## Getting Started

1. Install [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack).
2. Copy this folder into `htdocs/`.
3. Start Apache and MySQL, then open `http://localhost/<folder>/setup_db.php` to create the `flight_booking` database tables.
4. Open `http://localhost/<folder>/index.html`.

Database credentials are set in `db.php` (default XAMPP: user `root`, empty password).
