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
    <title>aesthetiq - Home</title>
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

<!-- Hero Section Crousel -->

<div id="carouselExampleCaptions" class="carousel slide container-fluid px-5" data-bs-ride="carousel" data-bs-interval="1600">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  <div class="carousel-inner rounded-5">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <div class="row d-flex align-items-center px-3 py-5">
        <div class="col-12 col-md-6 text-center mb-4 mb-md-0">
          <img src="./images/pen.jpg" class="img-fluid w-50 mx-auto" alt="pen">
        </div>
        <div class="col-12 col-md-6 text-white text-center text-md-start">
          <h5>First slide label</h5>
          <p>Some representative placeholder content for the first slide.</p>
          <a href="products.php" class="btn btn-outline-light px-5">Explore</a>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <div class="row d-flex align-items-center px-3 py-5">
        <div class="col-12 col-md-6 text-center mb-4 mb-md-0">
          <img src="./images/pen.jpg" class="img-fluid w-50 mx-auto" alt="pen">
        </div>
        <div class="col-12 col-md-6 text-white text-center text-md-start">
          <h5>Second slide label</h5>
          <p>Some representative placeholder content for the second slide.</p>
          <a href="products.php" class="btn btn-outline-light px-5">Explore</a>
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <div class="row d-flex align-items-center px-3 py-5">
        <div class="col-12 col-md-6 text-center mb-4 mb-md-0">
          <img src="./images/pen.jpg" class="img-fluid w-50 mx-auto" alt="pen">
        </div>
        <div class="col-12 col-md-6 text-white text-center text-md-start">
          <h5>Third slide label</h5>
          <p>Some representative placeholder content for the third slide.</p>
          <a href="products.php" class="btn btn-outline-light px-5">Explore</a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Category Icons -->
<div class="container my-5">
  <div class="row justify-content-center text-center g-4">

    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Pen -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="1"><path d="M16 3L4.75 15.75L2 17L.5 23.5L7 22l1.25-2.75L21 8zM4.745 15.755l3.5 3.5M5 19L.5 23.5"/><path d="M16 3L18.5.5L23 1l.5 4.5L21 8m-5-5L13.5.5l-7 10l-2-.001"/></g></svg>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Gift -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24"><path fill="currentColor" d="M19.435 5.568h-2.38a1.98 1.98 0 0 0-.51-1.92a2.02 2.02 0 0 0-2.83 0L12 5.367l-1.71-1.719a2 2 0 0 0-2.83 0a1.98 1.98 0 0 0-.51 1.92H4.565a1.5 1.5 0 0 0-1.5 1.5v1A1.49 1.49 0 0 0 4 9.448v8.99a2.507 2.507 0 0 0 2.5 2.5h11a2.5 2.5 0 0 0 2.5-2.5v-8.98a1.51 1.51 0 0 0 .94-1.39v-1a1.5 1.5 0 0 0-1.505-1.5M8.165 4.357a1 1 0 0 1 1.41 0l1.21 1.211h-2.77a.99.99 0 0 1 .15-1.211M11 19.938H6.5a1.5 1.5 0 0 1-1.5-1.5v-8.87h6Zm0-11.37H4.565a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5H11Zm3.43-4.211A1 1 0 0 1 16 5.568h-2.78ZM19 18.438a1.5 1.5 0 0 1-1.5 1.5H13V9.568h6Zm.94-10.37a.5.5 0 0 1-.5.5H13v-2h6.44a.5.5 0 0 1 .5.5Z"/></svg>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Hand Bag -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 16 16"><path fill="currentColor" d="M8 1a2 2 0 0 1 2 2v2H6V3a2 2 0 0 1 2-2m3 4V3a3 3 0 1 0-6 0v2H3.36a1.5 1.5 0 0 0-1.483 1.277L.85 13.13A2.5 2.5 0 0 0 3.322 16h9.355a2.5 2.5 0 0 0 2.473-2.87l-1.028-6.853A1.5 1.5 0 0 0 12.64 5zm-1 1v1.5a.5.5 0 0 0 1 0V6h1.639a.5.5 0 0 1 .494.426l1.028 6.851A1.5 1.5 0 0 1 12.678 15H3.322a1.5 1.5 0 0 1-1.483-1.723l1.028-6.851A.5.5 0 0 1 3.36 6H5v1.5a.5.5 0 1 0 1 0V6z"/></svg>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Art -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24"><path fill="currentColor" d="M4.616 21q-.691 0-1.153-.462T3 19.385V8.615q0-.69.463-1.152T4.615 7h4.27l2.55-2.55q.242-.242.565-.242t.566.242L15.116 7h4.269q.69 0 1.153.463T21 8.616v10.769q0 .69-.462 1.153T19.385 21zm0-1h14.769q.23 0 .423-.192t.192-.424V8.616q0-.231-.192-.424T19.385 8H4.615q-.23 0-.423.192T4 8.616v10.769q0 .23.192.423t.423.192m6.597-2.961l-1.427-1.725q-.131-.143-.314-.143q-.182 0-.313.162l-1.154 1.52q-.162.213-.05.43t.354.217h7.538q.243 0 .354-.217t-.03-.43l-2.02-2.713q-.13-.161-.323-.161q-.192 0-.323.162zM16.923 13q.471 0 .793-.322t.322-.793t-.322-.794t-.793-.322t-.793.322t-.322.793t.322.794t.793.322m-6.784-6h3.723L12 5.139zM4 20V8z"/></svg>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Perfume -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M9.95 1.25h.1c.664 0 1.237 0 1.696.062c.492.066.963.215 1.345.597s.531.854.597 1.345c.04.289.054.623.059.996h.573a5.75 5.75 0 0 1 2.571.607l.118.06c.944-1.02 2.614-1.04 3.866-.317c1.412.815 2.273 2.564 1.44 4.007s-2.778 1.571-4.19.756c-1.12-.647-1.895-1.882-1.749-3.086l-.156-.078a4.25 4.25 0 0 0-1.9-.449h-.57V7l-.001.044c2.777 1.243 4.768 3.826 4.982 6.9q.03.127.014.26q.005.144.005.291c0 2.121-.85 4.05-2.234 5.504l-.018.018a5 5 0 0 1-.707.652c-.294.216-.644.402-1.142.616c-1.085.465-1.874.465-3.132.465H8.483c-1.258 0-2.047 0-3.132-.465c-.498-.214-.848-.4-1.142-.616a5 5 0 0 1-.707-.652L3.484 20C2.1 18.545 1.25 16.616 1.25 14.495c0-3.315 2.06-6.134 5.001-7.45L6.25 7V5.5l.001-.04l-.001-.038V4.95c0-.665 0-1.238.062-1.697c.066-.491.215-.963.597-1.345s.854-.531 1.345-.597c.459-.062 1.032-.062 1.697-.062m7.103 11.68c-.755-2.942-3.59-5.177-7.045-5.18h-.016c-3.26.003-5.968 1.992-6.897 4.688c.286.126.576.266.865.407l.12.059c.362.177.727.355 1.11.524c.849.376 1.752.694 2.755.807c1.259.142 2.216-.295 3.37-.822l.011-.005c1.134-.518 2.46-1.118 4.195-.83c.529.088 1.054.208 1.532.352M2.774 13.94q.252.117.528.253l.121.06c.36.175.75.365 1.16.547c.919.407 1.979.789 3.194.926c1.676.188 2.968-.403 4.063-.904l.109-.05c1.142-.52 2.087-.92 3.326-.715c.775.13 1.477.326 1.974.529c-.023 1.673-.702 3.204-1.82 4.379c-.231.242-.356.371-.524.494c-.166.122-.401.256-.847.447c-.785.337-1.29.344-2.6.344H8.542c-1.31 0-1.815-.007-2.6-.344c-.446-.19-.68-.325-.847-.447c-.168-.123-.293-.252-.524-.494c-1.138-1.196-1.821-2.761-1.821-4.47q0-.28.024-.555m9.476-7.69h-4.5v-.533q.089-.016.179-.043c.202-.063.437-.188.608-.435c.166-.238.213-.505.213-.739s-.047-.501-.213-.74a1.14 1.14 0 0 0-.609-.434a1 1 0 0 0-.104-.027c.043-.206.099-.283.146-.33c.057-.056.159-.127.484-.17c.347-.047.818-.049 1.546-.049s1.2.002 1.546.048c.325.044.427.115.484.172s.128.159.172.484c.046.347.048.818.048 1.546zm6.625 1.814c-.98-.565-1.162-1.487-.89-1.957c.27-.47 1.16-.773 2.14-.208s1.162 1.488.89 1.958c-.27.47-1.16.773-2.14.207" clip-rule="evenodd"/></svg>
      </div>
    </div>
    <div class="col-6 col-sm-4 col-md-2">
      <div class="p-3 d-flex justify-content-center align-items-center" style="height: 100px;">
        <!-- Inline SVG Iconify icon -->
         <!-- Lipstick -->
            <svg class="category-icon btn btn-outline-dark" xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24"><g fill="none" fill-rule="evenodd"><path d="m12.594 23.258l-.012.002l-.071.035l-.02.004l-.014-.004l-.071-.036q-.016-.004-.024.006l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.016-.018m.264-.113l-.014.002l-.184.093l-.01.01l-.003.011l.018.43l.005.012l.008.008l.201.092q.019.005.029-.008l.004-.014l-.034-.614q-.005-.019-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.003-.011l.018-.43l-.003-.012l-.01-.01z"/><path fill="currentColor" d="M5 6.556A4.556 4.556 0 0 1 9.556 2C10.353 2 11 2.647 11 3.444v6.824A2 2 0 0 1 12 12v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9a2 2 0 0 1 1-1.732zM7 10h2V4.06a2.56 2.56 0 0 0-2 2.496zm-1 2v2h4v-2zm4 4H6v4h4zm3-2a4 4 0 0 1 8 0v7a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1zm4-2a2 2 0 0 0-2 2v6h4v-6a2 2 0 0 0-2-2"/></g></svg>
      </div>
    </div>
    
  </div>
</div>

<hr class="container">

<!-- Product Cards -->
<div class="container my-5">
  <div class="row g-4">
        <?php if (!empty($products)) {
             foreach($products as $product) { 
              $modalId = 'productModal_' . $product['id'];

        ?>
                

    <div class="col-12 col-md-4 col-sm-6 col-lg-3">

      <div class="card product-card mb-3 border-0 h-100 d-flex flex-column">
        <div class="d-flex justify-content-around mt-3 ">
          <h5><span class="badge new-tag text-white px-3 py-2 fw-medium"><?= ucwords($product['category']); ?></span></h5>
          <h4><span class="badge bg-dark text-white px-3 fw-normal">$<?= $product['price']; ?></span></h4>
        </div>
          <img src="admin/<?= $product['image']; ?>" class="card-img-top object-fit-contain p-4" alt="...">
          <button 
            class="btn text-white btn-vp mx-5 mb-4" 
            data-bs-toggle="modal" 
            data-bs-target="#<?= $modalId; ?>">
            View Product
          </button>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="<?= $modalId; ?>" tabindex="-1" aria-labelledby="<?= $modalId; ?>Label" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?= $product['name']; ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row align-items-center">
              <div class="col-md-6 mb-3 mb-md-0">
                <img src="admin/<?= $product['image']; ?>" class="img-fluid rounded" style="max-height: 300px;">
              </div>
              <div class="col-md-6">
                <h4><?= $product['name']; ?></h4>
                <p class="text-muted"><?= $product['price']; ?> Rs</p>
                <p><?= $product['description']; ?></p>
                <form method="post" action="add-to-cart.php">
                  <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                  <div class="mb-3">
                    <label for="quantity<?= $product['id']; ?>" class="form-label">Quantity</label>
                    <input type="number" name="quantity" id="quantity<?= $product['id']; ?>" class="form-control w-50" value="1" min="1" required>
                  </div>
                  <button type="submit" class="btn btn-explore text-white mt-3 px-4">Add to Cart</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


            
    <?php 
      } 
    } else { ?>
      <p class="text-center">No Products Found</p>
    <?php } ?>
    

    </div>

  <div class="container d-flex justify-content-center mt-5">
      <a href="products.php" class="btn btn-explore text-white px-5 mt-4 mb-3">Explore More</a>
  </div>
</div>


<!-- Customer Care -->
<div class="container-fluid customer-support">
  <div class="customer-container pt-4 pb-4">
    <div class="container-fluid py-1 hr-div w-75"></div>
      <div class="container-fluid pt-5 text-white text-center">
    <h1 class="pb-5">We Always Provide
      <br>You The Best In Town
    </h1>
    <p class="pb-5">Since 2025 We have been delivering exellence in product development,
      <br>support & updates for frictionless shopping experience
    </p>
  </div>

      <div class="container-fluid py-1 hr-div w-75"></div>

    <div class="container-fluid d-flex justify-content-center">
      <div class="text-white pb-5 pt-5">
        <div class="row">
        
          <div class="col-sm-6 col-md-4 col-lg-3 px-2">
            <div class="card d-flex border-0 justify-content-center align-items-center customer-service w-75">
              <svg xmlns="http://www.w3.org/2000/svg" class="mt-5 icons" width="150" height="150" viewBox="0 0 24 24"><path fill="#fff" d="M9.41 20H6.5c-1.5 0-2.82-.5-3.89-1.57C1.54 17.38 1 16.09 1 14.58q0-1.95 1.17-3.48a5.25 5.25 0 0 1 3.08-1.95c.42-1.53 1.25-2.77 2.5-3.72C9 4.5 10.42 4 12 4c1.95 0 3.61.68 4.96 2.04C18.32 7.39 19 9.05 19 11c1.15.13 2.11.63 2.86 1.5c.64.73 1 1.56 1.1 2.5h-2c-.1-.5-.32-.91-.69-1.27c-.48-.49-1.07-.73-1.77-.73H17v-2c0-1.38-.5-2.56-1.46-3.54C14.57 6.5 13.39 6 12 6c-1.38 0-2.56.5-3.54 1.46C7.5 8.44 7 9.62 7 11h-.5c-.97 0-1.79.34-2.47 1.03c-.69.68-1.03 1.5-1.03 2.47s.34 1.8 1.03 2.5c.68.67 1.5 1 2.47 1H9c0 .72.15 1.39.41 2M23 17v2h-2v2h-2v-2h-2.2c-.4 1.2-1.5 2-2.8 2c-1.7 0-3-1.3-3-3s1.3-3 3-3c1.3 0 2.4.8 2.8 2zm-8 1c0-.5-.4-1-1-1s-1 .5-1 1s.4 1 1 1s1-.5 1-1"/></svg>              
              <div class="card-body text-white">
                <p class="card-text">Your shopping is protected with top-notch security for safe and worry-free transactions.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card d-flex border-0 justify-content-center align-items-center customer-service w-75">
              <svg xmlns="http://www.w3.org/2000/svg" class="mt-5" width="150" height="150" viewBox="0 0 24 24"><g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="M6.053 20.25h3m-3-15.75v9M.803 9h10.5M3.803.75l2.25 3.75M8.303.75L6.053 4.5M15.8 23.25a3 3 0 0 0-3-3H9.053a3 3 0 0 0-3-3H.8v6zM1.303 4.5h9.5s.5 0 .5.5v8s0 .5-.5.5h-9.5s-.5 0-.5-.5V5s0-.5.5-.5M13.86 8.575l.357-2.675a.75.75 0 0 1 .743-.651h6.187a.75.75 0 0 1 .743.651l1.3 9.75a.764.764 0 0 1-.743.849H12.8"/><path d="M15.8 5.25v-1.5a2.25 2.25 0 0 1 4.5 0v1.5"/></g></svg>
              <div class="card-body text-white">
                <p class="card-text">Discover unique and premium gift items perfect for every occasion.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card d-flex border-0 justify-content-center align-items-center customer-service w-75">
              <svg xmlns="http://www.w3.org/2000/svg" class="mt-5" width="150" height="150" viewBox="0 0 48 48"><path fill="#fff" fill-rule="evenodd" d="M11.658 18.17c2.408-.164 4.603 1.426 4.969 3.98c.205 1.431.373 3.479.373 6.35c0 2.872-.168 4.92-.373 6.351c-.383 2.674-2.772 4.291-5.31 3.944c-2.367-.324-4.699-.968-6.207-1.438c-1.702-.53-3.127-1.887-3.552-3.771A23.3 23.3 0 0 1 1 28.5c0-2.088.28-3.848.558-5.085c.373-1.655 1.517-2.902 2.942-3.541C4.572 9.69 13.3 1.5 24 1.5s19.428 8.19 19.5 18.374c1.425.639 2.569 1.886 2.942 3.54c.279 1.238.558 2.998.558 5.086s-.28 3.848-.558 5.086c-.403 1.788-1.706 3.1-3.292 3.683c-1.058 3.469-3.16 5.867-6.42 7.322c-3.23 1.44-7.492 1.907-12.73 1.907a2 2 0 0 1 0-4c5.13 0 8.679-.48 11.1-1.56c1.3-.58 2.3-1.343 3.05-2.382q-.726.136-1.466.24c-2.539.346-4.928-1.271-5.31-3.945c-.206-1.431-.374-3.48-.374-6.35c0-2.872.168-4.92.373-6.352c.366-2.553 2.561-4.143 4.97-3.979C35.39 12.714 30.257 8.5 24 8.5s-11.391 4.214-12.342 9.67m.2 3.998c.275-.037.462.034.572.114c.104.075.204.203.237.434c.173 1.21.333 3.065.333 5.784c0 2.72-.16 4.574-.333 5.784c-.033.231-.134.36-.237.435c-.11.08-.297.15-.572.113c-2.052-.28-4.145-.854-5.558-1.294c-.483-.15-.761-.483-.84-.831A19.3 19.3 0 0 1 5 28.5c0-1.736.233-3.197.46-4.206c.079-.348.357-.681.84-.832c1.413-.44 3.506-1.013 5.558-1.294m23.712.114c-.103.075-.204.203-.237.434C35.16 23.926 35 25.781 35 28.5c0 2.72.16 4.574.333 5.784c.033.231.134.36.237.435c.11.08.297.15.572.113c2.052-.28 4.145-.854 5.558-1.294c.483-.15.761-.483.84-.831c.227-1.01.46-2.47.46-4.207a19.3 19.3 0 0 0-.46-4.206c-.079-.348-.357-.681-.84-.832c-1.413-.44-3.506-1.013-5.558-1.294c-.275-.037-.462.034-.572.114" clip-rule="evenodd"/></svg>
              <div class="card-body text-white">
                <p class="card-text">Our friendly customer care team is always ready to assist you anytime.</p>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card d-flex border-0 justify-content-center align-items-center customer-service w-75">
              <svg xmlns="http://www.w3.org/2000/svg" class="mt-5" width="150" height="150" viewBox="0 0 24 24"><path fill="#fff" d="M7 20q-1.25 0-2.125-.875T4 17H1.5l.45-2h2.825q.425-.475 1-.737T7 14t1.225.263t1 .737H13.4l2.1-9H4.55l.1-.425q.15-.7.687-1.137T6.6 4H18l-.925 4H20l3 4l-1 5h-2q0 1.25-.875 2.125T17 20t-2.125-.875T14 17h-4q0 1.25-.875 2.125T7 20m8.925-7h4.825l.1-.525L19 10h-2.375zm-.475-6.825L15.5 6l-2.1 9l.05-.175l.85-3.65zM.5 13.325l.5-2h5.5l-.5 2zm2-3.65l.5-2h6.5l-.5 2zM7 18q.425 0 .713-.288T8 17t-.288-.712T7 16t-.712.288T6 17t.288.713T7 18m10 0q.425 0 .713-.288T18 17t-.288-.712T17 16t-.712.288T16 17t.288.713T17 18"/></svg>
              <div class="card-body text-white">
                <p class="card-text">We guarantee fast and reliable delivery right to your doorstep.</p>
              </div>
            </div>
          </div>

          </div>
        </div>
    </div>

      <div class="container-fluid py-1 hr-div w-75"></div>
  </div>
</div>

<!-- Logistics Partners -->
<div class="container-fluid logistics-div mt-5 text-center mb-5">
  <h2 class="mt-5 mb-5">Our Logistics Partners</h2>
  <marquee class="mb-5 mt-3">
    <img src="./logistics/log-1.png" alt="" class="brand-logo w-25 mx-5">
    <img src="./logistics/log-3.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-4.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-5.png" alt="" class="brand-logo w-25 mx-5">
    <img src="./logistics/log-6.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-7.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-8.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-10.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-11.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-12.png" alt="" class="brand-logo mx-5">
    <img src="./logistics/log-13.png" alt="" class="brand-logo mx-5">
  </marquee>
</div>

<!-- Newsletter -->
<div class="container-fluid text-white newsletter-div py-5">
  <div class="container py-2">
    <div class="row align-items-center text-center text-md-start">

      <div class="col-12 col-md-8 mb-4 mb-md-0 d-flex flex-row align-items-center align-items-md-start">
        <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 24 24"><path fill="#fff" d="M15.232 4.75H8.768c-.813 0-1.469 0-2 .043c-.546.045-1.026.14-1.47.366a3.75 3.75 0 0 0-1.64 1.639c-.226.444-.32.924-.365 1.47c-.043.531-.043 1.187-.043 2v3.464c0 .813 0 1.469.043 2c.045.546.14 1.026.366 1.47a3.75 3.75 0 0 0 1.639 1.64c.444.226.924.32 1.47.365c.531.043 1.187.043 2 .043h6.464c.813 0 1.469 0 2-.043c.546-.045 1.026-.14 1.47-.366a3.75 3.75 0 0 0 1.64-1.639c.226-.444.32-.924.365-1.47c.043-.531.043-1.187.043-2v-3.464c0-.813 0-1.469-.043-2c-.045-.546-.14-1.026-.366-1.47a3.75 3.75 0 0 0-1.639-1.64c-.444-.226-.924-.32-1.47-.365c-.531-.043-1.187-.043-2-.043M5.98 6.495c.197-.1.458-.17.912-.207c.462-.037 1.057-.038 1.909-.038h6.4c.852 0 1.447 0 1.91.038c.453.037.714.107.912.207c.299.153.559.37.762.633l-5.18 4.489c-.38.33-.633.549-.843.704c-.202.15-.318.205-.409.232a1.25 1.25 0 0 1-.704 0c-.09-.027-.207-.082-.409-.232c-.21-.155-.463-.375-.844-.704l-5.18-4.489a2.25 2.25 0 0 1 .763-.633m-1.21 2.23l4.665 4.044c.354.306.65.564.912.757c.274.203.552.37.88.466a2.75 2.75 0 0 0 1.549 0c.327-.096.605-.263.879-.466c.261-.193.558-.45.912-.757l4.666-4.044c.018.41.018.915.018 1.575v3.4c0 .853 0 1.447-.038 1.91c-.038.453-.107.714-.207.912c-.216.423-.56.767-.983.983c-.198.1-.459.17-.913.207c-.462.037-1.057.038-1.909.038H8.8c-.852 0-1.447 0-1.91-.038c-.453-.038-.714-.107-.911-.207a2.25 2.25 0 0 1-.984-.983c-.1-.198-.17-.459-.207-.913c-.037-.462-.038-1.056-.038-1.909v-3.4c0-.66 0-1.166.018-1.575"/><path fill="#fff" d="M9.03 13.97a.75.75 0 0 1 0 1.06l-3.5 3.5l-1.06-1.06l3.5-3.5a.75.75 0 0 1 1.06 0m5.94 0a.75.75 0 0 1 1.06 0l3.5 3.5l-1.06 1.06l-3.5-3.5a.75.75 0 0 1 0-1.06" opacity="0.5"/></svg>
        <p class="mt-2 mb-0">
          <span class="fs-2 fw-semibold">Subscribe to Our Newsletter</span><br>
          Sign up for exclusive updates, deals, and unbeatable offers, delivered straight to your inbox
        </p> 
      </div>

      <div class="col-12 col-md-4 d-flex justify-content-center justify-content-md-end">
        <form method="POST" action="newsletter.php" class="d-flex w-100 bg-white py-1 px-1 rounded-3" style="max-width: 400px;">
          <input type="email" placeholder="Enter Your Email" name="news-email" class="border-0 form-control rounded-start con-form-control" required>
          <button type="submit" class="btn btn-dark rounded-end">Join</button>
        </form>
      </div>

    </div>
  </div>
</div>

<!-- Footer -->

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


<!-- Scroll To Top Button -->
<button aria-label="Scroll to top" class="go-top-btn border-0 d-flex justify-content-center align-items-center rounded-circle" id="goTop">
  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="#fff" fill-rule="evenodd" d="m12 4l7 4.9v2.27l-6-4.2V20l-2-1V6.97l-6 4.2V8.9z" clip-rule="evenodd"/></svg>
</button>

  <div class="fixed-feedback-box">
    <button type="button" class="btn " data-bs-toggle="modal" data-bs-target="#feedback-modal" id="feedbackBtn">
      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="#fff">
        <path d="M9 22c-.6 0-1-.4-1-1v-3H4c-1.1 0-2-.9-2-2V4c0-1.1.9-2 
        2-2h16c1.1 0 2 .9 2 2v12c0 
        1.1-.9 2-2 2h-6.1l-3.7 
        3.7c-.2.2-.4.3-.7.3zm1-6v3.1l3.1-3.1H20V4H4v12zm6.3-10l-1.4 
        3H17v4h-4V8.8L14.3 6zm-6 
        0L8.9 9H11v4H7V8.8L8.3 6z" />
      </svg>
    </button>
  </div>

  <!-- Modal -->
<div class="modal fade" id="feedback-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header feedback-header text-white">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Feedback</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="feedback.php">
          <div class="mb-3">
            <label for="fbname" class="form-label">Name</label>
            <input name="fbname" type="text" class="form-control" id="fbname" required>
          </div>
          <div class="mb-3">
            <label for="feedback" class="form-label">Feedback</label>
            <textarea name="feedback" class="form-control" id="feedback" rows="3" required></textarea>
          </div>
          <button type="submit" class="btn btn-vp text-white">Submit</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-vp text-white">Save changes</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    const $goTopBtn = $('.go-top-btn');
    $goTopBtn.hide();  // Hide on page load

    $(window).scroll(function () {
      if ($(this).scrollTop() > 500) {
        if (!$goTopBtn.is(':visible')) {
          $goTopBtn.stop(true, true).fadeIn(500);
        }
      } else {
        if ($goTopBtn.is(':visible')) {
          $goTopBtn.stop(true, true).fadeOut(500);
        }
      }
    });

    $goTopBtn.click(function (e) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: 0 }, 500);
    });
  });
</script>

  <?php if (isset($_SESSION['newsletter_success'])): ?>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    Swal.fire({
      title: 'Thank You!',
      html: `<div>
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#4C2A59" viewBox="0 0 16 16">
                  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0z"/>
                  <path fill="#fff" d="M11.03 5.97a.75.75 0 0 0-1.06 0L7 8.94L6.03 7.97a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.06 0l3.5-3.5a.75.75 0 0 0 0-1.06z"/>
                </svg>
                <p class="mt-3">Thanks for subscribing to our newsletter!</p>
             </div>`,
      confirmButtonColor: '#4C2A59'
    });
  </script>

<?php unset($_SESSION['newsletter_success']); endif; ?>


<?php if (isset($_SESSION['newsletter_error'])): ?>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    Swal.fire({
      title: 'Oops!',
      text: '<?= $_SESSION['newsletter_error']; ?>',
      icon: 'error',
      confirmButtonColor: '#d33'
    });
  </script>

<?php unset($_SESSION['newsletter_error']); endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src=".\java-script\script.js"></script>


<!-- Feedback Alert -->

<?php if (isset($_SESSION['feedback_success'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Message Sent',
        text: 'Your message was submitted successfully!',
        confirmButtonColor: '#4C2A59'
    });
</script>
<?php unset($_SESSION['feedback_success']); endif; ?>

<?php if (isset($_SESSION['feedback_error'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?= $_SESSION['feedback_error']; ?>',
        confirmButtonColor: '#4C2A59'
    });
</script>
<?php unset($_SESSION['feedback_error']); endif; ?>
</body>
</html>