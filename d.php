<?php 
include 'includes/db.php'; 
include 'includes/auth.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    // Additional fields like address can be captured here too
    $total = 0;

    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
        $total += $product['price'] * $qty;
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, total) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $name, $email, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
        $price = $product['price'];
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $id, $qty, $price)");
    }

    // Clear cart
    $_SESSION['cart'] = [];

    // Redirect to thank you page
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
                <div class="checkout-steps">
                    <span class="step active">1. Shipping</span>
                    <span class="step">2. Payment</span>
                    <span class="step">3. Review</span>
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
                        <input type="text" name="address" placeholder="Address" required />
                        <div class="form-row">
                            <input type="text" name="city" placeholder="City" required />
                            <input type="text" name="state" placeholder="State" required />
                            <input type="text" name="zip" placeholder="ZIP Code" required />
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>Payment Information</h2>
                        <input type="text" name="card_number" placeholder="Card Number" required />
                        <div class="form-row">
                            <input type="text" name="expiry" placeholder="MM/YY" required />
                            <input type="text" name="cvv" placeholder="CVV" required />
                        </div>
                        <input type="text" name="cardholder_name" placeholder="Cardholder Name" required />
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
                                    $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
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

                        <button type="submit" class="place-order-btn">Place Order</button>
                        <a href="cart.php" class="back-to-cart">Back to Cart</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="checkout.js"></script>
</body>
</html>
