<?php
  session_start();
include './includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values from form
    $fbname = $_POST['fbname'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedbacks (fbname, feedback) VALUES ('$fbname', '$feedback')";

    $result = $conn->query($sql);

    if ($result) {
        $_SESSION['feedback_success'] = true;
    } else {
        $_SESSION['feedback_error'] = "Something is Missing... Try Again";
    }

    header("Location: index.php");
    exit();
}
?>