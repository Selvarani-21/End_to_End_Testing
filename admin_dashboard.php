<?php
include "includes/db.php";

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = trim($_POST['status']);
        $stmt = $conn->prepare("UPDATE shop_orders SET order_status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        $message = "Order status updated successfully.";
    } elseif (isset($_POST['add_product'])) {
        $name = $_POST['product_name'];
        $price = $_POST['product_price'];
        $stock = $_POST['product_stock'];
        $image = $_POST['product_image'];
        $description = $_POST['product_description'];
        $category = $_POST['product_category'];
        $stmt = $conn->prepare("INSERT INTO shop_products (name, price, image, description, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $name, $price, $image, $description, $category);
        $stmt->execute();
        $message = "Product added successfully.";
    } elseif (isset($_POST['add_category'])) {
        $category_name = $_POST['category_name'];
        $stmt = $conn->prepare("INSERT INTO shop_categories (name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
        $message = "Category added successfully.";
    }
}

// Fetch data
$orders = $conn->query("SELECT * FROM shop_orders ORDER BY id DESC");
$categories = $conn->query("SELECT * FROM shop_categories ORDER BY name");
$products = $conn->query("SELECT p.*, c.name as category_name FROM shop_products p LEFT JOIN shop_categories c ON p.category = c.id ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal - ShopHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    .admin-header { background-color: #343a40; color: #fff; padding: 15px; }
    .admin-user { float: right; }
    .card { margin-bottom: 20px; }
  </style>
</head>
<body>
<div class="admin-header d-flex justify-content-between align-items-center px-3">
  <div class="admin-logo">
    <i class="fas fa-shield-alt me-2"></i><strong>ShopHub Admin</strong>
  </div>
  <div class="admin-user">
    Welcome, Admin | <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
  </div>
</div>

<div class="container py-4">
  <?php if (!empty($message)) echo "<div class='alert alert-success'>$message</div>"; ?>
  <div class="row">
    <div class="col-md-6">
      <h4>Add Product</h4>
      <form method="POST">
        <div class="mb-2"><input name="product_name" class="form-control" placeholder="Product Name" required></div>
        <div class="mb-2"><input name="product_price" type="number" step="0.01" class="form-control" placeholder="Price" required></div>
        <div class="mb-2"><input name="product_stock" type="number" class="form-control" placeholder="Stock Quantity" required></div>
        <div class="mb-2"><input name="product_image" class="form-control" placeholder="Image URL"></div>
        <div class="mb-2"><textarea name="product_description" class="form-control" placeholder="Description"></textarea></div>
        <div class="mb-2">
          <select name="product_category" class="form-select" required>
            <option value="">Select Category</option>
            <?php while ($cat = $categories->fetch_assoc()): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
      </form>
    </div>

    <div class="col-md-6">
      <h4>Add Category</h4>
      <form method="POST">
        <div class="mb-2"><input name="category_name" class="form-control" placeholder="Category Name" required></div>
        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
      </form>
    </div>
  </div>

  <hr class="my-4">

  <h2 class="mb-4">Order Management</h2>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
      <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Total (EUR)</th>
        <th>Status</th>
        <th>Update Status</th>
      </tr>
      </thead>
      <tbody>
      <?php mysqli_data_seek($orders, 0); while ($row = $orders->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['customer_email']) ?></td>
          <td><?= number_format($row['total'], 2) ?></td>
          <td><?= $row['order_status'] ?? 'Pending' ?></td>
          <td>
            <form method="POST" class="d-flex gap-2">
              <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
              <select name="status" class="form-select form-select-sm" required>
                <option value="Pending" <?= ($row['order_status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Processing" <?= ($row['order_status'] == 'Processing') ? 'selected' : '' ?>>Processing</option>
                <option value="Shipped" <?= ($row['order_status'] == 'Shipped') ? 'selected' : '' ?>>Shipped</option>
                <option value="Delivered" <?= ($row['order_status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                <option value="Cancelled" <?= ($row['order_status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
              </select>
              <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
