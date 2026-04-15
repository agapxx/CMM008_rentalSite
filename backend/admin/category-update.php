<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;
$name = trim($data['name'] ?? '');

if (empty($id) || empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Category ID and name are required']);
    exit;
}

$stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
$stmt->bind_param("si", $name, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Category updated successfully']);
} else {
    if ($conn->errno == 1062) {
        echo json_encode(['success' => false, 'message' => 'Category name already exists']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
}

$stmt->close();
$conn->close();
?>