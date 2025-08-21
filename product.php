<?php
include 'includes/db.php';
include 'includes/auth.php';

$product = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM shop_products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
}

if (!$product) {
    echo "<p>Product not found.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> - ShopHub</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .product-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            padding: 40px 0;
        }

        .product-images {
            flex: 1 1 300px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-img-large {
            width: 100%;
            max-width: 400px;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .product-info-detail {
            flex: 1 1 400px;
        }

        .product-info-detail h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .product-price-detail .current-price {
            font-size: 24px;
            font-weight: bold;
            color: #1d4ed8;
            margin: 10px 0;
        }

        .product-description p {
            line-height: 1.6;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .qty-btn {
            padding: 6px 12px;
            font-size: 18px;
            background: #f1f1f1;
            border: 1px solid #ccc;
            cursor: pointer;
            border-radius: 4px;
        }

        .product-actions {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .add-to-cart-large {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #10b981;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .add-to-wishlist {
            background: none;
            border: none;
            color: #e11d48;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .add-to-wishlist i {
            margin-right: 5px;
        }

        .breadcrumb {
            font-size: 14px;
            margin-bottom: 10px;
            color: #888;
        }

        @media (max-width: 768px) {
            .product-detail {
                flex-direction: column;
            }

            .product-img-large {
                max-width: 100%;
                height: auto;
            }
        }
    </style>
</head>
<body>
<header class="header" id="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="index.php"><i class="fas fa-shopping-bag"></i><span>ShopHub</span></a>
            </div>
            <div class="nav-icons">
                <a href="index.php" class="nav-icon"><i class="fas fa-home"></i><span>Home</span></a>
                <a href="cart.php" class="nav-icon cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                    <span class="cart-badge" id="cartBadge"><?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?></span>
                </a>
            </div>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="container">
        <div class="product-detail">
            <div class="product-images">
                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img-large">
            </div>

            <div class="product-info-detail">
                <div class="breadcrumb">
                    <a href="index.php">Home</a> &gt; <span><?= htmlspecialchars($product['category'] ?? 'Category') ?></span>
                </div>

                <h1><?= htmlspecialchars($product['name']) ?></h1>

              

                <div class="product-price-detail">
                    <span class="current-price">EUR <?= number_format($product['price'], 2) ?></span>
                </div>

                <div class="product-description">
                    <h3>Description</h3>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>

                <div class="product-options">
                    <label>Quantity:</label>
                    <div class="quantity-controls">
                        <button class="qty-btn" onclick="updateQuantity(-1)">−</button>
                        <span class="quantity" id="quantity">1</span>
                        <button class="qty-btn" onclick="updateQuantity(1)">+</button>
                    </div>
                </div>

                <div class="product-actions">
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="quantity" id="quantityInput" value="1">
                        <button type="submit" class="add-to-cart-large">Add to Cart</button>
                    </form>

                    <form method="post" action="buy_now.php">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
                        <button type="submit" class="add-to-cart-large" style="background-color: #1d4ed8;">Buy Now</button>
                    </form>

                    <button class="add-to-wishlist"><i class="fas fa-heart"></i> Add to Wishlist</button>
                </div>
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
function updateQuantity(change) {
    const qtyEl = document.getElementById('quantity');
    let current = parseInt(qtyEl.textContent);
    current = Math.max(1, current + change);
    qtyEl.textContent = current;
    document.getElementById('quantityInput').value = current;
    document.getElementById('buyNowQuantity').value = current;
}
</script>
</body>
</html>
