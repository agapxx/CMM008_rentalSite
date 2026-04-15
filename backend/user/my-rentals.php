<?php
// Get all rentals for the logged-in user
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

require_once '../connect.php';

$userId = $_SESSION['user_id'];

$sql = "SELECT r.*, e.name AS equipment_name, e.image_path 
        FROM rentals r
        JOIN equipment e ON r.equipment_id = e.id
        WHERE r.user_id = ?
        ORDER BY r.requested_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$rentals = [];
while ($row = $result->fetch_assoc()) {
    $rentals[] = $row;
}
echo json_encode($rentals);
$stmt->close();
$conn->close();
?>