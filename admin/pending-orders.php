<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include '../includes/db.php';

require '../vendor/autoload.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    
    $query = "SELECT orders.fullname, orders.email FROM orders WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->bind_result($name, $email);
    $stmt->fetch();
    $stmt->close();

    
    if ($email && $name) {
        $mail = new PHPMailer();

        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = 'haniyajutt63@gmail.com';
            $mail->Password = 'belv yxvb vcwk kpqb';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('haniyajutt63@gmail.com', 'Aesthetiq Online shopping cart');
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Your Order Has Been Confirmed';
            $mail->Body = "
                <h4>Hello $name,</h4>
                <p>We’re happy to inform you that your order <strong>#$order_id</strong> has been <strong>confirmed</strong>.</p>
                <p>Thank you for shopping with us! You will receive another update when your order is shipped.</p>
                <br>
                <p>Best regards,<br><strong>Aesthetiq Online shopping cart</strong></p>
            ";

            $mail->send();

        } catch (\Exception $e) {
            echo "<div class='alert alert-warning'>Email could not be sent. Error: {$mail->ErrorInfo}</div>";
        }
    }

    
    $confirm_sql = "UPDATE orders SET status = 'Confirmed' WHERE id = $order_id";
    if (mysqli_query($conn, $confirm_sql)) {
        header("Location: pending-orders.php?confirmed=1");
        exit();
    } else {
        echo "Failed to confirm order.";
        exit();
    }
}

$sql = "SELECT orders.id AS order_id, orders.fullname AS cus_name, users.username, products.name AS product_name, products.price, order_items.quantity
        FROM orders
        JOIN users ON orders.user_id = users.id
        JOIN order_items ON orders.id = order_items.order_id
        JOIN products ON order_items.product_id = products.id
        WHERE orders.status = 'Pending'";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Pending Orders</title>
  <link rel="icon" type="image/png" href="../images/aesthetiq.png">  
  <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="./admin-css/admin-styles.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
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
      <a class="nav-link d-flex align-items-center" href="viewProduct.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="me-2">
          <path d="M6 9H3c-.55 0-1-.45-1-1s.45-1 1-1h3c.55 0 1 .45 1 1s-.45 1-1 1m0 3H3c-.55 0-1 .45-1 1s.45 1 1 1h3c.55 0 1-.45 1-1s-.45-1-1-1m13.88 6.29l-3.12-3.12c-.86.56-1.89.88-3 .82c-2.37-.11-4.4-1.96-4.72-4.31a5.013 5.013 0 0 1 5.83-5.61c1.95.33 3.57 1.85 4 3.78c.33 1.46.01 2.82-.7 3.9l3.13 3.13c.39.39.39 1.02 0 1.41s-1.03.39-1.42 0M17 11c0-1.65-1.35-3-3-3s-3 1.35-3 3s1.35 3 3 3s3-1.35 3-3M3 19h8c.55 0 1-.45 1-1s-.45-1-1-1H3c-.55 0-1 .45-1 1s.45 1 1 1"/>
        </svg>
        Manage Products
      </a>
      </li>

      <li class="nav-item mb-2">
        <a class="nav-link dropdown-toggle active" data-bs-toggle="collapse" href="#ordersSubmenu" role="button" aria-expanded="false" aria-controls="ordersSubmenu">
          <i class="fas fa-box me-2"></i>Manage Orders
        </a>
        
        <div class="collapse ps-3" id="ordersSubmenu">
          <a class="nav-link active" href="pending-orders.php"><i class="fas fa-clock me-2"></i>Pending Orders</a>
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
  <h3 class="mb-4 text-center">Pending Orders</h3>
  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>Username</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['cus_name']) ?></td>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>$<?= $row['price'] ?></td>
        <td>$<?= $row['price'] * $row['quantity'] ?></td>
        <td>
          <form method="POST" action="">
            <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
            <button type="submit" class="btn btn-success btn-sm">Confirm</button>
          </form>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<?php if (isset($_GET['confirmed']) && $_GET['confirmed'] == 1): ?>
<script>
Swal.fire({
  title: 'Order Confirmed!',
  text: 'The order has been successfully confirmed.',
  icon: 'success',
  confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

</body>
</html>
