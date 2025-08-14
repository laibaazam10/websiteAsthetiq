<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aesthetiq - About</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    
    <!-- Font CDN -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sen&display=swap" rel="stylesheet">

</head>
<body><?php
    
  session_start();
  include "card.php";
if (isset($_SESSION['user'])) {
$user_id = $_SESSION['user_id'];
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aesthetiq</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

    <!-- Google Fonts CDN -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sen:wght@400..800&display=swap" rel="stylesheet">
    
</head>
<body>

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
          <a class="nav-link links position-relative mt-1" aria-current="page" href="index.php">Home</a>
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
        <a href="my-cart.php" class="btn btn-sm text-white btn-atc">Visit Cart</a>
      </div>
      <div class="modal-body">
        <a href="my-orders.php" class="btn btn-sm text-white btn-atc">Visit Orders</a>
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

<div class="container rounded-5 about-hero text-white text-center py-5">
  <h1 class="mt-5 pt-5">About Us</h1>
  <p class="mb-5 pb-5">Inspired by passion, driven by elegance. Join us on a journey to restyle your Life</p>
</div>



<section class="container text-center my-5">
    <h2 class="fw-bold mb-3">Who We Are</h2>
    <p>Discover a delightful collection of everyday elegance. From stylish handbags and chic wallets to thoughtful greeting cards, luxury perfumes, and beauty products.</p>
    <p>Whether you're shopping for yourself or finding the perfect present, our carefully curated items are designed to add charm and style to every moment.</p>
  </section>

  <!-- Image Cards -->
  <section class="container mb-5 anim-cards">
    <div class="row g-4">
      <div class="col-sm-12 col-md-4">
        <div class="card h-100 shadow rounded-4 overflow-hidden">
          <img src="./images/aboutpic1.jpg" class="card-img-top img-fluid" alt="Image 1">
        </div>
      </div>
      <div class="col-sm-12 col-md-4">
        <div class="card h-100 shadow rounded-4 overflow-hidden">
          <img src="./images/shopp.jpg" class="card-img-top img-fluid" alt="Image 2">
        </div>
      </div>
      <div class="col-sm-12 col-md-4">
        <div class="card h-100 shadow rounded-4 overflow-hidden">
          <img src="./images/sho.jpg" class="card-img-top img-fluid" alt="Image 3">
        </div>
      </div>
    </div>
  </section>

  <!-- Mission Section -->
  <section class="bg-light py-5 mt-auto anim-cards">
    <div class="container text-center">
      <h3 class="fw-bold mb-3">Our Mission</h3>
      <p class="mb-0">
        At our shopping stationery, we aim to bring style, quality, and elegance into everyday moments. 
        We are dedicated to offering a diverse range of products — from beautiful greeting cards and trendy handbags 
        to classic wallets, luxurious perfumes, and trusted beauty essentials. Our mission is to make shopping a joyful experience 
        by helping customers express themselves, celebrate others, and feel confident in their personal style.
      </p>
    </div>
  </section>





<footer class="text-white pt-5 pb-5 main-footer">
  <div class="container-fluid">
    <div class="container">

      <div class="row">
        <!-- Left Logo -->
        <div class="col-12 col-md-3 text-center text-md-start mb-3 mb-md-0 mt-3">
          <a href="index.php" class="position-relative links">
            <img src="./images/aesthetiq-white.png" class="img-fluid" alt="logo" style="max-width: 150px;">
          </a>
        </div>

        <!-- Top Section: Links + Icons -->
        <div class="col-12 col-md-9">
          <div class="row align-items-center">
            <!-- Nav Links -->
            <div class="col-12 col-md-8 mb-3 mb-md-0">
              <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3">
                <a href="products.php" class="text-white text-decoration-none position-relative links">Products</a>
                <a href="about.php" class="text-white text-decoration-none position-relative links">About</a>
                <a href="contact.php" class="text-white text-decoration-none position-relative links">Contact</a>
                <a href="legal.php" class="text-white text-decoration-none position-relative links">Legal</a>
              </div>
            </div>

            <!-- Social Icons -->
            <div class="col-12 col-md-4 d-flex justify-content-center justify-content-md-end gap-3">
              <!-- Icons go here -->
              <a href="#" class="text-white con-links">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" d="M9.5 22.5h4v-9h3l1-4h-4v-2a2 2 0 0 1 2-2h2v-4h-4a4 4 0 0 0-4 4v4h-3v4h3z" stroke-width="1"/></svg>
              </a>
              <a href="#" class="text-white con-links">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 16 16"><path fill="#fff" d="M9.294 6.928L14.357 1h-1.2L8.762 6.147L5.25 1H1.2l5.31 7.784L1.2 15h1.2l4.642-5.436L10.751 15h4.05zM7.651 8.852l-.538-.775L2.832 1.91h1.843l3.454 4.977l.538.775l4.491 6.47h-1.843z"/></svg>
              </a>
              <a href="#" class="text-white con-links">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"><path fill="#fff" d="M13.794 2.642c4.68.9 7.86 4.954 7.7 9.773c-.147 4.444-3.742 8.318-8.27 8.873a9.55 9.55 0 0 1-5.318-.86a1.37 1.37 0 0 0-.84-.082c-1.356.325-2.701.694-4.05 1.045c-.148.038-.3.064-.516.109c.405-1.482.783-2.904 1.187-4.32c.103-.358.074-.644-.091-.995c-1.575-3.345-1.438-6.627.708-9.66c2.151-3.042 5.187-4.34 8.92-3.96c.176.017.351.042.57.077m5.914 11.004c.268-1.096.3-2.207.038-3.298c-.788-3.288-2.834-5.419-6.16-6.093c-3.263-.66-6.003.44-7.936 3.138c-1.936 2.702-1.978 5.6-.38 8.503c.205.373.26.68.135 1.078c-.228.728-.405 1.472-.628 2.298c.925-.24 1.736-.47 2.558-.65c.233-.051.538-.024.742.088c4.696 2.585 10.277.2 11.63-5.064"/><path fill="#fff" d="M9.745 8.158c.179.427.3.84.51 1.203c.3.518.209.953-.205 1.318c-.445.392-.379.725-.06 1.175c.735 1.036 1.658 1.813 2.823 2.322c.32.14.563.164.77-.157c.086-.132.206-.24.306-.364c.583-.726.4-.72 1.324-.319c.291.127.582.262.851.428c.27.165.68.335.732.57c.118.52-.048 1.048-.482 1.434c-.8.712-1.72.83-2.725.552c-2.174-.6-3.846-1.904-5.127-3.71c-.452-.637-.856-1.344-1.11-2.078c-.308-.894-.09-1.756.546-2.513c.375-.445.83-.545 1.325-.426c.199.048.338.344.522.565"/></svg>
              </a>
              <a href="#" class="text-white con-links">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 256 256"><path fill="#fff" d="M128 82a46 46 0 1 0 46 46a46.06 46.06 0 0 0-46-46m0 80a34 34 0 1 1 34-34a34 34 0 0 1-34 34m48-136H80a54.06 54.06 0 0 0-54 54v96a54.06 54.06 0 0 0 54 54h96a54.06 54.06 0 0 0 54-54V80a54.06 54.06 0 0 0-54-54m42 150a42 42 0 0 1-42 42H80a42 42 0 0 1-42-42V80a42 42 0 0 1 42-42h96a42 42 0 0 1 42 42ZM190 76a10 10 0 1 1-10-10a10 10 0 0 1 10 10"/></svg>
              </a>
            </div>
          </div>

          <!-- Divider -->
          <hr class="border-white mt-4">

          <!-- Bottom Links -->
          <div class="row">
            <div class="col mt-3">
              <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3">
                <a href="policy.php" class="text-white text-decoration-none position-relative links">Privacy Policy</a>
                <a href="terms-and-conditions.php" class="text-white text-decoration-none position-relative links">Terms & Conditions</a>
                <a href="returns.php" class="text-white text-decoration-none position-relative links">Returns and Refunds</a>
                <a href="shipping.php" class="text-white text-decoration-none position-relative links">Shipping & Delivery</a>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>