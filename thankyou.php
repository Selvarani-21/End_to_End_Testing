<?php
$order_id = isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You - ShopHub</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .thank-you-container {
            padding: 80px 20px;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .thank-you-container h2 {
            font-size: 32px;
            font-weight: 700;
            color: #10b981;
        }

        .thank-you-container p {
            font-size: 18px;
            margin: 20px 0;
        }

        .order-id {
            font-size: 20px;
            font-weight: 600;
            color: #1d4ed8;
        }

        .back-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 24px;
            font-size: 16px;
            background-color: #1d4ed8;
            color: #fff;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background-color: #0f3ea9;
        }
    </style>
</head>
<body>

<header class="header" id="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-shopping-bag"></i><span>ShopHub</span>
                </a>
            </div>
            <div class="nav-icons">
                <a href="index.php" class="nav-icon">
                    <i class="fas fa-home"></i><span>Home</span>
                </a>
                <a href="cart.php" class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i><span>Cart</span>
                </a>
            </div>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="container">
        <div class="thank-you-container">
            <h2>Thank You!</h2>
            <p>Your order has been placed successfully.</p>
            <p>Your order ID is <span class="order-id">#<?= $order_id ?></span></p>
            <a href="index.php" class="back-btn">Back to Shop</a>
        </div>
    </div>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; 2024 ShopHub. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>
