<?php
session_start();
include("config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login    = trim($_POST["login"]);  // email or phone
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"])) {
            $_SESSION["user_id"]   = $row["id"];
            $_SESSION["user_name"] = $row["name"];
            if (isset($row["role"])) {
                $_SESSION["role"] = $row["role"];
            }
            header("Location: profile.php");
            exit();
        } else {
            $message = "❌ Invalid password!";
        }
    } else {
        $message = "⚠️ No account found with that email/phone!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #FFEA00;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #f5f5f5;
    }
    .container {
      background: #333;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.4);
      width: 350px;
      text-align: center;
    }
    h2 { margin-bottom: 20px; color: #fff; }
    .msg {
      background: #ff4d4d;
      color: #fff;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    input {
      width: 90%;
      padding: 12px;
      margin: 8px 0;
      border: 1;
		border-color: yellow;
      border-radius: 8px;
      outline: none;
      font-size: 14px;
    }
    input[type="text"], input[type="password"] {
      background: #555;
      color: #fff;
    }
    input::placeholder { color: #ccc; }
    button {
      width: 95%;
      padding: 12px;
      margin-top: 10px;
      background: #FFFFFF;
      color: #000000;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
    }
    button:hover { background: #000000; color: white; }
    a {
      color: yellow;
      text-decoration: none;
      font-size: 14px;
    }
    a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>

    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST" action="home.php">
       <input type="text" name="login" placeholder="Email or Phone Number" required>
       <input type="password" name="password" placeholder="Password" required>
       <button type="submit">Submit</button>
    </form><br>

    <a href="user registration.php">New user? Register here</a><br><br>
    <a href="forgot_password.php">Forgot Password?</a>
  </div>
</body>
</html>
