<?php 
session_start();
include './includes/db.php';
include './includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);   

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {

            // Set session values
            $_SESSION['user'] = $row['username'];
            $user_id = $_SESSION['user_id'] = $row['id'];

            header("Location: index.php");
            exit();

        } else {
            echo '
            <div class="container mt-5 w-50">
                <p class="alert alert-warning text-center">Incorrect Password</p>
                <div class="text-center mt-3">
                    <a href="login.php" class="btn btn-primary">Try Again</a>
                </div>
            </div>';
        }

    } else {
        echo '
        <div class="container mt-5 w-50">
            <p class="alert alert-danger text-center">No account found with this email</p>
            <div class="text-center mt-3">
                <a href="login.php" class="btn btn-primary">Try Again</a>
            </div>
        </div>';
    }
}
?>
