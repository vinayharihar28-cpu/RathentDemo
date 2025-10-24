<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';

require '../config.php'; // DB connection

$status  = 'info';   // 'success' | 'error' | 'info'
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST['email'] ?? ''));

    if ($email === '') {
        $status = 'error';
        $message = "Please enter a valid email.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $token   = bin2hex(random_bytes(50));
            $expires = time() + 1800; // 30 mins

            // Save token
            $upd = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
            $upd->bind_param("sis", $token, $expires, $email);
            $upd->execute();

            if ($upd->affected_rows === 0) {
                // Row not updated (race condition or DB issue)
                $status = 'error';
                $message = "Couldn’t set a reset link for this email. Please try again.";
            } else {
                // Send Email
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'vinayharihar28@gmail.com';   // your Gmail
                    $mail->Password   = 'uouy nzfm lyjx dewe';        // your Gmail App Password
                    $mail->SMTPSecure = 'tls';
                    $mail->Port       = 587;

                    $mail->setFrom('vinayharihar28@gmail.com', 'Rathent');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
$mail->Subject = "Password Reset Request";

$resetLink = "http://localhost/Rathent/users/reset_password.php?token=$token";

// ✅ Styled HTML email body
$mail->Body = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f9fafb; padding:20px; color:#111827;">
  <table width="100%" cellspacing="0" cellpadding="0" style="max-width:480px; margin:auto; background:#ffffff; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:20px;">
    <tr>
      <td align="center" style="padding:20px 0;">
        <h2 style="margin:0; font-size:22px; color:black;">Reset Your Password</h2>
      </td>
    </tr>
    <tr>
      <td style="padding:10px 20px; font-size:15px; color:#374151; line-height:1.6;">
        We received a request to reset your password. Click the button below to set a new password:
      </td>
    </tr>
    <tr>
      <td align="center" style="padding:20px;">
        <a href="'.$resetLink.'" 
           style="background:yellow; color:black; padding:12px 20px; text-decoration:none; border-radius:6px; font-weight:bold; display:inline-block;">
          Reset Password
        </a>
      </td>
    </tr>
    <tr>
      <td style="padding:10px 20px; font-size:13px; color:#6b7280;">
        If you didn’t request this, you can safely ignore this email.
      </td>
    </tr>
  </table>
</body>
</html>
';

// ✅ Plain-text fallback
$mail->AltBody = "Reset your password using this link: $resetLink";


                    $mail->send();
                    $status  = 'success';
                    $message = "Reset link sent to <b>$email</b>. Please check your inbox.";
                } catch (Exception $e) {
                    $status  = 'error';
                    $message = "Message could not be sent. SMTP error: " . htmlentities($mail->ErrorInfo);
                }
            }
        } else {
            $status  = 'error';
            $message = "No account found with that email.";
        }
    }
} else {
    $status  = 'info';
    $message = "Submit the form to receive a reset link.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Password Reset – Email Status</title>
  <style>
    /* Page layout */
    * { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial; }
    body {
      background: #474747;
      display: grid;
      place-items: center;
      padding: 24px;
      color: #0f172a;
    }
    .card {
      width: 100%;
      max-width: 460px;
      background: #ffffff;
		border: solid #FFF000;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.20);
      padding: 28px 26px 24px;
      text-align: center;
      animation: pop 0.35s ease-out;
    }
    @keyframes pop {
      from { transform: translateY(10px) scale(0.98); opacity: 0; }
      to   { transform: translateY(0) scale(1);       opacity: 1; }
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
      background: #FFF000 ;color: black; border-radius: 12px; padding: 12px 14px;
      font-weight: 700; box-shadow: 0 8px 16px rgba(37, 99, 235, 0.25);
      transition: transform .02s ease, background .2s ease;
    }
    .btn:hover { background: black;color:#FFF700 }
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
        echo ($status === 'success') ? 'Email Sent' :
             (($status === 'error')  ? 'Something Went Wrong' : 'Status');
      ?>
    </div>

    <div class="msg"><?php echo $message; ?></div>

    <div class="actions">
      <a class="btn" href="user login.php">Back</a>
      <span class="muted">Need help? Contact support.</span>
    </div>
  </div>
</body>
</html>
