<?php
include './includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values from form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists (optional but recommended)
    $checkEmail = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = $conn->query($checkEmail);

    if ($checkResult->num_rows > 0) {
        echo "<div class='alert alert-danger text-center'>Email already registered. Please login.</div>";
    } else {
        // Insert into database
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

        if ($conn->query($sql)) {
            header("Location: login.php?register=success");
            exit();
        } else {
            echo "<div class='alert alert-danger text-center'>Registration Failed. Please try again.</div>";
        }
    }
}
?>
