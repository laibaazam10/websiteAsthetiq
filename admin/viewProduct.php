<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Products</title>
    <link rel="icon" type="image/png" href="../images/aesthetiq.png">  
    <meta name="viewport" content="width=device-width, initial-scale=1" />
      <link rel="stylesheet" href="./admin-css/admin-styles.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
      <a class="nav-link d-flex align-items-center active" href="viewProduct.php">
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



<div class="main-content">
    <h2 class="mb-4 text-center">All Products</h2>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Price</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><?= $row['category'] ?></td>
                    <td>$<?= $row['price'] ?></td>
                    <td>
                        <img src="<?= $row['image'] ?>" width="80" height="80" style="object-fit:contain;">
                    </td>
                    <td>
                        <a href="edit-products.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M7 7H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0-2.97-2.97L9 12v3h3zM16 5l3 3"/></g></svg></a>
                        <a href="#" onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-danger btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 48 48"><path fill="currentColor" d="M20 10.5v.5h8v-.5a4 4 0 0 0-8 0m-2.5.5v-.5a6.5 6.5 0 1 1 13 0v.5h11.25a1.25 1.25 0 1 1 0 2.5h-2.917l-2 23.856A7.25 7.25 0 0 1 29.608 44H18.392a7.25 7.25 0 0 1-7.224-6.644l-2-23.856H6.25a1.25 1.25 0 1 1 0-2.5zm-3.841 26.147a4.75 4.75 0 0 0 4.733 4.353h11.216a4.75 4.75 0 0 0 4.734-4.353L36.324 13.5H11.676zM21.5 20.25a1.25 1.25 0 1 0-2.5 0v14.5a1.25 1.25 0 1 0 2.5 0zM27.75 19c.69 0 1.25.56 1.25 1.25v14.5a1.25 1.25 0 1 1-2.5 0v-14.5c0-.69.56-1.25 1.25-1.25"/></svg></a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This product will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete.php?id=' + id;
            }
        });
    }


    <?php if (isset($_GET['deleted'])): ?>
    Swal.fire({
        title: 'Deleted!',
        text: 'Product Deleted Successfully!',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    <?php endif; ?>


    <?php if (isset($_GET['new-product-added'])): ?>
    Swal.fire({
        title: 'Success!',
        text: 'New product has been added successfully!',
        icon: 'success',
        confirmButtonText: 'Great!'
    });
    <?php endif; ?>


    <?php if (isset($_GET['updated'])): ?>
    Swal.fire({
        title: 'Updated!',
        text: 'Product updated successfully!',
        icon: 'success',
        confirmButtonText: 'close!'
    }).then(() => {
        
        window.history.replaceState(null, null, window.location.pathname);
    });
    <?php endif; ?>
</script>

</body>
</html>
