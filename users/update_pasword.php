<?php
require '../config.php';

$status  = 'info';   // success | error | info
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token            = $_POST['token'] ?? '';
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validations
    if ($password !== $confirm_password) {
        $status  = 'error';
        $message = "❌ Passwords do not match.";
    } elseif (strlen($password) < 6) {
        // optional: bump this to 8+
        $status  = 'error';
        $message = "❌ Password must be at least 6 characters.";
    } else {
        $now = time(); // ✅ integer unix timestamp

        // Verify token again
        $stmt = $conn->prepare("SELECT email FROM users WHERE reset_token = ? AND reset_expires >= ?");
        $stmt->bind_param("si", $token, $now);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $status  = 'error';
            $message = "❌ Invalid or expired reset link.";
        } else {
            $user  = $result->fetch_assoc();
            $email = $user['email'];

            // Hash password securely
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Update password & clear token
            $upd = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE email = ?");
            $upd->bind_param("ss", $hashed, $email);

            if ($upd->execute()) {
                $status  = 'success';
                $message = "✅ Password updated successfully. <a href='user login.php'>Login now</a>";
            } else {
                $status  = 'error';
                $message = "❌ Failed to update password. Please try again.";
            }
        }
    }
} else {
    $status  = 'info';
    $message = "Submit the form to update your password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Password Update – Status</title>
  <style>
    /* Page layout */
    * { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial; }
    body {
      background: yellow;
      display: grid;
      place-items: center;
      padding: 24px;
      color: #0f172a;
    }
    .card {
      width: 100%;
      max-width: 460px;
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.20);
      padding: 28px 26px 24px;
      text-align: center;
      animation: pop 0.35s ease-out;
    }
    @keyframes pop {
      from { transform: translateY(10px) scale(0.98); opacity: 0; }
      to   { transform: translateY(0)   scale(1);     opacity: 1; }
    }

    .title { font-size: 22px; font-weight: 700; margin: 8px 0 14px; }
    .msg   { font-size: 15px; line-height: 1.55; margin-top: 6px; }

    /* Animated icons */
    .icon-wrap { width: 86px; height: 86px; margin: 6px auto 10px; position: relative; }
    svg { width: 100%; height: 100%; display: block; }

    .circle {
      fill: none; stroke-width: 6; stroke-linecap: round;
      stroke-dasharray: 201; stroke-dashoffset: 201;
      animation: draw 0.6s ease-out forwards;
    }
    .tick, .cross-line {
      fill: none; stroke-width: 6; stroke-linecap: round; stroke-linejoin: round;
      stroke-dasharray: 90; stroke-dashoffset: 90;
      animation: draw 0.5s 0.2s ease-out forwards;
    }
    @keyframes draw { to { stroke-dashoffset: 0; } }

    /* Color themes */
    .success .circle   { stroke: #10b981; }
    .success .tick     { stroke: #10b981; }
    .error .circle     { stroke: #ef4444; }
    .error .cross-line { stroke: #ef4444; }
    .info  .circle     { stroke: #3b82f6; }
    .info  .tick       { stroke: #3b82f6; }

    .pill {
      display: inline-block; padding: 6px 10px; border-radius: 999px;
      font-size: 12px; font-weight: 700; letter-spacing: .3px; margin-bottom: 6px;
    }
    .pill.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .pill.error   { background: #fef2f2; color: #7f1d1d; border: 1px solid #fecaca; }
    .pill.info    { background: #eff6ff; color: #1e3a8a; border: 1px solid #bfdbfe; }

    .actions { margin-top: 16px; display: grid; gap: 10px; }
    .btn {
      display: inline-block; text-decoration: none; text-align: center;
      background: black; color: #fff; border-radius: 12px; padding: 12px 14px;
      font-weight: 700; box-shadow: 0 8px 16px rgba(37, 99, 235, 0.25);
      transition: transform .02s ease, background .2s ease;
    }
    .btn:hover { color: black;background: yellow; }
    .btn:active { transform: translateY(1px); }
    .muted { color: #64748b; font-size: 13px; }
  </style>
</head>
<body>
  <div class="card <?php echo htmlspecialchars($status); ?>">
    <div class="icon-wrap">
      <?php if ($status === 'success'): ?>
        <!-- Success tick animation -->
        <svg viewBox="0 0 72 72" class="success">
          <circle class="circle" cx="36" cy="36" r="30"/>
          <path class="tick" d="M22 37 L32 47 L52 27"/>
        </svg>
      <?php elseif ($status === 'error'): ?>
        <!-- Error cross animation -->
        <svg viewBox="0 0 72 72" class="error">
          <circle class="circle" cx="36" cy="36" r="30"/>
          <path class="cross-line" d="M26 26 L46 46"/>
          <path class="cross-line" d="M46 26 L26 46"/>
        </svg>
      <?php else: ?>
        <!-- Info (blue tick) -->
        <svg viewBox="0 0 72 72" class="info">
          <circle class="circle" cx="36" cy="36" r="30"/>
          <path class="tick" d="M22 37 L32 47 L52 27"/>
        </svg>
      <?php endif; ?>
    </div>

    <span class="pill <?php echo htmlspecialchars($status); ?>">
      <?php echo strtoupper(htmlspecialchars($status)); ?>
    </span>

    <div class="title">
      <?php
        echo ($status === 'success') ? 'Password Updated' :
             (($status === 'error')  ? 'Update Failed' : 'Status');
      ?>
    </div>

    <div class="msg"><?php echo $message; ?></div>

    <div class="actions">
      <a class="btn" href="user login.php">Go to Login</a>
      <span class="muted">If the issue persists, request a new reset link.</span>
    </div>
  </div>
</body>
</html>
