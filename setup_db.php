<?php
include 'db.php';

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS flight_booking";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("flight_booking");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('company', 'passenger') NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    tel VARCHAR(20),
    photo VARCHAR(255),
    passport_img VARCHAR(255),
    bio TEXT,
    address TEXT,
    location VARCHAR(100),
    logo_img VARCHAR(255),
    account_balance DECIMAL(10,2) DEFAULT 0.00,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create flights table
$sql = "CREATE TABLE IF NOT EXISTS flights (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT(6) UNSIGNED,
    name VARCHAR(100) NOT NULL,
    itinerary TEXT NOT NULL,
    max_passengers INT NOT NULL,
    fees DECIMAL(10,2) NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (company_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Flights table created successfully<br>";
} else {
    echo "Error creating flights table: " . $conn->error . "<br>";
}

// Create flight_passengers table
$sql = "CREATE TABLE IF NOT EXISTS flight_passengers (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    flight_id INT(6) UNSIGNED,
    passenger_id INT(6) UNSIGNED,
    status ENUM('pending', 'registered') DEFAULT 'pending',
    FOREIGN KEY (flight_id) REFERENCES flights(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Flight passengers table created successfully<br>";
} else {
    echo "Error creating flight passengers table: " . $conn->error . "<br>";
}

// Create messages table
$sql = "CREATE TABLE IF NOT EXISTS messages (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    from_user_id INT(6) UNSIGNED,
    to_user_id INT(6) UNSIGNED,
    message TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_user_id) REFERENCES users(id),
    FOREIGN KEY (to_user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Messages table created successfully<br>";
} else {
    echo "Error creating messages table: " . $conn->error . "<br>";
}

$conn->close();
?>
