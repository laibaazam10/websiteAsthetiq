<?php
include './includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        // Update password
        $update = "UPDATE users SET password = '$new_password' WHERE email = '$email'";
        if ($conn->query($update)) {
            header("Location: forgot-password.php?status=success");
            exit();
        } else {
            header("Location: forgot-password.php?status=failed");
            exit();
        }

    } else {
        header("Location: forgot-password.php?status=failed");
        exit();
    }
}
?>
