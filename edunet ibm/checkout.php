<?php
session_start();
require 'db.php';

$total = 0;

// Calculate cart total
$products = [];
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");

    while($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $qty;
        $row['quantity'] = $qty;
        $row['subtotal'] = $subtotal;
        $total += $subtotal;
        $products[] = $row;
    }
}

$message = "";
$status = "";

// Handle payment form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = trim($_POST['name']);
    $cardNo = preg_replace('/\s+/', '', $_POST['card_no']);
    $cvv    = $_POST['cvv'];

    if (empty($name) || empty($cardNo) || empty($cvv)) {
        $message = "Please fill all fields.";
        $status = "error";
    } elseif (strlen($cardNo) != 16 || !ctype_digit($cardNo)) {
        $message = "Invalid card number. Please enter exactly 16 digits.";
        $status = "error";
    } elseif (!preg_match('/^[0-9]{3}$/', $cvv)) {
        $message = "Invalid CVV. Must be 3 digits.";
        $status = "error";
    } elseif ($total <= 0) {
        $message = "Your cart is empty. Please add items before payment.";
        $status = "error";
    } else {
        if (substr($cardNo, -1) % 2 == 0) {
            $message = "✅ Payment Accepted! Thank you for your purchase.";
            $status = "success";

            $userId = $_SESSION['id'];
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, created_at) VALUES (?, ?, 'Paid', NOW())");
            $stmt->bind_param("id", $userId, $total);
            $stmt->execute();
            $orderId = $stmt->insert_id;

            foreach ($_SESSION['cart'] as $pid => $qty) {
                $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmtItem->bind_param("iii", $orderId, $pid, $qty);
                $stmtItem->execute();
            }

            $_SESSION['cart'] = [];
            header("Location: receipt.php?id=".$orderId);
            exit();
        } else {
            $message = "❌ Payment Declined! Please try another card.";
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Cute Jewelry Store</title>

<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* Body with pastel gradient background */
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ffe0f0, #fff0d9, #e0f7ff);
}

/* Checkout box */
.checkout-box {
    width: 360px;
    background-color: #ffffff; 
    border-radius: 25px;
    padding: 35px 25px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.06);
    text-align: center;
    transition: transform 0.2s ease;
}

.checkout-box:hover {
    transform: translateY(-3px);
}

/* Heading */
.checkout-box h2 {
    font-size: 26px;
    color: #ff85b3; /* pastel pink */
    margin-bottom: 18px;
    transition: color 0.3s ease;
}

.checkout-box h2:hover {
    color: #ff4da6;
}

/* Total */
.checkout-box p {
    font-size: 17px;
    margin-bottom: 18px;
    color: #555;
}

/* Inputs */
.checkout-box input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 12px;
    border: 1px solid #eee;
    background-color: #fafafa;
    font-size: 15px;
    transition: 0.3s;
}

.checkout-box input:focus {
    border-color: #ffbcd9;
    outline: none;
    box-shadow: 0 0 8px rgba(255,188,217,0.4);
}

/* Button */
.checkout-box button {
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg, #ffbcd9, #ff85b3);
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.checkout-box button:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #ff85b3, #ffbcd9);
}

/* Message */
.message {
    margin-top: 12px;
    font-weight: bold;
    padding: 10px;
    border-radius: 12px;
    animation: fadeIn 0.6s ease;
    background-color: <?= ($status=='error') ? '#ffe6f0' : '#e6ffed' ?>;
    color: <?= ($status=='error') ? '#e83e8c' : '#28a745' ?>;
}

/* Placeholder */
input::placeholder {
    color: #bbb;
    font-weight: 500;
}

/* Fade in animation */
@keyframes fadeIn {
    0% {opacity: 0; transform: translateY(-5px);}
    100% {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>

<div class="checkout-box">
    <h2>💳 Checkout</h2>
    <p>Total Amount: <b>₹<?= $total ?></b></p>

    <?php if($message != ""): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Name on Card" required>
        <input type="text" name="card_no" placeholder="Card Number" required maxlength="19">
        <input type="text" name="cvv" placeholder="CVV" required maxlength="3">
        <button type="submit">Pay Now</button>
    </form>
</div>

</body>
</html>
