<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Category ID is required']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
} else {
    // Foreign key constraint will prevent deletion if category is used in equipment // ERROR CODE REFERRENCE: https://dev.mysql.com/doc/mysql-errors/9.6/en/server-error-reference.html
    if ($conn->errno == 1451) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete category because it has equipment assigned']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
}

$stmt->close();
$conn->close();
?>