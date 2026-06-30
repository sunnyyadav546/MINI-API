<?php
header("Content-Type: application/json");

$data = [
    "items" => ["Apple", "Banana", "Mango", "Orange"]
];

echo json_encode($data);
?>