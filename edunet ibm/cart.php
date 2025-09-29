<?php
session_start();
require 'db.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST['quantity'] as $id => $qty) {
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
}

// If cart is empty
if (empty($_SESSION['cart'])) {
    echo "<p style='text-align:center; font-size:18px; margin-top:50px;'>Your cart is empty. <a href='home.php'>Go back to shop</a></p>";
    exit;
}

// Fetch products in cart
$ids = implode(",", array_keys($_SESSION['cart']));
$result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Cart - Twinkle Trinkets</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* BASE */
    body {
      font-family: 'Poppins', sans-serif;
      background: #fff0f6;
      margin: 0;
      padding: 0;
      color: #333;
    }

    a {
      text-decoration: none;
      font-weight: 600;
    }

    /* HEADER */
    .header {
      background: #ffe6f0;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .header a {
      background: #ff80bf;
      color: #fff;
      padding: 10px 20px;
      border-radius: 25px;
      transition: 0.3s;
    }

    .header a:hover {
      background: #ff4da6;
    }

    /* TITLE */
    h2 {
      text-align: center;
      font-size: 32px;
      margin: 30px 0;
      color: #d63384;
      position: relative;
    }

    h2::before, h2::after {
      content: "✨";
      font-size: 20px;
      margin: 0 8px;
    }

    /* TABLE */
    table {
      width: 90%;
      max-width: 850px;
      margin: 0 auto 40px auto;
      border-collapse: collapse;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      background: #fff;
    }

    th, td {
      padding: 16px 12px;
      text-align: center;
    }

    th {
      background: #ffb3d9;
      color: #fff;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:nth-child(even) td {
      background: #ffe6f0;
    }

    tr:hover td {
      background: #ffccd9;
      transition: 0.3s;
    }

    td b {
      color: #d63384;
      font-weight: 600;
    }

    /* CHECKOUT */
    .checkout {
      text-align: center;
      margin-bottom: 60px;
    }

    .checkout a {
      background: linear-gradient(135deg, #ff80bf, #ff4da6);
      color: #fff;
      padding: 14px 32px;
      border-radius: 30px;
      font-size: 16px;
      font-weight: 600;
      display: inline-block;
      transition: 0.3s;
    }

    .checkout a:hover {
      background: linear-gradient(135deg, #ff4da6, #e60073);
      transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media(max-width:600px){
      table, th, td {
        font-size: 14px;
        padding: 10px 8px;
      }
      .checkout a {
        padding: 12px 24px;
      }
      .header {
        padding: 10px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="header">
    <a href="home.php">🏠 Home</a>
    <a href="logout.php">Logout</a>
  </div>

  <h2>Your Cart</h2>

  <table>
    <tr>
      <th>Product</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Subtotal</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
    ?>
    <tr>
      <td><?= $row['name'] ?></td>
      <td>₹<?= $row['price'] ?></td>
      <td><?= $qty ?></td>
      <td>₹<?= $subtotal ?></td>
    </tr>
    <?php } ?>

    <tr>
      <td colspan="3"><b>Total</b></td>
      <td><b>₹<?= $total ?></b></td>
    </tr>
  </table>

  <div class="checkout">
    <a href="checkout.php">💳 Proceed to Payment</a>
  </div>

</body>
</html>
