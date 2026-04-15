<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT r.id, e.name AS equipment_name, u.username, r.quantity, r.request_status, r.return_status, r.requested_at, r.due_date 
        FROM rentals r
        JOIN equipment e ON r.equipment_id = e.id
        JOIN users u ON r.user_id = u.id";

if ($filter === 'pending') {
    $sql .= " WHERE r.request_status = 'pending'";
} elseif ($filter === 'approved') {
    $sql .= " WHERE r.request_status = 'approved' AND r.return_status != 'confirmed'";
} elseif ($filter === 'rejected') {
    $sql .= " WHERE r.request_status = 'rejected'";
} elseif ($filter === 'return_pending') {
    $sql .= " WHERE r.return_status = 'pending'";
} elseif ($filter === 'returned') {
    $sql .= " WHERE r.return_status = 'confirmed'";
}
$sql .= " ORDER BY r.requested_at DESC";

$result = $conn->query($sql);
$rentals = [];
while ($row = $result->fetch_assoc()) $rentals[] = $row;
echo json_encode($rentals);

$conn->close();
?>