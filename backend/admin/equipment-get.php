<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

// Use the ID to get details of a single equipment item for editing
$id = $_GET['id'] ?? 0;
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
echo json_encode($equipment);

$stmt->close();
$conn->close();
