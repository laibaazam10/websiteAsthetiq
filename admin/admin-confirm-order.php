<?php

session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];

    $sql = "UPDATE orders SET status = 'confirmed' WHERE id = $order_id";

    if ($conn->query($sql)) {
        header("Location: pending-orders.php");
        exit();
    } else {
        echo "Error confirming order: " . $conn->error;
    }
} else {
    echo "Invalid request method.";
}
?>
