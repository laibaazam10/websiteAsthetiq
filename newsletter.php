<?php 
session_start();
include './includes/db.php';
include './includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $news_email = $_POST['news-email'];

    $sql = "INSERT INTO newsletter (news_email) VALUES ('$news_email')";

    $result = $conn->query($sql);

    if ($result) {
        $_SESSION['newsletter_success'] = true;
    } else {
        $_SESSION['newsletter_error'] = "Something went wrong! Try Again";
    }

    header("Location: index.php");
    exit();
}
?>