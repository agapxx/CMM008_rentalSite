<?php
// Return filtered list of equipment for users to browse
session_start();
if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Please log in']);
    exit;
}

require_once '../connect.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$condition = $_GET['condition'] ?? '';

$sql = "SELECT e.*, c.name AS category_name 
        FROM equipment e 
        LEFT JOIN categories c ON e.category_id = c.id 
        WHERE e.quantity > 0";

$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND e.name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}
if (!empty($category) && is_numeric($category)) {
    $sql .= " AND e.category_id = ?";
    $params[] = $category;
    $types .= "i";
}
if (!empty($condition)) {
    $sql .= " AND e.`condition` = ?";
    $params[] = $condition;
    $types .= "s";
}

$sql .= " ORDER BY e.name ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$equipment = [];
while ($row = $result->fetch_assoc()) {
    $equipment[] = $row;
}
echo json_encode($equipment);

$stmt->close();
$conn->close();
?>