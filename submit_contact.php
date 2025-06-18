<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Connect to the MySQL database
    $conn = new mysqli("localhost", "root", "", "coffee_shop");

    // Step 2: Check the connection
    if ($conn->connect_error) {
        die("<h2 style='color:red;'>Database Connection Failed: " . $conn->connect_error . "</h2>");
    }

    // Step 3: Get and validate form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        echo "<h2 style='color:red;'>❌ All fields are required.</h2>";
        exit;
    }

    // Step 4: Prepare and execute SQL insert
    $sql = "INSERT INTO contacts (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE)  {
        echo "<h2 style='color:green;'>✅ Message sent successfully!</h2>";
    } else {
        echo "<h2 style='color:red;'>❌ Error: " . $sql->error . "</h2>";
    }

    
    $conn->close();
} else {
    echo "<h2 style='color:orange;'>⚠️ Invalid request method.</h2>";
}
?>
