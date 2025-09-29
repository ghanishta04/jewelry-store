<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Twinkle Trinkets</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff0f6, #ffe6f0);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .box {
      background: #ffffff;
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 18px rgba(0,0,0,.1);
      text-align: center;
      width: 400px;
      animation: fadeIn 0.7s ease-in-out;
    }

    .welcome {
      font-size: 20px;
      color: #ff4da6;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .box h2 {
      margin-bottom: 20px;
      font-weight: 600;
      color: #d63384;
    }

    input {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border-radius: 10px;
      border: 1.5px solid #ff80bf;
      font-size: 15px;
      outline: none;
      transition: border 0.3s ease;
    }

    input:focus {
      border: 1.5px solid #d63384;
      box-shadow: 0 0 6px rgba(214,51,132,0.3);
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: linear-gradient(135deg, #ff80bf, #ff4da6);
      border: none;
      border-radius: 25px;
      font-size: 16px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background: linear-gradient(135deg, #ff4da6, #e60073);
      transform: translateY(-2px);
    }

    p {
      margin-top: 20px;
      font-size: 14px;
      color: #444;
    }

    a {
      color: #d63384;
      text-decoration: none;
      font-weight: 600;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      color: #e60073;
      font-size: 14px;
      margin-top: 10px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="box">
    <p class="welcome">🌟 Welcome to Twinkle Trinkets 🌟</p>
    <h2>✨ Login ✨</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    </form>
    <p>New user? <a href="register.php">Create an account</a></p>
  </div>
</body>
</html>
