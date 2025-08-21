<?php
include 'includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    if (!isset($_SESSION['cart'][$id]) || !is_numeric($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 1;
    } else {
        $_SESSION['cart'][$id] += 1;
    }

    echo json_encode([
        'success' => true,
        'cart_count' => array_sum($_SESSION['cart'])
    ]);
    exit;
}

echo json_encode(['success' => false]);
