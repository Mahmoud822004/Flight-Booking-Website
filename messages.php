<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get messages sent to this user
$sql = "SELECT m.*, u.name as sender_name FROM messages m INNER JOIN users u ON m.from_user_id = u.id WHERE m.to_user_id=$user_id ORDER BY m.timestamp DESC";
$messages = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Messages</h1>
        
        <div class="messages">
            <?php while($message = $messages->fetch_assoc()): ?>
                <div class="message">
                    <p><strong>From:</strong> <?php echo $message['sender_name']; ?></p>
                    <p><?php echo $message['message']; ?></p>
                    <p><small><?php echo $message['timestamp']; ?></small></p>
                </div>
            <?php endwhile; ?>
        </div>

        <h2>Send Message</h2>
        <form action="php/send_message.php" method="post">
            <label for="to_user_id">To User ID:</label>
            <input type="number" id="to_user_id" name="to_user_id" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>

        <a href="<?php echo ($_SESSION['user_type'] == 'company') ? 'company_home.php' : 'passenger_home.php'; ?>">Back to Home</a>
    </div>
</body>
</html>
