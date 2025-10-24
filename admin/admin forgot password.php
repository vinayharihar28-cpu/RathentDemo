<?php
include("../config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // ✅ Secure query
    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Generate reset token
        $token = bin2hex(random_bytes(16));
        $expire = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = $conn->prepare("UPDATE admin_user SET reset_token = ?, reset_token_expire = ? WHERE email = ?");
        $update->bind_param("sss", $token, $expire, $email);
        $update->execute();

        // For now → display reset link (later: send email)
        $resetLink = "reset_password.php?token=$token";
        $message = "✅ Password reset link: <a href='$resetLink'>Click Here</a>";

    } else {
        $message = "⚠️ No admin found with this email!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css"> <!-- ✅ Using same CSS -->
</head>
<body>
  <div class="container">
    <h2>🔐 Forgot Password (Admin)</h2>

    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Your Email" required>
        <button type="submit">Send Reset Link</button>
    </form>

    <a href="login.php">Back to Login</a>
  </div>
</body>
</html>
