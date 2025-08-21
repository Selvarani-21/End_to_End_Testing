<?php 
include 'includes/db.php'; 
include 'includes/functions.php'; 
include 'includes/auth.php'; 

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - ShopHub</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
        }
        .item-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .item-details {
            flex: 1;
            margin-left: 15px;
            min-width: 180px;
        }
        .quantity-controls {
            display: flex;
            align-items: center;
        }
        .qty-btn {
            padding: 5px 10px;
            margin: 0 5px;
        }
        .cart-summary {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
            background: #f9f9f9;
            margin-top: 20px;
        }
        .checkout-btn {
            background: #28a745;
            color: #fff;
            padding: 10px 15px;
            display: inline-block;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
        }
        .remove-item {
            background: none;
            border: none;
            color: red;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-shopping-bag"></i> <span>ShopHub</span>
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
        <span class="cart-badge" id="cart-count"><?= $cart_count?$cart_count:'0' ?></span>
    </a>
</div>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="main-content">
        <div class="container">
            <h1>Shopping Cart</h1>
            <div class="cart-content">

                <?php if (empty($_SESSION['cart'])): ?>
                    <p>Your cart is empty.</p>
                <?php else: ?>
                <div class="cart-items">
                    <?php
                    $subtotal = 0;
                    foreach ($_SESSION['cart'] as $id => $qty):
                        $id = intval($id);
                        $qty = intval($qty);
                        if ($qty <= 0) continue;

                        $product = $conn->query("SELECT * FROM shop_products WHERE id = $id")->fetch_assoc();
                        if (!$product) continue;

                        $line_total = $product['price'] * $qty;
                        $subtotal += $line_total;

                        $imagePath = 'uploads/' . htmlspecialchars($product['image']);
                        if (!file_exists($imagePath) || empty($product['image'])) {
                            $imagePath = 'images/default-product.png';
                        }
                    ?>
                    <div class="cart-item" data-product-id="<?= $id ?>">
                        <div class="item-image">
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="item-details">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= htmlspecialchars($product['category']) ?></p>
                            <div class="item-price">EUR <?= number_format($product['price'], 2) ?></div>
                        </div>
                        <div class="quantity-controls">
                            <button class="qty-btn minus" data-id="<?= $id ?>">−</button>
                            <span class="quantity"><?= $qty ?></span>
                            <button class="qty-btn plus" data-id="<?= $id ?>">+</button>
                        </div>
                        <div class="item-total">EUR <span class="line-total"><?= number_format($line_total, 2) ?></span></div>
                        <button class="remove-item" data-id="<?= $id ?>"><i class="fas fa-trash"></i></button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row"><span>Subtotal:</span><span>EUR <span id="cart-subtotal"><?= number_format($subtotal, 2) ?></span></span></div>
                    <div class="summary-row"><span>Shipping:</span><span>EUR 0.00</span></div>
                    <div class="summary-row total"><strong>Total:</strong><strong>EUR <span id="cart-total"><?= number_format($subtotal, 2) ?></span></strong></div>
                    <a href="checkout.php" class="checkout-btn" id="proceed-checkout">Proceed to Checkout</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(function () {
        function updateCart(id, qty) {
            $.post('update_cart_ajax.php', { id, quantity: qty }, function (data) {
                if (data.success) {
                    $('#cart-count').text(data.cart_count);
                    const $item = $(".cart-item[data-product-id='" + id + "']");
                    if (qty === 0) {
                        $item.fadeOut(() => {
                            $item.remove();
                            if (!$('.cart-item').length) location.reload();
                        });
                    } else {
                        $item.find('.quantity').text(qty);
                        $item.find('.line-total').text(data.line_total.toFixed(2));
                        $('#cart-subtotal').text(data.cart_total.toFixed(2));
                        $('#cart-total').text((data.cart_total * 1.16 + 200).toFixed(2));
                    }
                }
            }, 'json');
        }

        $('.minus').on('click', function () {
            const id = $(this).data('id');
            const qty = Math.max(0, parseInt($(this).siblings('.quantity').text()) - 1);
            updateCart(id, qty);
        });

        $('.plus').on('click', function () {
            const id = $(this).data('id');
            const qty = parseInt($(this).siblings('.quantity').text()) + 1;
            updateCart(id, qty);
        });

        $('.remove-item').on('click', function () {
            const id = $(this).data('id');
            updateCart(id, 0);
        });
    });
    </script>
</body>
</html>
