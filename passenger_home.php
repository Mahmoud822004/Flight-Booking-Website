<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'passenger') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$sql = "SELECT * FROM users WHERE id=$user_id";
$user_result = $conn->query($sql);
$user = $user_result->fetch_assoc();

// Get completed flights
$sql = "SELECT f.* FROM flights f 
        INNER JOIN flight_passengers fp ON f.id = fp.flight_id 
        WHERE fp.passenger_id=$user_id AND fp.status='registered' AND f.completed=1";
$completed_flights = $conn->query($sql);

// Get pending flights
$sql = "SELECT f.* FROM flights f 
        INNER JOIN flight_passengers fp ON f.id = fp.flight_id 
        WHERE fp.passenger_id=$user_id AND fp.status='pending'";
$pending_flights = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Home - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $user['name']; ?></h1>
        
        <div class="user-info">
            <img src="<?php echo $user['photo']; ?>" alt="Profile Photo" width="100">
            <p>Email: <?php echo $user['email']; ?></p>
            <p>Tel: <?php echo $user['tel']; ?></p>
            <p>Account Balance: $<?php echo $user['account_balance']; ?></p>
        </div>

        <h2>Completed Flights</h2>
        <ul>
            <?php while($flight = $completed_flights->fetch_assoc()): ?>
                <li><?php echo $flight['name']; ?> - <?php echo $flight['itinerary']; ?> - $<?php echo $flight['fees']; ?></li>
            <?php endwhile; ?>
        </ul>

        <h2>Current Flights</h2>
        <ul>
            <?php while($flight = $pending_flights->fetch_assoc()): ?>
                <li><?php echo $flight['name']; ?> - <?php echo $flight['itinerary']; ?> - $<?php echo $flight['fees']; ?> - Status: <?php echo $flight['status']; ?></li>
            <?php endwhile; ?>
        </ul>

        <div class="actions">
            <a href="profile.php" class="btn">Profile</a>
            <a href="search_flight.php" class="btn">Search Flight</a>
        </div>
    </div>
</body>
</html>
