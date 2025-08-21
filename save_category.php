<?php
include 'includes/db.php';

$name = $_POST['name'];
$icon = $_POST['icon'];
$description = $_POST['description'];

$stmt = $conn->prepare("INSERT INTO shop_categories (name) VALUES (?)");
$stmt->bind_param("s", $name);
$stmt->execute();

echo json_encode(['success' => true]);
?>
