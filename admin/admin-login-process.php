<?php
    session_start();
    include '../includes/db.php';
    include '../includes/header.php';

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $admin_username = $_POST['admin_username'];
        $admin_password = trim($_POST['admin_password']);

        $sql = "SELECT * FROM admin_users where admin_username = '$admin_username'";

        $result = $conn->query($sql);


        if ($result && $result->num_rows > 0) {

            $row = $result->fetch_assoc();

                
            if (!password_verify($admin_password, $row['admin_password'])) {
                $_SESSION['admin_user'] = $row['admin_username'];
                $admin_user_id = $_SESSION['admin_user_id'] = $row['id'];  // If column is `id`

                header("Location: adminDashboard.php");
                exit();
            } else {

                ?>
                    <div class="container mt-5 w-50">
                    <p class="alert alert-warning">Incorrect Password</p>
                    </div>

                <?php
            }
            

        } else {
            ?>
                    <div class="container mt-5 w-50">
                    <p class="alert alert-danger">User Not Found</p>
                    </div>
            <?php
        }
        
        ?>
        
                    <div class="container mt-3 w-50">
                        <a href="admin-login.php" class="btn btn-primary">Try Again</a>
                    </div>

        <?php

    }

?>