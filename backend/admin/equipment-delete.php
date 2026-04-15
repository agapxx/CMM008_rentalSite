<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM equipment WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Equipment deleted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Cannot delete equipment that is referenced in rentals.']);
}

$stmt->close();
$conn->close();
?>