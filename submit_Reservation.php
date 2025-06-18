<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Connect to MySQL
    $conn = new mysqli("localhost", "root", "", "coffee_shop");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form data
    $name   = $conn->real_escape_string($_POST['name']);
    $email  = $conn->real_escape_string($_POST['email']);
    $date   = $conn->real_escape_string($_POST['date']);
    $time   = $conn->real_escape_string($_POST['time']);
    $person = $conn->real_escape_string($_POST['person']);

    // Insert data into reservation table
    $sql = "INSERT INTO reservations (name, email, date, time, person)
            VALUES ('$name', '$email', '$date', '$time', '$person')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2 style='color:green;'>✅ Reservation saved successfully!</h2>";
    } else {
        echo "<h2 style='color:red;'>❌ Error: " . $conn->error . "</h2>";
    }

    $conn->close();
} else {
    echo "<h2 style='color:orange;'>⚠️ Invalid request method.</h2>";
}
?>
