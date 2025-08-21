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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php" aria-label="ShopHub Home">
                        <i class="fas fa-shopping-bag"></i>
                        <span>ShopHub</span>
                    </a>
                </div>
                <div class="nav-icons">
                    <a href="index.php" class="nav-icon">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <a href="cart.php" class="nav-icon cart-icon">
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
            <div class="cart-page">
                <h1>Shopping Cart</h1>
                
                <div class="cart-content">
                    <?php if (empty($_SESSION['cart'])): ?>
                        <p class="empty-cart-message">Your cart is empty.</p>
                    <?php else: ?>
                    <div class="cart-items">
                        <?php
                        $subtotal = 0;
                        foreach ($_SESSION['cart'] as $id => $qty) {
                            if (!is_numeric($qty) || $qty <= 0) continue;

                            $id = intval($id);
                            $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

                            if (!$product) continue;

                            $line_total = $product['price'] * $qty;
                            $subtotal += $line_total;
                            ?>
                            <div class="cart-item" data-product-id="<?= $id ?>">
                                <div class="item-image">
                                    <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy" />
                                </div>
                                <div class="item-details">
                                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                                    <p class="item-category"><?= htmlspecialchars($product['category']) ?></p>
                                    <div class="item-price">EUR <?= number_format($product['price'], 2) ?></div>
                                </div>
                                <div class="quantity-controls">
                                    <button class="qty-btn minus" data-id="<?= $id ?>">-</button>
                                    <span class="quantity"><?= $qty ?></span>
                                    <button class="qty-btn plus" data-id="<?= $id ?>">+</button>
                                </div>
                                <div class="item-total">EUR <span class="line-total"><?= number_format($line_total, 2) ?></span></div>
                                <button class="remove-item" data-id="<?= $id ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>EUR <span id="cart-subtotal"><?= number_format($subtotal, 2) ?></span></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span>EUR 200.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax:</span>
                            <span>EUR <?= number_format($subtotal * 0.16, 2) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>EUR <span id="cart-total"><?= number_format($subtotal * 1.16 + 200, 2) ?></span></span>
                        </div>
                        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                        <a href="index.php" class="continue-shopping">Continue Shopping</a>
                    </div>
                    <?php endif; ?>
                </div>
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

    <script>
    $(document).ready(function() {
        function updateCart(productId, qty) {
            $.post('update_cart_ajax.php', { id: productId, quantity: qty }, function(data) {
                if (data.success) {
                    // Update cart count
                    $('#cart-count').text(data.cart_count);
                    
                    if (qty == 0) {
                        // Remove item from UI
                        $(".cart-item[data-product-id='" + productId + "']").fadeOut(function(){ 
                            $(this).remove(); 
                            updateTotals(data.cart_total); 
                            
                            // If cart is empty now, show empty message
                            if ($('.cart-item').length === 0) {
                                $('.cart-items').html('<p class="empty-cart-message">Your cart is empty.</p>');
                            }
                        });
                    } else {
                        // Update quantity and line total
                        $(".cart-item[data-product-id='" + productId + "'] .quantity").text(qty);
                        $(".cart-item[data-product-id='" + productId + "'] .line-total").text(data.line_total.toFixed(2));
                        updateTotals(data.cart_total);
                    }
                }
            }, 'json');
        }

        function updateTotals(subtotal) {
            const tax = subtotal * 0.16;
            const shipping = 200;
            const total = subtotal + tax + shipping;
            
            $('#cart-subtotal').text(subtotal.toFixed(2));
            $('#cart-total').text(total.toFixed(2));
        }

        // Quantity minus button
        $('.minus').on('click', function() {
            const id = $(this).data('id');
            const currentQty = parseInt($(this).siblings('.quantity').text());
            const newQty = Math.max(0, currentQty - 1);
            updateCart(id, newQty);
        });

        // Quantity plus button
        $('.plus').on('click', function() {
            const id = $(this).data('id');
            const currentQty = parseInt($(this).siblings('.quantity').text());
            const newQty = currentQty + 1;
            updateCart(id, newQty);
        });

        // Remove item button
        $('.remove-item').on('click', function() {
            const id = $(this).data('id');
            updateCart(id, 0);
        });
    });
    </script>
</body>
</html>