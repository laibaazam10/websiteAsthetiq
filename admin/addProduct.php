<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Add Product</title>
  <link rel="icon" type="image/png" href="../images/aesthetiq.png">  
    <link rel="stylesheet" href="./admin-css/admin-styles.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<!-- Sidebar -->
<div class="sidebar position-fixed p-3" id="sidebar">
    <div class="text-center mb-3">
    <h5 class="mt-2">Admin Panel</h5>
    </div>
    <hr class="bg-light" />
    <ul class="nav flex-column">

      <li class="nav-item mb-2">
        <a class="nav-link" href="adminDashboard.php"><i class="fas fa-chart-line me-2"></i>Dashboard</a>
      </li>

      <li class="nav-item mb-2">
        <a class="nav-link active" href="addProduct.php"><i class="fas fa-plus me-2"></i>Add Product</a>
      </li>

      <li class="nav-item mb-2">
      <a class="nav-link d-flex align-items-center" href="viewProduct.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="me-2">
          <path d="M6 9H3c-.55 0-1-.45-1-1s.45-1 1-1h3c.55 0 1 .45 1 1s-.45 1-1 1m0 3H3c-.55 0-1 .45-1 1s.45 1 1 1h3c.55 0 1-.45 1-1s-.45-1-1-1m13.88 6.29l-3.12-3.12c-.86.56-1.89.88-3 .82c-2.37-.11-4.4-1.96-4.72-4.31a5.013 5.013 0 0 1 5.83-5.61c1.95.33 3.57 1.85 4 3.78c.33 1.46.01 2.82-.7 3.9l3.13 3.13c.39.39.39 1.02 0 1.41s-1.03.39-1.42 0M17 11c0-1.65-1.35-3-3-3s-3 1.35-3 3s1.35 3 3 3s3-1.35 3-3M3 19h8c.55 0 1-.45 1-1s-.45-1-1-1H3c-.55 0-1 .45-1 1s.45 1 1 1"/>
        </svg>
        Manage Products
      </a>
      </li>

      <li class="nav-item mb-2">
        <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#ordersSubmenu" role="button" aria-expanded="false" aria-controls="ordersSubmenu">
          <i class="fas fa-box me-2"></i>Manage Orders
        </a>
        
        <div class="collapse ps-3" id="ordersSubmenu">
          <a class="nav-link" href="pending-orders.php"><i class="fas fa-clock me-2"></i>Pending Orders</a>
          <a class="nav-link" href="confirmed-orders.php"><i class="fas fa-check-circle me-2"></i>Confirmed Orders</a>
        </div>
      </li>

      <li class="nav-item mb-2">
      <a class="nav-link d-flex align-items-center" href="messages.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="margin-right: 6px; margin-left: 0; padding-left: 0;"><path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9h8m-8 4h6m4-9a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-5l-5 3v-3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z"/></svg>
        Messages
      </a>
      </li>

      <li class="nav-item mb-2">
        <a class="nav-link" href="admin-logout.php"><i class="fas fa-sign-out-alt me-2"></i></i>Logout</a>
      </li>
      
    </ul>
</div>


<!-- Main Content Area -->
<div class="main-content">
  <div class="container border shadow p-4 bg-white">
    <h3 class="mb-3">Add New Product</h3>

    <form action="insert.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Price ($)</label>
        <input type="number" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control" required>
      </div>

      <button type="submit" class="btn mb-3">Add Product</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
