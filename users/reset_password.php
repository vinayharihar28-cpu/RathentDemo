<?php
require '../config.php';

if (!isset($_GET['token'])) {
    die("❌ Invalid or missing token.");
}

$token = $_GET['token'];
$now = time();

// Verify token
$stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires >= ?");
$stmt->bind_param("si", $token, $now);	
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ This reset link is invalid or expired.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: black;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .reset-box {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="reset-box">
        <h2>Reset Password</h2>
        <form action="/Rathent/users/update_pasword.php" method="POST">
  <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
  <input type="password" name="password" placeholder="Enter new password" required>
  <input type="password" name="confirm_password" placeholder="Confirm password" required>
  <button type="submit">Update Password</button>
</form>

    </div>
</body>
</html>

