<?php
session_start();
include '../includes/db.php';
include 'order-details.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Confirmed Orders</title>
  <link rel="icon" type="image/png" href="../images/aesthetiq.png">  
  <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="./admin-css/admin-styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        <a class="nav-link" href="addProduct.php"><i class="fas fa-plus me-2"></i>Add Product</a>
      </li>

      <li class="nav-item mb-2">
      <a class="nav-link d-flex align-items-center" href="viewProduct.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="me-2">
          <path d="M6 9H3c-.55 0-1-.45-1-1s.45-1 1-1h3c.55 0 1 .45 1 1s-.45 1-1 1m0 3H3c-.55 0-1 .45-1 1s.45 1 1 1h3c.55 0 1-.45 1-1s-.45-1-1-1m13.88 6.29l-3.12-3.12c-.86.56-1.89.88-3 .82c-2.37-.11-4.4-1.96-4.72-4.31a5.013 5.013 0 0 1 5.83-5.61c1.95.33 3.57 1.85 4 3.78c.33 1.46.01 2.82-.7 3.9l3.13 3.13c.39.39.39 1.02 0 1.41s-1.03.39-1.42 0M17 11c0-1.65-1.35-3-3-3s-3 1.35-3 3s1.35 3 3 3s3-1.35 3-3M3 19h8c.55 0 1-.45 1-1s-.45-1-1-1H3c-.55 0-1 .45-1 1s.45 1 1 1"/>
        </svg>
        Manage Products
      </a>
      </li>

      <li class="nav-item mb-2 active">
        <a class="nav-link dropdown-toggle active" data-bs-toggle="collapse" href="#ordersSubmenu" role="button" aria-expanded="false" aria-controls="ordersSubmenu">
          <i class="fas fa-box me-2"></i>Manage Orders
        </a>
        
        <div class="collapse ps-3" id="ordersSubmenu">
          <a class="nav-link" href="pending-orders.php"><i class="fas fa-clock me-2"></i>Pending Orders</a>
          <a class="nav-link active" href="confirmed-orders.php"><i class="fas fa-check-circle me-2"></i>Confirmed Orders</a>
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

<!-- Main Content -->
<div class="main-content">
  <h3 class="mb-4 text-center">Confirmed Orders</h3>
  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>Customer's Name</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total Amount</th>
        <th>Details</th>
      </tr>
    </thead>
    <tbody>
    <?php if (!empty($orders)) {
          foreach($orders as $order) {
          $modalId = 'orderModal_' . $order['order_id'];
        ?>
      <tr>
        <td><?= $order['cus_name'] ?></td>
        <td><?= $order['product_name'] ?></td>
        <td><?= $order['o_quantity'] ?></td>
        <td>$<?= $order['product_price'] ?></td>
        <td>$<?= $order['product_price'] * $order['o_quantity'] ?></td>
        <td>
          <button class="btn text-white btn-dark mx-5"
                    data-bs-toggle="modal"
                    data-bs-target="#<?= $modalId; ?>">
                    Details
            </button>
        </td>
      </tr>

      <!-- Order Details Modal -->
           <div class="modal fade" id="<?= $modalId; ?>" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Order Id: <?= $order['order_id']; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row">
            <div class="col-md-6">
              <img src="<?= $order['product_image']; ?>" class="img-fluid rounded">
            </div>
            <div class="col-md-6">
              <h4><?= $order['cus_name']; ?></h4>
              <p><?= $order['o_date']; ?></p>
              <p class="fw-medium">Product: <?= $order['product_name']; ?>  |  Qty: <?= $order['o_quantity']; ?></p>
              <p class="fw-medium">Email: <?= $order['cus_email']; ?></p>
              <p class="fw-medium">Phone: <?= $order['cus_phone']; ?></p>
              <p class="fw-medium">Address: <?= $order['cus_address']; ?></p>
              <p class="fw-medium">City: <?= $order['cus_city']; ?>  |  Post Code: <?= $order['cus_postcode']; ?></p>
              <p class="fw-medium">Payment Method: <?= $order['pay_method']; ?></p>
              <p class="fw-medium">Total Amount: <?= $order['total_amount']; ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>

      <?php } // End For Each

      } else { ?>
      <p class="text-center mb-5">No Orders Found</p>
    <?php } ?>
     
      </tbody>
  </table>  
</div>




    

<!-- Bootstrap Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        
</body>
</html>
