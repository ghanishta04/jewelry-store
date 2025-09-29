<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';

$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style1.css">
  <title>Home - Cute Jewelry Store</title>
  <style>
    .qty-box { display:flex; justify-content:center; align-items:center; margin:10px 0; }
    .qty-box button { width:30px; height:30px; border:none; background:#ff80bf; color:white; border-radius:50%; font-weight:bold; cursor:pointer; }
    .qty-box input { width:40px; text-align:center; border:1px solid #ddd; margin:0 5px; border-radius:5px; }
  </style>
</head>
<body>
<div class="navbar">
  <a href="home.php">🏠 Home</a>
  
  <a href="orders.php">📦 My Orders</a>

</div>

<!-- Logout Header -->
<div style="background:#ffe6f0; padding:10px; text-align:right;">
  <a href="logout.php" style="
    background:#ff80bf;
    color:white;
    padding:8px 15px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
  ">Logout</a>
</div>

<h1>🌸 Twinkle Trinkets 🌸</h1>

<form action="cart.php" method="post">
<div class="products">
  <?php while($row = $products->fetch_assoc()) { ?>
      <div class="card">
        <img src="uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
        <h3><?= $row['name'] ?></h3>
        <p><?= $row['description'] ?></p>
        <p>₹<?= $row['price'] ?></p>

        <!-- Quantity Selector -->
        <div class="qty-box">
          <button type="button" class="minus">-</button>
          <input type="number" name="quantity[<?= $row['id'] ?>]" value="0" min="0">
          <button type="button" class="plus">+</button>
        </div>
      </div>
  <?php } ?>
</div>

<button type="submit" style="
    margin-top:20px; 
    background:#ff4da6; 
    color:white; 
    padding:10px 20px; 
    border:none; 
    border-radius:25px; 
    cursor:pointer;
">🛒 Go to Cart</button>
</form>

<script>
const plusButtons = document.querySelectorAll('.plus');
const minusButtons = document.querySelectorAll('.minus');

plusButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = btn.previousElementSibling;
        input.value = parseInt(input.value) + 1;
    });
});

minusButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = btn.nextElementSibling;
        let current = parseInt(input.value);
        if(current > 0) input.value = current - 1; // Prevent going below 1
    });
});

// Optional: Prevent typing 0 or negative manually
document.querySelectorAll('.qty-box input').forEach(input => {
    input.addEventListener('input', () => {
        if(input.value < 0) input.value = 0;
    });
});

</script>

</body>
</html>
