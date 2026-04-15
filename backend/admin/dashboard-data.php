<?php

session_start();
header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../connect.php';

// Initial response structure
$response = [
    'success' => true,
    'summary' => [],
    'recentRentals' => [],
    'conditionData' => [],
    'pendingReturns' => []
];

// Summary counts
$totalEquipment = 0;
$totalUsers = 0;
$pendingRentals = 0;
$activeRentals = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM equipment");
if ($result && $row = $result->fetch_assoc()) {
    $totalEquipment = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($result && $row = $result->fetch_assoc()) {
    $totalUsers = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM rentals WHERE request_status = 'pending'");
if ($result && $row = $result->fetch_assoc()) {
    $pendingRentals = $row['total'];
}

$result = $conn->query("SELECT COUNT(*) AS total FROM rentals WHERE request_status = 'approved' AND return_status != 'confirmed'");
if ($result && $row = $result->fetch_assoc()) {
    $activeRentals = $row['total'];
}

$response['summary'] = [
    'totalEquipment' => $totalEquipment,
    'totalUsers' => $totalUsers,
    'pendingRentals' => $pendingRentals,
    'activeRentals' => $activeRentals
];

// Recent rental requests (last 5)
$rentalQuery = "SELECT r.id, e.name AS equipment_name, u.username, r.quantity, r.request_status, r.requested_at 
                FROM rentals r 
                JOIN equipment e ON r.equipment_id = e.id 
                JOIN users u ON r.user_id = u.id 
                ORDER BY r.requested_at DESC 
                LIMIT 5";
$rentalResult = $conn->query($rentalQuery);
if ($rentalResult) {
    while ($row = $rentalResult->fetch_assoc()) {
        $response['recentRentals'][] = $row;
    }
}

// Equipment condition distribution
$condResult = $conn->query("SELECT `condition`, COUNT(*) AS count FROM equipment GROUP BY `condition`");
if ($condResult) {
    while ($row = $condResult->fetch_assoc()) {
        $response['conditionData'][] = $row;
    }
}

// Pending returns (up to 3)
$retQuery = "SELECT r.id, e.name AS equipment_name, u.username, r.return_requested_at 
             FROM rentals r
             JOIN equipment e ON r.equipment_id = e.id
             JOIN users u ON r.user_id = u.id
             WHERE r.return_status = 'pending'
             ORDER BY r.return_requested_at DESC
             LIMIT 3";
$retResult = $conn->query($retQuery);
if ($retResult) {
    while ($row = $retResult->fetch_assoc()) {
        $response['pendingReturns'][] = $row;
    }
}


$conn->close();
echo json_encode($response);
