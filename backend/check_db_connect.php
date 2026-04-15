<?php
header('Content-Type: application/json');
$configured = file_exists('connect.php');

if ($configured == true) {
    http_response_code(200);
    echo json_encode(array("success" => true, "configured" => true, "message" => "Database is configured."));
} else {
    http_response_code(404);
    echo json_encode(array("success" => false, "configured" => false, "message" => "Database configuration not found."));
}
