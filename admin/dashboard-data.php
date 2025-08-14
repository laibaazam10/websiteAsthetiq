<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

// Fetch latest 3 products
$product_sql = "SELECT * FROM products ORDER BY id DESC LIMIT 3";
$product_result = $conn->query($product_sql);

// Fetch recent 3 orders
$order_sql = "SELECT id, fullname, total_amount, status FROM orders ORDER BY order_date DESC LIMIT 3";
$order_result = $conn->query($order_sql);

?>
