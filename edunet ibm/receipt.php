<?php
session_start();
require 'db.php';

// Get order ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// If order not found, redirect or show error
if (!$order) {
    echo "<p style='text-align:center; margin-top:50px;'>Order not found!</p>";
    echo "<p style='text-align:center;'><a href='home.php'>Back to Shop</a></p>";
    exit;
}

// Fetch order items with product names
$stmtItems = $conn->prepare("
    SELECT p.name, oi.quantity, p.price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id=?
");
$stmtItems->bind_param("i", $id);
$stmtItems->execute();
$items = $stmtItems->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style1.css">
  <title>Receipt - Cute Jewelry Store</title>
  <style>
    .receipt {
        max-width: 500px;
        margin: 50px auto;
        padding: 25px;
        border-radius: 20px;
        background: #fff0f6;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: center;
    }
    .receipt h2 { color: #d63384; margin-bottom: 15px; }
    table { width: 100%; margin-top: 20px; border-collapse: collapse; }
    table th, table td { padding: 10px; text-align: left; }
    table th { background: #ffb3d9; color: white; }
    table tr:nth-child(even) { background: #ffe6f0; }
    table tr:last-child { font-weight: bold; }
    a { display:inline-block; margin-top:20px; padding:10px 20px; background:#ff80bf; color:white; border-radius:25px; text-decoration:none; }
    a:hover { background:#ff4da6; }
  </style>
</head>
<body>

<div class="receipt">
    <h2>🧾 Receipt</h2>
    <p>Order ID: <?= htmlspecialchars($order['id']) ?></p>
    <p>Total Paid: ₹<?= htmlspecialchars($order['total']) ?></p>
    <p>Date: <?= htmlspecialchars($order['created_at'] ?? 'N/A') ?></p>

    <h3>Items Purchased:</h3>
    <table>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>
        <?php while($item = $items->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₹<?= $item['price'] ?></td>
                <td>₹<?= $item['quantity'] * $item['price'] ?></td>
            </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="3">Total</td>
            <td>₹<?= htmlspecialchars($order['total']) ?></td>
        </tr>
    </table>

    <a href="home.php">Back to Shop</a>
</div>

</body>
</html>
