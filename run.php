<?php
header("Content-Type: application/json");
require_once "db.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
$command = $data["command"] ?? "";

$output = "";
$insertId = null;

if ($command) {
    // Path to your exact Python interpreter
    $python = "C:\\Users\\chinn\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";

    // Escape safely
    $escaped = escapeshellarg($command);

    // Run Python script
    $cmd = "\"$python\" assistant.py $escaped";
    $result = shell_exec($cmd . " 2>&1");  // also capture errors
    $output = trim($result);

    // Save into DB
    $stmt = $conn->prepare("INSERT INTO history (command_text, reply_text) VALUES (?, ?)");
    $stmt->bind_param("ss", $command, $output);
    $stmt->execute();
    $insertId = $stmt->insert_id;
}

echo json_encode(["id" => $insertId, "reply" => $output]);
