<?php
include '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'passenger') {
    header("Location: ../login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$flight_id = $_POST['flight_id'];
$payment_method = $_POST['payment_method'];

if ($payment_method == 'cash') {
    // Not implemented
    echo "Cash payment not implemented.";
    exit();
}

// Get flight fees
$sql = "SELECT fees FROM flights WHERE id=$flight_id";
$result = $conn->query($sql);
$flight = $result->fetch_assoc();
$fees = $flight['fees'];

// Get user balance
$sql = "SELECT account_balance FROM users WHERE id=$user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$balance = $user['account_balance'];

if ($balance < $fees) {
    echo "Insufficient balance.";
    exit();
}

// Deduct fees
$new_balance = $balance - $fees;
$sql = "UPDATE users SET account_balance=$new_balance WHERE id=$user_id";
$conn->query($sql);

// Book flight
$sql = "INSERT INTO flight_passengers (flight_id, passenger_id, status) VALUES ($flight_id, $user_id, 'pending') ON DUPLICATE KEY UPDATE status='pending'";
$conn->query($sql);

$conn->close();

header("Location: ../flight_info.php?id=$flight_id");
?>
