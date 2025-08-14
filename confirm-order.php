<?php
session_start();
include './includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
$bank_account = isset($_POST['bank_account']) ? mysqli_real_escape_string($conn, $_POST['bank_account']) : '';
$payment_reference = isset($_POST['payment_reference']) ? mysqli_real_escape_string($conn, $_POST['payment_reference']) : '';
$total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);

$payment_status = ($payment_method === 'COD') ? 'Unpaid' : 'Paid';

// Insert order
$conn->query("INSERT INTO orders (user_id, fullname, email, phone, address, city, postal_code, payment_method, bank_account, payment_reference, payment_status, total_amount, status) 
VALUES ('$user_id', '$fullname', '$email', '$phone', '$address', '$city', '$postal_code', '$payment_method', '$bank_account', '$payment_reference', '$payment_status', '$total_amount', 'Pending')");

$order_id = $conn->insert_id;

// Insert order items
$cart_result = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id'");
while ($cart = $cart_result->fetch_assoc()) {
    $product_id = $cart['product_id'];
    $quantity = $cart['quantity'];
    $price_result = $conn->query("SELECT price FROM products WHERE id = '$product_id'");
    $price = $price_result->fetch_assoc()['price'];

    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$product_id', '$quantity', '$price')");
}

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id = '$user_id'");

// Redirect
header("Location: thank-you.php");
exit();
?>
