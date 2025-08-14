<?php

session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}


if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");

    
    header("Location: viewProduct.php?deleted=".$id);
    exit();
} else {
    echo "Invalid product ID.";
}
?>
