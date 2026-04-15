<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$result = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}


$conn->close();
echo json_encode($categories);