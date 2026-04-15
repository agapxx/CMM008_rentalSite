<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'] ?? '';
$category_id = $data['category_id'] ?? 0;
$serial_number = $data['serial_number'] ?? '';
$condition = $data['condition'] ?? 'Good';
$quantity = $data['quantity'] ?? 0;
$description = $data['description'] ?? null;
$image_path = $data['image_path'] ?? null;

if (empty($name) || empty($category_id) || empty($serial_number)) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO equipment (name, category_id, serial_number, `condition`, quantity, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sississ", $name, $category_id, $serial_number, $condition, $quantity, $description, $image_path);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Equipment added']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>