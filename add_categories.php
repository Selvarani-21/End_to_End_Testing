<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'];

$stmt = $conn->prepare("INSERT INTO shop_categories (name) VALUES (?)");
$stmt->bind_param("s", $name);
$stmt->execute();

echo json_encode(['success' => true]);
