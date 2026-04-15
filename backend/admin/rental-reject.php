<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$rentalId = $data['id'] ?? 0;
$reason = trim($data['reason'] ?? '');

if (!$reason) {
    echo json_encode(['success' => false, 'message' => 'Rejection reason required']);
    exit;
}

$stmt = $conn->prepare("UPDATE rentals SET request_status = 'rejected', rejection_reason = ? WHERE id = ? AND request_status = 'pending'");
$stmt->bind_param("si", $reason, $rentalId);
if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Rental rejected']);
} else {
    echo json_encode(['success' => false, 'message' => 'Rental not found or already processed']);
}

$stmt->close();
$conn->close();
?>