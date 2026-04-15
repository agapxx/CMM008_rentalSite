<?php
// User requests to return a rented item
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$rentalId = $data['rental_id'] ?? 0;
$userId = $_SESSION['user_id'];

// Verify the rental belongs to this user and is in a returnable state
$check = $conn->prepare("SELECT id FROM rentals WHERE id = ? AND user_id = ? AND request_status = 'approved' AND return_status = 'not_requested'");
$check->bind_param("ii", $rentalId, $userId);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Rental not found or cannot be returned']);
    exit;
}

// Update to return pending
$stmt = $conn->prepare("UPDATE rentals SET return_status = 'pending', return_requested_at = NOW() WHERE id = ?");
$stmt->bind_param("i", $rentalId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Return request submitted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}

$stmt->close();
$conn->close();
?>