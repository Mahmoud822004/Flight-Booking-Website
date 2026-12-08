<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Get user info
$sql = "SELECT * FROM users WHERE id=$user_id";
$user_result = $conn->query($sql);
$user = $user_result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];

    if ($user_type == 'company') {
        $bio = $_POST['bio'];
        $address = $_POST['address'];
        $location = $_POST['location'];

        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $target_dir = "images/";
            $target_file = $target_dir . basename($_FILES["logo"]["name"]);
            move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file);
            $logo_path = $target_file;
            $sql = "UPDATE users SET name='$name', email='$email', tel='$tel', bio='$bio', address='$address', location='$location', logo_img='$logo_path' WHERE id=$user_id";
        } else {
            $sql = "UPDATE users SET name='$name', email='$email', tel='$tel', bio='$bio', address='$address', location='$location' WHERE id=$user_id";
        }
    } else {
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $target_dir = "images/";
            $target_file = $target_dir . basename($_FILES["photo"]["name"]);
            move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            $photo_path = $target_file;
            $sql = "UPDATE users SET name='$name', email='$email', tel='$tel', photo='$photo_path' WHERE id=$user_id";
        } else {
            $sql = "UPDATE users SET name='$name', email='$email', tel='$tel' WHERE id=$user_id";
        }
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: profile.php");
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
    <title>Profile - Flight Booking</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <div class="container">
        <h1>Edit Profile</h1>
        <form action="profile.php" method="post" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>

            <label for="tel">Telephone:</label>
            <input type="tel" id="tel" name="tel" value="<?php echo $user['tel']; ?>" required>

            <?php if ($user_type == 'company'): ?>
                <label for="bio">Bio:</label>
                <textarea id="bio" name="bio"><?php echo $user['bio']; ?></textarea>

                <label for="address">Address:</label>
                <textarea id="address" name="address"><?php echo $user['address']; ?></textarea>

                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?php echo $user['location']; ?>">

                <label for="logo">Logo Image:</label>
                <input type="file" id="logo" name="logo" accept="image/*">
                <?php if ($user['logo_img']): ?>
                    <img src="<?php echo $user['logo_img']; ?>" alt="Current Logo" width="100">
                <?php endif; ?>
            <?php else: ?>
                <label for="photo">Photo:</label>
                <input type="file" id="photo" name="photo" accept="image/*">
                <?php if ($user['photo']): ?>
                    <img src="<?php echo $user['photo']; ?>" alt="Current Photo" width="100">
                <?php endif; ?>
            <?php endif; ?>

            <button type="submit">Update Profile</button>
        </form>

        <a href="<?php echo ($user_type == 'company') ? 'company_home.php' : 'passenger_home.php'; ?>">Back to Home</a>
    </div>
</body>
</html>
