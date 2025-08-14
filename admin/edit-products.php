<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_user_id'])) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    if (!empty($_FILES['image']['name'])) {
        $imageName = basename($_FILES['image']['name']);
        $targetPath = "uploads/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);

        $sql = "UPDATE products SET name=?, description=?, price=?, category=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissi", $name, $desc, $price, $category, $targetPath, $id);
    } else {
        $sql = "UPDATE products SET name=?, description=?, price=?, category=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $name, $desc, $price, $category, $id);
    }

    if ($stmt->execute()) {
        header("Location: viewProduct.php?updated=1");
        exit();
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Product not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h3 class="mb-4">Edit Product</h3>

  <form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $product['id']; ?>">

    <div class="mb-3">
      <label class="form-label">Product Name</label>
      <input type="text" name="name" value="<?= $product['name']; ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3" required><?= $product['description']; ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Price (Rs)</label>
      <input type="number" name="price" value="<?= $product['price']; ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Category</label>
      <input type="text" name="category" value="<?= $product['category']; ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Product Image (Leave empty to keep existing)</label>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">Current Image: <?= $product['image']; ?></small>
    </div>

    <button type="submit" class="btn btn-success">Update Product</button>
  </form>
</div>
</body>
</html>
