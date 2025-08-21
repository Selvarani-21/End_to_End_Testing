<?php
include 'includes/db.php';

$name = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$category = $_POST['category'];
$description = $_POST['description'];
$image = $_POST['image'];

$stmt = $conn->prepare("INSERT INTO shop_products (name, price, stock, category, description, image) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sdiiss", $name, $price, $stock, $category, $description, $image);
$stmt->execute();

echo json_encode(['success' => true]);
?>
