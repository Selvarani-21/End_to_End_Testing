<?php 
include 'includes/db.php'; 
include 'includes/auth.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $city = trim($_POST['city']);
    $mpesaNumber = trim($_POST['card_number']);
    $transactionCode = trim($_POST['transaction_code']);
    $customerName = $firstName . ' ' . $lastName;

    $total = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = $conn->query("SELECT * FROM shop_products WHERE id = $id")->fetch_assoc();
        $total += $product['price'] * $qty;
    }

    // Insert order
    $orderStatus = 'Processing';

$stmt = $conn->prepare("INSERT INTO shop_orders 
    (customer_name, customer_email, city, mpesa_number, transaction_code, total, order_status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("ssssssd", $customerName, $email, $city, $mpesaNumber, $transactionCode, $total, $orderStatus);

$stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = $conn->query("SELECT * FROM shop_products WHERE id = $id")->fetch_assoc();
        $price = $product['price'];
        $stmtItem = $conn->prepare("INSERT INTO shop_order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmtItem->bind_param("iiid", $order_id, $id, $qty, $price);
        $stmtItem->execute();
    }
    

    // Clear cart
    $_SESSION['cart'] = [];

    // Redirect
    header("Location: thankyou.php?order_id=$order_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout - ShopHub</title>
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
                        <h2>Shipping Information</h2>
                        <div class="form-row">
                            <input type="text" name="first_name" placeholder="First Name" required />
                            <input type="text" name="last_name" placeholder="Last Name" required />
                        </div>
                        <input type="email" name="email" placeholder="Email Address" required />
                        <div class="form-row">
                            <input type="text" name="city" placeholder="City" required />
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>Payment Information</h2>
                        <input type="text" name="card_number" placeholder="Mpesa Number" required />
                        <div class="form-row">
                            <input type="text" name="transaction_code" placeholder="Transacation Code" required />
                        </div>
                    </div>

                    <div class="order-summary-checkout">
                        <h2>Order Summary</h2>
                        <div class="summary-items">
                            <?php
                            if (empty($_SESSION['cart'])) {
                                echo '<p>Your cart is empty.</p>';
                            } else {
                                $subtotal = 0;
                                foreach ($_SESSION['cart'] as $id => $qty) {
                                    $product = $conn->query("SELECT * FROM shop_products WHERE id = $id")->fetch_assoc();
                                    $lineTotal = $product['price'] * $qty;
                                    $subtotal += $lineTotal;
                                    echo '<div class="summary-item">';
                                    echo '<span>' . htmlspecialchars($product['name']) . " ({$qty}x)</span>";
                                    echo '<span>EUR ' . number_format($lineTotal, 2) . '</span>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                        <?php
                        $shipping = 0; // Set your shipping logic
                        $tax = 0;      // Set your tax logic
                        $total = $subtotal + $shipping + $tax;
                        ?>
                        <div class="summary-totals">
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span>EUR <?= number_format($subtotal, 2) ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span>EUR <?= number_format($shipping, 2) ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Tax:</span>
                                <span>EUR <?= number_format($tax, 2) ?></span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span>EUR <?= number_format($total, 2) ?></span>
                            </div>
                        </div>

                        <button type="submit" class="place-order-btn" id="place-order">Place Order</button>
                        <a href="cart.php" class="back-to-cart">Back to Cart</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="checkout.js"></script>
</body>
</html>

