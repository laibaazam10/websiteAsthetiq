<?php
    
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
    <title>aesthetiq - Shipping & Delivery</title>
    <link rel="icon" type="image/png" href="./images/aesthetiq.png">  
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/animation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

    <!-- Google Fonts CDN -->
    <!-- Font CDN -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Sen&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }

    .hero {
      background-image: linear-gradient(150deg, #27273d, #4C2A59, #9E4B8A);
      color: white;
      padding: 100px 0;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }

    .hero p {
      font-size: 1.2rem;
      margin-top: 15px;
    }

    .section-title {
      text-align: center;
      margin: 60px 0 30px;
      font-weight: bold;
      font-size: 2rem;
    }

    .info-box {
      background: white;
      padding: 30px;
      margin-bottom: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(108, 0, 180, 0.35);
      transition: 0.3s ease;
    }

    .info-box:hover {
      transform: translateY(-5px);
    }

    .info-icon {
      font-size: 2rem;
      color:   #4C2A59;
      margin-bottom: 15px;
    }

    .cta-contact {
      background-color:rgb(216, 191, 209);
      border-left: 5px solid  #4C2A59;
      padding: 25px;
      margin-top: 40px;
      border-radius: 10px;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
    }
  </style>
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



  <!-- Hero Section -->
  <div class="container hero rounded-5">
    <div class="container">
      <h1>Fast, Reliable & Affordable Shipping</h1>
      <p>Delivering across Pakistan with trusted courier partners & real-time tracking.</p>
    </div>
  </div>

  <!-- Shipping Info Section -->
  <section class="container my-5">
    <h2 class="section-title">Our Shipping Services</h2>

    <div class="row">
      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><path fill="currentColor" d="M7 20q-1.25 0-2.125-.875T4 17H2.725q-.425 0-.713-.288T1.725 16t.288-.712t.712-.288h2.05q.425-.475 1-.737T7 14t1.225.263t1 .737H13.4l2.1-9H5.75q-.425 0-.712-.288T4.75 5t.288-.712T5.75 4h11q.5 0 .8.375t.175.85L17.075 8H19q.475 0 .9.213t.7.587l1.875 2.475q.275.35.35.763t0 .837L22.15 16.2q-.075.35-.35.575t-.625.225H20q0 1.25-.875 2.125T17 20t-2.125-.875T14 17h-4q0 1.25-.875 2.125T7 20m8.925-7h4.825l.1-.525L19 10h-2.375zm-2.475 1.825l.163-.725q.162-.725.412-1.775q.075-.325.15-.6t.125-.55l.163-.725q.162-.725.412-1.775t.413-1.775l.162-.725L15.5 6l-2.1 9zm-11.7-1.5q-.425 0-.712-.287t-.288-.713t.288-.712t.712-.288h3.5q.425 0 .713.288t.287.712t-.288.713t-.712.287zm2-3.65q-.425 0-.712-.288t-.288-.712t.288-.712t.712-.288h4.5q.425 0 .713.288t.287.712t-.288.713t-.712.287zM7 18q.425 0 .713-.288T8 17t-.288-.712T7 16t-.712.288T6 17t.288.713T7 18m10 0q.425 0 .713-.288T18 17t-.288-.712T17 16t-.712.288T16 17t.288.713T17 18"/></svg>
          </div>
          <h5>Fast Delivery</h5>
          <p>2-3 working days in major cities, 3-5 days in remote areas across Pakistan.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M16 6.25v9.51q-.18.225-.29.49H8.29a2.5 2.5 0 0 0-4.58 0H3a1 1 0 0 1-1-1v-9a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2m6 7.11v2.89h-1.71a2.49 2.49 0 0 0-4.29-.49V7.25h2.43a1 1 0 0 1 .86.49l.91 1.51l1.23 2.05a4 4 0 0 1 .57 2.06"/><path d="M8.5 17.25a2.5 2.5 0 1 1-4.79-1a2.5 2.5 0 0 1 4.79 1m12 0a2.5 2.5 0 1 1-4.79-1q.11-.265.29-.49a2.49 2.49 0 0 1 4.29.49c.14.315.212.656.21 1m-9.5-6H6m5-3H6"/></g></svg>
          </div>
          <h5>Trusted Couriers</h5>
          <p>We partner with TCS, Leopards & other reliable services to ensure safe & timely delivery.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"><path d="M7.5 7.5v10l8 3.5l8-3.5v-10"/><path d="m7.5 7.5l8 3.5l8-3.5"/><path d="m11.5 5.75l8 3.531V12.5"/><path d="m7.5 7.5l8-3.5l8 3.5m-22 6.152l.047.022L5.5 15.5m-3.294-5.022L5.5 12M2.865 7.283L5.5 8.5m10 2.5v10"/></g></svg>
          </div>
          <h5>Free Shipping</h5>
          <p>Enjoy free shipping on orders above Rs. 3,000 nationwide.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><path fill="currentColor" d="M7 20q-1.25 0-2.125-.875T4 17H2.725q-.425 0-.713-.288T1.725 16t.288-.712t.712-.288h2.05q.425-.475 1-.737T7 14t1.225.263t1 .737H13.4l2.1-9H7.75q-.425 0-.712-.288T6.75 5t.288-.712T7.75 4h9q.5 0 .8.375t.175.85L17.075 8H19q.475 0 .9.213t.7.587l1.875 2.475q.275.35.35.763t0 .837L22.15 16.2q-.075.35-.35.575t-.625.225H20q0 1.25-.875 2.125T17 20t-2.125-.875T14 17h-4q0 1.25-.875 2.125T7 20m8.925-7h4.825l.1-.525L19 10h-2.375zM15.5 6l-2.1 9l.05-.175zm-12 4H1.95q-.3 0-.437-.262t.037-.513l2.5-3.575q.125-.15.288-.1t.162.25V8h1.55q.3 0 .437.263t-.037.512l-2.5 3.575q-.125.15-.288.1T3.5 12.2zM7 18q.425 0 .713-.288T8 17t-.288-.712T7 16t-.712.288T6 17t.288.713T7 18m10 0q.425 0 .713-.288T18 17t-.288-.712T17 16t-.712.288T16 17t.288.713T17 18"/></svg>
          </div>
          <h5>Same Day Delivery</h5>
          <p>Available in selected cities for urgent orders. T&C apply.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 512 512"><path fill="currentColor" fill-rule="evenodd" d="M256 42.667c82.475 0 149.334 66.859 149.334 149.333c0 27.204-7.254 52.694-19.983 74.676Q372.62 288.657 256 490.667q-116.622-202.01-129.35-223.991c-12.73-21.982-19.984-47.472-19.984-74.676c0-82.474 66.859-149.333 149.333-149.333M256 128c-35.346 0-64 28.654-64 64s28.654 64 64 64s64-28.653 64-64c0-35.346-28.653-64-64-64"/></svg>
          </div>
          <h5>Real-Time Tracking</h5>
          <p>Get SMS/email updates & track your order live using tracking ID.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 anim-cards">
        <div class="info-box text-center">
          <div class="info-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"><path fill="currentColor" d="M7.5 4.75a.75.75 0 1 0 0 1.5a.75.75 0 0 0 0-1.5m-2.25.75a2.25 2.25 0 1 1 3 2.122v3.906q.13-.096.27-.178c.949-.572 2.165-.739 3.198-.88l.179-.025c1.161-.162 2.102-.322 2.777-.777c.505-.342.937-.91 1.048-2.056a2.25 2.25 0 1 1 1.504.018c-.126 1.577-.738 2.622-1.712 3.28c-1.013.685-2.322.87-3.41 1.02l-.025.004c-1.17.162-2.107.292-2.786.7c-.315.19-.562.436-.737.782c-.18.354-.306.856-.306 1.584v1.378a2.251 2.251 0 1 1-1.5 0V7.622A2.25 2.25 0 0 1 5.25 5.5m11.25-.75a.75.75 0 1 0 0 1.5a.75.75 0 0 0 0-1.5m-9 13a.75.75 0 1 0 0 1.5a.75.75 0 0 0 0-1.5"/></svg>
          </div>
          <h5>Platform Integration</h5>
          <p>Connect with 20+ ecommerce platforms & manage orders from one dashboard.</p>
        </div>
      </div>
    </div>

    <!-- Contact / CTA -->
    <div class="cta-contact mt-5">
      <h5>Need Help with Delivery?</h5>
      <p>For bulk orders, delivery issues, or tracking assistance, reach out via our <a href="contact.php" class="text-decoration-none text-black fw-semibold">Contact Page</a> or email: <span class="fw-semibold text-black">support.aesthetiq@gmail.com</span></p>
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

  <!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>