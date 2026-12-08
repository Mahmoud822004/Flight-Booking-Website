<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'passenger') {
    header("Location: login.html");
    exit();
}

$flights = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from = $_POST['from'];
    $to = $_POST['to'];

    $sql = "SELECT * FROM flights WHERE itinerary LIKE '%$from%' AND itinerary LIKE '%$to%' AND completed=0";
    $result = $conn->query($sql);
    $flights = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Flight - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Search Flights</h1>
        <form action="search_flight.php" method="post">
            <label for="from">From:</label>
            <input type="text" id="from" name="from" required>

            <label for="to">To:</label>
            <input type="text" id="to" name="to" required>

            <button type="submit">Search</button>
        </form>

        <?php if (!empty($flights)): ?>
            <h2>Available Flights</h2>
            <ul>
                <?php foreach($flights as $flight): ?>
                    <li>
                        <a href="flight_info.php?id=<?php echo $flight['id']; ?>">
                            <?php echo $flight['name']; ?> - <?php echo $flight['itinerary']; ?> - $<?php echo $flight['fees']; ?> - <?php echo $flight['start_time']; ?> to <?php echo $flight['end_time']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <a href="passenger_home.php">Back to Home</a>
    </div>
</body>
</html>
