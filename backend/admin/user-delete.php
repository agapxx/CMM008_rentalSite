<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

// Prevent deleting own account
if ($id == $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
    exit;
}

$stmt0 = $conn->prepare("DELETE FROM rentals WHERE user_id = ?");
$stmt0->bind_param("i", $id);

if ($stmt0->execute()) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'User deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'unexpected error']);
    }
} else {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Cannot delete user with existing rentals']);
}

$stmt0->close();
$stmt->close();
$conn->close();
?>