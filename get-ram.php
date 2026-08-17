<?php
// Set headers for JSON response
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

// Define the RAM value
$response = [
    'ram_mb' => 1024
];

// Return the data encoded as JSON
echo json_encode($response);
exit;
?>
