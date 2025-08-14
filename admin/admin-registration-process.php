<?php
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username = $_POST['admin_username'];
    $admin_password = password_hash(trim($_POST['admin_password']), PASSWORD_DEFAULT);

    $sql = "INSERT INTO admin_users (admin_username, admin_password) VALUES ('$admin_username', '$admin_password')";

    if ($conn->query($sql)) {
        header("Location: admin-login.php?register=success");
        exit();
    } else {
        echo "Registration Failed";
    }
}
?>
