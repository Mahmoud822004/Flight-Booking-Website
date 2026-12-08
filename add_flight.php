<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'company') {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $itinerary = $_POST['itinerary'];
    $max_passengers = $_POST['max_passengers'];
    $fees = $_POST['fees'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $company_id = $_SESSION['user_id'];

    $sql = "INSERT INTO flights (company_id, name, itinerary, max_passengers, fees, start_time, end_time) 
            VALUES ($company_id, '$name', '$itinerary', $max_passengers, $fees, '$start_time', '$end_time')";

    if ($conn->query($sql) === TRUE) {
        header("Location: company_home.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Flight - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Add New Flight</h1>
        <form action="add_flight.php" method="post">
            <label for="name">Flight Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="itinerary">Itinerary:</label>
            <textarea id="itinerary" name="itinerary" required></textarea>

            <label for="max_passengers">Max Passengers:</label>
            <input type="number" id="max_passengers" name="max_passengers" required>

            <label for="fees">Fees:</label>
            <input type="number" step="0.01" id="fees" name="fees" required>

            <label for="start_time">Start Time:</label>
            <input type="datetime-local" id="start_time" name="start_time" required>

            <label for="end_time">End Time:</label>
            <input type="datetime-local" id="end_time" name="end_time" required>

            <button type="submit">Add Flight</button>
        </form>
        <a href="company_home.php">Back to Home</a>
    </div>
</body>
</html>
