<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Home</title>
</head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
  <p>This is your coffee menu page.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
