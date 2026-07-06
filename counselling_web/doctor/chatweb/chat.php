<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chat_d";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get client and message from request
$client = $_POST['client'];
$message = $_POST['message'];

// Insert message into database
$sql = "INSERT INTO messages (client, message) VALUES ('$client', '$message')";
if ($conn->query($sql) === TRUE) {
    echo "Message sent successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

