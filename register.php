<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aesthetiq - Registeration</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

    <!-- Google Fonts CDN -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sen&display=swap" rel="stylesheet">
    
</head>
<body>
<div class="container-fluid min-vh-100 d-flex align-items-center">
  <div class="row w-100">
    
    <!-- Left Branding/Image -->
    <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center">
      <img src=".\girl\reg.jpg" class="img-fluid w-50">
      <h4 class="">Join Us!</h4>
      <p class="text-muted text-center px-5">Create an account to explore amazing products and deals.</p>
    </div>

    <!-- Register Form -->
    <div class="col-lg-6 d-flex align-items-center justify-content-center">
      <div class="w-75">
        <h3 class="mb-4 fw-bold">Create Account</h3>
        <form action="registration_process.php" method="POST">
          <div class="row">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="username" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-vp text-white w-100">Register</button>
          <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a></p>
        </form>
      </div>
    </div>

  </div>
</div>
</body>

</html>
