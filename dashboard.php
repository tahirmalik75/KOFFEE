<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</h2>
  <p>This is your dashboard.</p>
  <div class="toggle" onclick="location.href='logout.php'">Logout</div>
</div>
</body>
</html>
