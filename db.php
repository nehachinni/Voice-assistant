<?php
$host = "127.0.0.1";
$user = "root";
$password = ""; // add your MySQL root password if set
$db = "voice_assistant";
$port = "3307"; // XAMPP MySQL port

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
