
<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Recent Orders</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Recent Orders</h2>
    <?php
    $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
    ?>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Customer</th><th>Email</th><th>Total</th><th>Date</th></tr></thead>
        <tbody>
        <?php while($order = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= $order['customer_name'] ?></td>
                <td><?= $order['customer_email'] ?></td>
                <td>EUR <?= number_format($order['total'], 2) ?></td>
                <td><?= $order['created_at'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
