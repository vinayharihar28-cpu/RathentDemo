<?php
include("../config.php");

$message = "";

if (isset($_GET["token"])) {
    $token = $_GET["token"];

    // ✅ Secure prepared statement
    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE reset_token = ? AND reset_token_expire > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $newPassword = password_hash($_POST["password"], PASSWORD_BCRYPT);

            $update = $conn->prepare("UPDATE admin_user SET password = ?, reset_token = NULL, reset_token_expire = NULL WHERE reset_token = ?");
            $update->bind_param("ss", $newPassword, $token);
            
            if ($update->execute()) {
                $message = "✅ Password reset successful! <a href='login.php'>Login</a>";
            } else {
                $message = "❌ Error updating password.";
            }
        }
    } else {
        $message = "⚠️ Invalid or expired token!";
    }
    $stmt->close();
} else {
    $message = "⚠️ No token provided!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <link rel="stylesheet" href="style.css"> <!-- ✅ Same CSS for all -->
</head>
<body>
  <div class="container">
    <h2>🔑 Reset Password</h2>
    
    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

    <?php if (isset($result) && $result->num_rows === 1 && empty($_POST)) { ?>
      <form method="POST">
          <input type="password" name="password" placeholder="New Password" required>
          <button type="submit">Reset</button>
      </form>
    <?php } ?>
  </div>
</body>
</html>
