<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$order_sql = "SELECT orders.id AS order_id, orders.fullname, orders.status, orders.payment_method,
               order_items.quantity, order_items.price AS item_price,
               products.name AS product_name, products.image
                FROM orders
                JOIN order_items ON orders.id = order_items.order_id
                JOIN products ON order_items.product_id = products.id
                WHERE orders.user_id = '$user_id'
                ORDER BY orders.id DESC";

$order_result = $conn->query($order_sql);

?>