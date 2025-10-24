<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: user login.php");
    exit();
}
?>
<h2>Welcome, <?php echo $_SESSION["user_name"]; ?>!</h2>
<p>Your Role: <?php echo $_SESSION["role"]; ?></p>
<a href="logout.php">Logout</a>
