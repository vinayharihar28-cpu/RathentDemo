<?php
include("config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $phone    = $_POST["phone"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // secure hash

    // ✅ Use prepared statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);

    if ($stmt->execute()) {
        $message = "✅ Registration successful! <a href='user login.php'>Login Here</a>";
    } else {
        $message = "⚠️ Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Register</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: yellow; /* black */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }
    .container {
      background: #141414;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.4);
      width: 350px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: yellow;
    }
    .msg {
      background: #FFD700; /* yellow alert */
      color: #000;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
      font-weight: bold;
    }
    input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid #FFD700; /* yellow border */
      border-radius: 8px;
      outline: none;
      font-size: 14px;
      background: #fafafa;
      color: #000;
    }
    input::placeholder {
      color: #666;
    }
    button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      background: yellow; /* yellow */
      color: #000;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s ease;
    }
    button:hover {
      background: #000;
      color: #FFD700;
      border: 2px solid #FFD700;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
      font-weight: bold;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>User Registration</h2>

    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}" title="Enter 10-digit number">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <a href="user login.php">🔑 Already have an account? Login</a>
  </div>
</body>
</html>
