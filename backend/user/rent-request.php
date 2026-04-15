<?php
// Submit a new rental request
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$equipmentId = $data['equipment_id'] ?? 0;
$quantity = $data['quantity'] ?? 1;
$userId = $_SESSION['user_id'];

if (empty($equipmentId) || $quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

// Check if equipment exists and has enough quantity
$check = $conn->prepare("SELECT quantity FROM equipment WHERE id = ?");
$check->bind_param("i", $equipmentId);
$check->execute();
$eq = $check->get_result()->fetch_assoc();

if (!$eq) {
    echo json_encode(['success' => false, 'message' => 'Equipment not found']);
    exit;
}

if ($eq['quantity'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Not enough quantity available']);
    exit;
}

// Insert rental request (quantity not deducted yet)
$stmt = $conn->prepare("INSERT INTO rentals (equipment_id, user_id, quantity, request_status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("iii", $equipmentId, $userId, $quantity);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Rental request submitted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>