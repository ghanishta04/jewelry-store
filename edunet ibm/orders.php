<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';

$userId = $_SESSION['id'];

// Fetch user orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Orders - Cute Jewelry Store</title>
  <link rel="stylesheet" href="style1.css">
  <style>
    h2 { text-align: center; margin-top: 20px; color: #d63384; }
    .order {
      background: #fff;
      margin: 20px auto;
      width: 80%;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 5px 12px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
      text-align: left;
    }
    .order:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .order h3 { margin: 0 0 10px; color: #ff4da6; }
    .order p { margin: 5px 0; color: #444; }
    .status { font-weight: bold; }
    ul { list-style: none; padding: 0; }
    li { background: #fff0f6; margin: 5px 0; padding: 8px; border-radius: 8px; }
    a.order-link { text-decoration: none; color: inherit; display: block; }
  </style>
</head>
<body>

<div class="navbar">
  <a href="home.php">🏠 Home</a>
  
  <a href="orders.php">📦 My Orders</a>
  
</div>

<h2>📦 My Orders</h2>

<?php if ($orders->num_rows > 0) { 
    while($order = $orders->fetch_assoc()) { ?>
      <a class="order-link" href="receipt.php?id=<?= $order['id'] ?>">
      <div class="order">
        <h3>Order on <?= $order['created_at'] ?> — Total ₹<?= $order['total'] ?></h3>
        <p>Status: <span class="status"><?= ucfirst($order['status'] ?? 'Pending') ?></span></p>
        <p>Click to view detailed receipt 🧾</p>
      </div>
      </a>
<?php } } else { ?>
  <p style="text-align:center; margin-top:20px;">No orders found 🛍️</p>
<?php } ?>

</body>
</html>
