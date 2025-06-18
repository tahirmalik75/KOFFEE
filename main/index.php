<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Main Project Page</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h2>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</h2>
  <p>This is your main project page.</p>
  <a class="toggle" href="../auth/logout.php">Logout</a>
</div>
</body>
</html>
