<?php
header('Content-Type: application/json');

$response = [];

// Check karein ki name parameter hai ya nahi
if (isset($_GET['name']) && !empty($_GET['name'])) {
    $name = $_GET['name'];
    $response['message'] = "Hello, " . $name . "! Aapka API sahi kaam kar raha hai.";
} else {
    $response['message'] = "Hello! Kripya URL me 'name' parameter pass karein.";
}

echo json_encode($response);