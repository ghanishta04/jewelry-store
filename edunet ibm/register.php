<!DOCTYPE html>
<html>
<head>
  <title>Register - Cute Jewelry Store</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffe6f2, #fff0fa, #fff8ff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .box {
      background: #ffffffcc;
      backdrop-filter: blur(8px);
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
      text-align: center;
      width: 320px;
      animation: pop 0.5s ease;
    }

    @keyframes pop {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    h2 {
      color: #d63384;
      margin-bottom: 20px;
      font-size: 1.5em;
    }

    input {
      width: 85%;
      padding: 10px;
      margin: 10px 0;
      border: 2px solid #f8bbd0;
      border-radius: 10px;
      outline: none;
      transition: 0.3s;
      font-size: 14px;
    }

    input:focus {
      border-color: #d63384;
      box-shadow: 0 0 8px #f8bbd0;
    }

    button {
      width: 90%;
      padding: 12px;
      margin-top: 10px;
      border: none;
      border-radius: 15px;
      background: linear-gradient(135deg, #d63384, #f78fb3);
      color: white;
      font-weight: bold;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(214, 51, 132, 0.3);
    }

    p {
      margin-top: 15px;
      font-size: 14px;
      color: #333;
    }

    a {
      text-decoration: none;
      color: #d63384;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      margin-top: 10px;
      color: red;
      font-size: 13px;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>🌸 Create Account 🌸</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Enter Email" required><br>
      <input type="password" name="password" placeholder="Create Password" required><br>
      <button type="submit">Sign Up</button>
      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
