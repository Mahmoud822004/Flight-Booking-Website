<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$flight_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Get flight details
$sql = "SELECT f.*, u.name as company_name FROM flights f INNER JOIN users u ON f.company_id = u.id WHERE f.id=$flight_id";
$flight_result = $conn->query($sql);
$flight = $flight_result->fetch_assoc();

// Get registered passengers
$sql = "SELECT u.name FROM flight_passengers fp INNER JOIN users u ON fp.passenger_id = u.id WHERE fp.flight_id=$flight_id AND fp.status='registered'";
$registered_passengers = $conn->query($sql);

// Get pending passengers
$sql = "SELECT u.name FROM flight_passengers fp INNER JOIN users u ON fp.passenger_id = u.id WHERE fp.flight_id=$flight_id AND fp.status='pending'";
$pending_passengers = $conn->query($sql);

// Check if user is already booked
$sql = "SELECT status FROM flight_passengers WHERE flight_id=$flight_id AND passenger_id=$user_id";
$booking_result = $conn->query($sql);
$booking = $booking_result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Info - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Flight Details</h1>
        <p><strong>Name:</strong> <?php echo $flight['name']; ?></p>
        <p><strong>Company:</strong> <?php echo $flight['company_name']; ?></p>
        <p><strong>Itinerary:</strong> <?php echo $flight['itinerary']; ?></p>
        <p><strong>Fees:</strong> $<?php echo $flight['fees']; ?></p>
        <p><strong>Start Time:</strong> <?php echo $flight['start_time']; ?></p>
        <p><strong>End Time:</strong> <?php echo $flight['end_time']; ?></p>
        <p><strong>Max Passengers:</strong> <?php echo $flight['max_passengers']; ?></p>

        <?php if ($user_type == 'company' && $flight['company_id'] == $user_id): ?>
            <h2>Registered Passengers</h2>
            <ul>
                <?php while($passenger = $registered_passengers->fetch_assoc()): ?>
                    <li><?php echo $passenger['name']; ?></li>
                <?php endwhile; ?>
            </ul>

            <h2>Pending Passengers</h2>
            <ul>
                <?php while($passenger = $pending_passengers->fetch_assoc()): ?>
                    <li><?php echo $passenger['name']; ?></li>
                <?php endwhile; ?>
            </ul>

            <form action="php/cancel_flight.php" method="post">
                <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
                <button type="submit">Cancel Flight</button>
            </form>
        <?php elseif ($user_type == 'passenger'): ?>
            <?php if (!$booking): ?>
                <form action="php/book_flight.php" method="post">
                    <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
                    <label for="payment_method">Payment Method:</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="account">From Account Balance</option>
                        <option value="cash">Cash (Not Implemented)</option>
                    </select>
                    <button type="submit">Book Flight</button>
                </form>
            <?php else: ?>
                <p>Your booking status: <?php echo $booking['status']; ?></p>
            <?php endif; ?>

            <a href="messages.php?to=<?php echo $flight['company_id']; ?>">Message Company</a>
        <?php endif; ?>

        <a href="<?php echo ($user_type == 'company') ? 'company_home.php' : 'passenger_home.php'; ?>">Back to Home</a>
    </div>
</body>
</html>
