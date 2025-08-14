<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Login</title>
    <link rel="icon" type="image/png" href="../images/aesthetiq.png">  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 bg-white p-4 rounded shadow-sm">
                <h2 class="text-center mb-4">Login</h2>

                <?php
                if (isset($_GET['register']) && $_GET['register'] == 'success') {

                ?>

                    <div id="reg_msg" class="alert alert-success">
                        You Are Registered
                    </div>

                <?php
                }
                ?>


                <form method="POST" action="admin-login-process.php">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="admin_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="admin_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Login</button>
                    <p class="text-center mt-3">Don't have an account? <a href="admin-register.php">Register</a></p>
                </form>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            let reg_msg = document.getElementById("reg_msg")
            if (reg_msg) {
                reg_msg.style.display = 'none'
            }

        }, 3000);
    </script>

</body>

</html>