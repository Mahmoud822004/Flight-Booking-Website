<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($user_type == 'company') {
        $bio = $_POST['bio'];
        $address = $_POST['address'];
        $location = $_POST['location'];

        // Handle logo upload
        $logo_path = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $target_dir = "../images/";
            $target_file = $target_dir . basename($_FILES["logo"]["name"]);
            move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file);
            $logo_path = $target_file;
        }

        $sql = "UPDATE users SET bio='$bio', address='$address', location='$location', logo_img='$logo_path' WHERE id=$user_id";
    } else if ($user_type == 'passenger') {
        // Handle photo upload
        $photo_path = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $target_dir = "../images/";
            $target_file = $target_dir . basename($_FILES["photo"]["name"]);
            move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            $photo_path = $target_file;
        }

        // Handle passport upload
        $passport_path = '';
        if (isset($_FILES['passport']) && $_FILES['passport']['error'] == 0) {
            $target_dir = "../images/";
            $target_file = $target_dir . basename($_FILES["passport"]["name"]);
            move_uploaded_file($_FILES["passport"]["tmp_name"], $target_file);
            $passport_path = $target_file;
        }

        $sql = "UPDATE users SET photo='$photo_path', passport_img='$passport_path' WHERE id=$user_id";
    }

    if ($conn->query($sql) === TRUE) {
        if ($user_type == 'company') {
            header("Location: ../company_home.php");
        } else {
            header("Location: ../passenger_home.php");
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
