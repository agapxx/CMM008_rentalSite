<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$rentalId = $data['id'] ?? 0;
$adminId = $_SESSION['user_id'];

$conn->begin_transaction();
try {
    // Get rental details with equipment lock
    $stmt = $conn->prepare("SELECT equipment_id, quantity FROM rentals WHERE id = ? AND request_status = 'approved' AND return_status = 'pending'");
    $stmt->bind_param("i", $rentalId);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    if (!$rental) throw new Exception("Rental not found or not pending return");

    // Increase equipment quantity
    $stmt2 = $conn->prepare("UPDATE equipment SET quantity = quantity + ? WHERE id = ?");
    $stmt2->bind_param("ii", $rental['quantity'], $rental['equipment_id']);
    $stmt2->execute();

    // Update rental status
    $stmt3 = $conn->prepare("UPDATE rentals SET return_status = 'confirmed', returned_at = NOW(), return_confirmed_by = ? WHERE id = ?");
    $stmt3->bind_param("ii", $adminId, $rentalId);
    $stmt3->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Return confirmed']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$stmt->close();
$stmt2->close();
$stmt3->close();
$conn->close();
?>