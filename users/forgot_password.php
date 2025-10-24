<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #FFEA00; /* black background */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }
    .form-container {
      background: #fff; /* white card */
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.4);
      width: 340px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #000; /* black heading */
    }
    input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid #FFD700; /* golden yellow border */
      border-radius: 8px;
      outline: none;
      font-size: 14px;
      background: #fdfdfd;
      color: #000;
    }
    input::placeholder {
      color: #666;
    }
    button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      background: #FFD700; /* yellow */
      color: #000; /* black text */
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: 0.3s;
    }
    button:hover {
      background: #000; /* invert colors on hover */
      color: #FFD700;
      border: 2px solid #FFD700;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Forgot Password</h2>
    <form action="send_reset.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit">Send Reset Link</button>
    </form>
  </div>
</body>
</html>
