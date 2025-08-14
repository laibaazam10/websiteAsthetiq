<?php

session_start();
include './includes/db.php';
include './includes/header.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $con_name = $_POST['con-name'];
    $con_email = $_POST['con-email'];
    $con_msg = $_POST['con-msg'];
    
    $sql = "INSERT INTO contacts (con_name, con_email, con_msg) VALUES ('$con_name', '$con_email', '$con_msg')";

    $result = $conn->query($sql);

    if ($result) {
        $_SESSION['contact_success'] = true;
    } else {
        $_SESSION['contact_error'] = "Something is Missing... Try Again";
    }

    header("Location: contact.php");
    exit();

}
?>