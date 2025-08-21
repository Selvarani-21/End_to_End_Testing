<?php
include 'includes/auth.php';
include 'includes/db.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? -1);

if ($id <= 0 || $quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

if ($quantity === 0) {
    unset($_SESSION['cart'][$id]);
} else {
    $_SESSION['cart'][$id] = $quantity;
}

// Recalculate totals
$cart_count = array_sum($_SESSION['cart'] ?? []);
$cart_total = 0;
$line_total = 0;

if (isset($_SESSION['cart'][$id])) {
    $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($price);
    if ($stmt->fetch()) {
        $line_total = $price * $_SESSION['cart'][$id];
    }
    $stmt->close();
}

foreach ($_SESSION['cart'] as $pid => $qty) {
    $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $stmt->bind_result($price);
    if ($stmt->fetch()) {
        $cart_total += $price * $qty;
    }
    $stmt->close();
}

echo json_encode([
    'success' => true,
    'cart_count' => $cart_count,
    'cart_total' => $cart_total,
    'line_total' => $line_total,
]);
