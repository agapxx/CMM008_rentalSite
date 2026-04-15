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
    // Get rental details
    $stmt = $conn->prepare("SELECT equipment_id, quantity FROM rentals WHERE id = ? AND request_status = 'pending'");
    $stmt->bind_param("i", $rentalId);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    if (!$rental) throw new Exception("Rental not found or not pending");

    // Check quantity available
    $stmt2 = $conn->prepare("SELECT quantity FROM equipment WHERE id = ? FOR UPDATE");
    $stmt2->bind_param("i", $rental['equipment_id']);
    $stmt2->execute();
    $eq = $stmt2->get_result()->fetch_assoc();
    if ($eq['quantity'] < $rental['quantity']) throw new Exception("Insufficient quantity available");

    // Update equipment quantity
    $newQty = $eq['quantity'] - $rental['quantity'];
    $stmt3 = $conn->prepare("UPDATE equipment SET quantity = ? WHERE id = ?");
    $stmt3->bind_param("ii", $newQty, $rental['equipment_id']);
    $stmt3->execute();

    // Update rental record
    $dueDate = date('Y-m-d', strtotime('+7 days')); // Default 7-day rental period
    $stmt4 = $conn->prepare("UPDATE rentals SET request_status = 'approved', approved_by = ?, approved_at = NOW(), rented_at = NOW(), due_date = ? WHERE id = ?");
    $stmt4->bind_param("isi", $adminId, $dueDate, $rentalId);
    $stmt4->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Rental approved']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$stmt->close();
$stmt2->close();
$stmt3->close();
$stmt4->close();
$conn->close();
?>