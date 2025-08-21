<?php
include 'includes/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT * FROM shop_products";
if (!empty($q)) {
    $q = $conn->real_escape_string($q);
    $sql .= " WHERE name LIKE '%$q%' OR description LIKE '%$q%'";
}
$sql .= " LIMIT 20";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        $name = htmlspecialchars($product['name']);
        $price = number_format($product['price'], 2);
        $image = htmlspecialchars($product['image']);
        $id = (int) $product['id'];

        echo <<<HTML
        <div class="product-card">
            <div class="product-image">
                <img src="uploads/{$image}" alt="{$name}" loading="lazy" />
                <div class="product-hover-icons">
                    <button class="quick-view-btn" aria-label="Quick view of {$name}">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="wishlist-btn" aria-label="Add {$name} to wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
            </div>
            <div class="product-info">
                <h3 class="product-name">{$name}</h3>
                <div class="product-price">EUR {$price}</div>
                <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                    <input type="hidden" name="id" value="{$id}">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                    <a href="product.php?id={$id}">View Details</a>
                </form>
            </div>
        </div>
        HTML;
    }
} else {
    echo "<p>No products found.</p>";
}
?>
