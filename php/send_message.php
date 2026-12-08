<?php
include '../db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$from_user_id = $_SESSION['user_id'];
$to_user_id = $_POST['to_user_id'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (from_user_id, to_user_id, message) VALUES ($from_user_id, $to_user_id, '$message')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../messages.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
