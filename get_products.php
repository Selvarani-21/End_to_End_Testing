<?php
include "includes/db.php";

$result = $conn->query("SELECT p.*, c.name as categoryName FROM shop_products p LEFT JOIN shop_categories c ON p.category = c.id");
$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
