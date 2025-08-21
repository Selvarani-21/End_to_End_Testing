<?php
include 'includes/db.php';
$order = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = trim($_POST['order_id']);
    $stmt = $conn->prepare("SELECT * FROM shop_orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if (!$order) {
        $error = "No order found with ID #$order_id.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Track Order - ShopHub</title>
    <link rel="stylesheet" href="styles.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-shopping-bag"></i>
                        <span>ShopHub</span>
                    </a>
                </div>
                <div class="nav-icons">
    
    <a href="admin_login.php" class="nav-icon" aria-label="Track Order">
        <i class="fas fa-user"></i>
        <span>Login</span>
    </a>
    <a href="track_order.php" class="nav-icon" aria-label="Track Order">
        <i class="fas fa-truck"></i>
        <span>Track Order</span>
    </a>
    <a href="cart.php" class="nav-icon cart-icon" aria-label="Shopping cart">
        <i class="fas fa-shopping-cart"></i>
        <span>Cart</span>
        <span class="cart-badge" id="cart-count"><?= $cart_count ?></span>
    </a>
</div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="checkout-page">
                <form method="post" class="checkout-form">
                    <div class="form-section">
                        <h2>Track Your Order</h2>
                        <input type="text" name="order_id" placeholder="Enter Order ID" required />
                        <button type="submit" class="place-order-btn">Track Order</button>
                    </div>
                </form>

                <?php if ($error): ?>
                    <div class="form-section">
                        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
                    </div>
                <?php elseif ($order): ?>
                    <div class="form-section">
                        <h2>Order Details</h2>
                        <p><strong>Order ID:</strong> <?= $order['id'] ?></p>
                        <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
                        <p><strong>City:</strong> <?= htmlspecialchars($order['city']) ?></p>
                        <p><strong>Status:</strong> <?= $order['order_status'] ?></p>
                        <p><strong>Tracking No:</strong> <?= $order['tracking_number'] ?: 'Not assigned yet' ?></p>
                        <p><strong>Total:</strong> EUR <?= number_format($order['total'], 2) ?></p>
                        <p><strong>Placed on:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="checkout.js"></script>
</body>
</html>
