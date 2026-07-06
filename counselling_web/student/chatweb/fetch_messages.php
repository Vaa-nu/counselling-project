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

$sql = "SELECT client, message FROM messages ORDER BY id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div><strong>" . $row['client'] . ":</strong> " . $row['message'] . "</div>";
    }
} else {
    echo "No messages yet.";
}

$conn->close();
?>
