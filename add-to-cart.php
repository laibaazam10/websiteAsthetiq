<?php
session_start();
include './includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    

    // Check if this product is already in cart for this user
    $check_cart = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $result = $conn->query($check_cart);

    if ($result->num_rows > 0) {
        // Product already in cart → increase quantity
        $conn->query("UPDATE cart SET quantity = $quantity WHERE user_id = '$user_id' AND product_id = '$product_id'");
    } else {
        // Insert new product into cart
        $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', $quantity)";
        $conn->query($insert);
    }

    header("Location: index.php");
    exit();
} else {
    echo "Invalid request.";
}
?>
