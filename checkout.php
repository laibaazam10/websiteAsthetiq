<?php
session_start();
include './includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Cart for Summary & Total
$cart_sql = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'";
$cart_result = $conn->query($cart_sql); 

$grand_total = 0;
$cart_items = [];
while ($item = $cart_result->fetch_assoc()) {
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
    $cart_items[] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aesthetiq - Checkout</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

    <!-- Font CDN -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sen&display=swap" rel="stylesheet">
    
</head>
<body>

<div class="headline mx-5 rounded-bottom-circle">
  <p class="py-2 container text-white text-center">New Arrivals Are Waiting For You | Explore Your Stylish Life Style</p>
</div>

<!-- Navbar -->

<div class="container-fluid sticky-top bg-light">
    <nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-block img-fluid mx-auto position-relative links" href="index.php">
      <img src="./images/aesthetiq.png" class="asthetiq-logo " alt="logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link links position-relative active mt-1" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link links position-relative mt-1" href="products.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link links position-relative mt-1" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link links position-relative mt-1" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <p class="nav-link links position-relative fw-bolder mt-1"><?php if (isset($_SESSION['user'])) { echo ucfirst($user = $_SESSION['user']); }?>  </p>
        </li>
        
        <li class="nav-item">
          <a class="nav-link links position-relative mt-1" href="my-cart.php">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 32 32"><circle cx="10" cy="28" r="2" fill="#1f1f1f"/><circle cx="24" cy="28" r="2" fill="#1f1f1f"/><path fill="#1f1f1f" d="M28 7H5.82L5 2.8A1 1 0 0 0 4 2H0v2h3.18L7 23.2a1 1 0 0 0 1 .8h18v-2H8.82L8 18h18a1 1 0 0 0 1-.78l2-9A1 1 0 0 0 28 7m-2.8 9H7.62l-1.4-7h20.53Z"/></svg>
          <?php
          if (isset($_SESSION['user'])) {
          $sql = "SELECT COUNT(*) AS Total_Items FROM cart WHERE user_id = '$user_id'";
          $result = $conn->query($sql);
          if ($result) {
          $row = $result->fetch_assoc();
          $total_cart_items = $row['Total_Items'];
          }
          ?>
          <sup>
          <span class="badge bg-dark text-white fw-medium rounded-circle"><?= $total_cart_items; ?></span>
          </sup>
          <?php } ?>

          </a>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link links position-relative" data-bs-toggle="modal" data-bs-target="#exampleModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="37" viewBox="0 0 22 22"><g fill="currentColor"><path fill-rule="evenodd" d="M16 7a4 4 0 1 1-8 0a4 4 0 0 1 8 0m-2 0a2 2 0 1 1-4 0a2 2 0 0 1 4 0" clip-rule="evenodd"/><path d="M16 15a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v6H6v-6a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3v6h-2z"/></g></svg>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>
</div>
<?php

  if (!isset($_SESSION['user'])) {

  ?>
<!-- Login Modal -->
 <!-- Welcome Guest -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Welcome to aesthetiq</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Login To Experience The Best Online Shopping Platform</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn text-white btn-atc" data-bs-dismiss="modal">Close</button>
        <a href="login.php" class="btn text-white btn-login">Login</a>
      </div>
    </div>
  </div>
</div>
<?php 
  }
?>

<?php

  if (isset($_SESSION['user'])) {
  ?>

<!-- After Login Modal -->
 <!-- Welcome User -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Hello,
          <?php echo $user = $_SESSION['user']; ?>
        </h1>
        
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <a href="my-cart.php" class="btn btn-sm text-white btn-atc">Visit Your Cart</a>
      </div>
      <div class="modal-body">
        <a href="my-orders.php" class="btn btn-sm text-white btn-atc">Visit Your Orders</a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn text-white btn-atc" data-bs-dismiss="modal">Close</button>
        <a href="logout.php" class="btn text-white btn-login">Logout</a>
      </div>
    </div>
  </div>
</div>

<?php 
}
?> 

<div class="container my-5">
    <div class="row g-5">
        <div class="col-md-7">
            <h4 class="mb-3">Billing Information</h4>
            <form method="POST" action="confirm-order.php">
                <div class="row g-3">
                    <div class="col-12">
                      <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="col-12">
                      <input type="email" name="email" class="form-control" placeholder="Email" required>
                  </div>
                    <div class="col-12">
                      <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                    </div>
                    <div class="col-12">
                      <textarea name="address" class="form-control" placeholder="Address" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="city" class="form-control" placeholder="City" required>
                    </div>
                    <div class="col-md-6">
                      <input type="text" name="postal_code" class="form-control" placeholder="Postal Code" required>
                    </div>

                    <div class="col-12">
                        <select name="payment_method" id="payment_method" class="form-select" onchange="togglePaymentDetails()" required>
                            <option value="COD">Cash on Delivery</option>
                            <option value="BankTransfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div id="paymentDetails" style="display:none;">
                        <div class="col-12 mt-3">
                            <input type="text" name="bank_account" class="form-control" placeholder="Bank Account / Card Number">
                        </div>
                        <div class="col-12 mt-3">
                            <input type="text" name="payment_reference" class="form-control" placeholder="Payment Reference / Txn ID">
                        </div>
                    </div>

                    <input type="hidden" name="total_amount" value="<?= $grand_total ?>">

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-explore text-white w-100">Proceed to Confirm</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-5">
            <h4 class="mb-3">Your Cart</h4>
            <ul class="list-group mb-3">
                <?php foreach ($cart_items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <div>
                            <h6><?= htmlspecialchars($item['name']) ?></h6>
                            <small>Qty: <?= $item['quantity'] ?></small>
                        </div>
                        <span><?= $item['price'] * $item['quantity'] ?> Rs</span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span><?= $grand_total ?> Rs</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src=".\java-script\script.js"></script>
</body>
</html>
