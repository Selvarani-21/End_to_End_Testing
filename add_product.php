<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$price = $data['price'];
$category = $data['category'];
$image = $data['image'];
$description = $data['description'];

$stmt = $conn->prepare("INSERT INTO shop_products (name, price, category, image, description) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sdiss", $name, $price, $category, $image, $description);
$stmt->execute();

echo json_encode(['success' => true]);
