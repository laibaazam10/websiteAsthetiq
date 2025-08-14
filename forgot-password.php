<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aesthetiq - Reset Password</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

    <!-- Google Fonts CDN -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sen&display=swap" rel="stylesheet">
    

</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 bg-white p-4 rounded shadow-sm">
            <h2 class="text-center mb-4">Reset Password</h2>

            <?php
            if (isset($_GET['status']) && $_GET['status'] == 'success') {
                echo '<div class="alert alert-success text-center">Password successfully updated!</div>';
            } elseif (isset($_GET['status']) && $_GET['status'] == 'failed') {
                echo '<div class="alert alert-danger text-center">Invalid email or something went wrong.</div>';
            }
            ?>

            <form action="forget-password-process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Registered Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Change Password</button>

                <p class="text-center mt-3">
                    <a href="login.php">Back to Login</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>
