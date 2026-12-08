# Flight Booking Website - TODO List

## Project Setup
- [x] Create folders: css/, js/, php/, images/
- [ ] Run setup_db.php in browser to create database tables

## Core Pages and Files
- [x] Create index.html (main page, redirect to login/register)
- [x] Create register.html (form for email, name, pw, tel, type) and register.php (handle registration, redirect to additional info page)
- [x] Create additional_info.html/php for company/passenger specific fields after register
- [x] Create login.html (email, pw) and login.php (authenticate, redirect to home based on type)
- [x] Create company_home.php (display logo, name, add flight btn, flights list, profile link, messages link)
- [x] Create add_flight.php (form for flight details)
- [x] Create passenger_home.php (display user info, completed/pending flights, profile, search flight)
- [x] Create search_flight.php (form for from/to, list available flights)
- [ ] Create flight_info.php (display flight details, book option for passengers, message company)
- [x] Create messages.php (display/send messages between passenger and company)
- [ ] Create profile.php (edit profile for both types)

## Styling and Interactivity
- [x] Create CSS files for styling (main.css, etc.)
- [x] Create JS files for interactivity (using jQuery, jQueryUI for dialogs, etc.)
- [x] Create PHP includes for common functions (e.g., session management, user checks)

## Advanced Features
- [x] Implement booking logic, payments (account balance), messaging
- [x] Add file upload for images (logo, photo, passport)
- [x] Ensure security (password hashing, input validation)

## Testing
- [ ] Test registration, login, and basic pages
