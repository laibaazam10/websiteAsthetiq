<?php

session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_dir = "uploads/";

    // Ensure uploads/ folder exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir);
    }

    $image_path = $upload_dir . basename($image_name);

    if (move_uploaded_file($image_tmp, $image_path)) {
        $sql = "INSERT INTO products (name, description, price, category, image) 
                VALUES ('$name', '$description', '$price', '$category', '$image_path')";

        if ($conn->query($sql)) {
            header("Location: viewProduct.php?new-product-added");
            
        } else {
            echo "Database Error: " . $conn->error;
        }
    } else {
        echo "Failed to upload image.";
    }

} else {
    echo "Invalid request: form not submitted using POST.";
}
?>