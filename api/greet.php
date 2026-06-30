<?php
header("Content-Type: application/json");

$name = $_GET['name'] ?? "Guest";
$name = htmlspecialchars($name);

echo json_encode([
    "message" => "Hello, $name!"
]);
?>