<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "UserDateTimeDB";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userDateTime = $_POST['datetime'];

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("INSERT INTO UserDateTimeRecords (user_date_time) VALUES (:userDateTime)");
        $stmt->bindParam(':userDateTime', $userDateTime);
        $stmt->execute();

        echo "Date and Time saved successfully.";
        header("Location: atdr.html");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $conn = null;
}
?>




