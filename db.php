<?php
$host = "localhost";
$db = "user_auth";
$user = "root"; // use your DB username
$pass = "";     // use your DB password

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>