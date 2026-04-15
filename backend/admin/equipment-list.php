<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$sql = "SELECT e.*, c.name AS category_name 
        FROM equipment e 
        LEFT JOIN categories c ON e.category_id = c.id 
        ORDER BY e.name";
$result = $conn->query($sql);
$equipment = [];
while ($row = $result->fetch_assoc()) {
    $equipment[] = $row;
}

$conn->close();
echo json_encode($equipment);
