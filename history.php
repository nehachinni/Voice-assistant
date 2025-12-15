<?php
require_once "db.php";

$sql = "SELECT * FROM history ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . 
             " - Command: " . htmlspecialchars($row["command_text"]) . 
             " - Reply: " . htmlspecialchars($row["reply_text"]) . 
             " - Time: " . $row["created_at"] . "<br>";
    }
} else {
    echo "No history found.";
}

$conn->close();
?>
