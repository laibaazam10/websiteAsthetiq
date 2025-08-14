<?php

session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image_path = ''; // Default empty

    // Check if new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = "uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir);
        }

        $image_path = $upload_dir . basename($image_name);
        move_uploaded_file($image_tmp, $image_path);

        $sql = "UPDATE products SET 
                name = '$name',
                description = '$desc',
                price = '$price',
                category = '$category',
                image = '$image_path'
                WHERE id = $id";
    } else {
        // Don't update image
        $sql = "UPDATE products SET 
                name = '$name',
                description = '$desc',
                price = '$price',
                category = '$category'
                WHERE id = $id";
    }

    if ($conn->query($sql)) {
        echo "Product updated successfully.";
        header("Location: viewProduct.php"); // Optional: redirect
    } else {
        echo "Update Error: " . $conn->error;
    }

} else {
    echo "Invalid request.";
}
?>
