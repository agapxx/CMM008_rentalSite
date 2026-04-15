<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);

// Use the ID to get details of a single equipment item for editing
$id = $data['id'] ?? 0;
if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

// Fetch the Equipment item to ensure it exists before updating
$stmt = $conn->prepare("SELECT * FROM equipment WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$equipment = $result->fetch_assoc();

if (!$equipment) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Equipment not found']);
    exit;
}

$name = $data['name'] ?? $equipment['name'] ?? '';
$category_id = $data['category_id'] ?? $equipment['category_id'] ?? 0;
$serial_number = $data['serial_number'] ?? $equipment['serial_number'] ?? '';
$condition = $data['condition'] ?? $equipment['condition'] ?? 'Good';
$quantity = $data['quantity'] ?? $equipment['quantity'] ?? 0;
$description = $data['description'] ?? $equipment['description'] ?? null;
$image_path = $data['image_path'] ?? $equipment['image_path'] ?? null;

if (empty($name) || empty($category_id) || empty($serial_number)) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

// Update the equipment item record with the new values
$stmt = $conn->prepare("UPDATE equipment SET name=?, category_id=?, serial_number=?, `condition`=?, quantity=?, description=?, image_path=? WHERE id=?");
$stmt->bind_param("sississi", $name, $category_id, $serial_number, $condition, $quantity, $description, $image_path, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Equipment updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>