<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Admin View - User Set Date and Time</title>
</head>
<body>
    <div class="container">
        <h1>Saved User Date and Time Entries</h1>
        <div class="date-time-list">
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "UserDateTimeDB";

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $conn->prepare("SELECT * FROM UserDateTimeRecords ORDER BY created_at DESC");
                $stmt->execute();

                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if ($results) {
                    foreach ($results as $row) {
                        echo "<p>ID: " . $row['id'] . " | Date and Time: " . $row['user_date_time'] . " | Submitted At: " . $row['created_at'] . "</p>";
                    }
                } else {
                    echo "<p>No entries found.</p>";
                }
            } catch(PDOException $e) {
                echo "Error: " . $e->getMessage();
            }

            $conn = null;
            ?>
        </div>
    </div>
</body>
</html>

