<?php
// Get list of categories for dropdowns
session_start();
if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Please log in']);
    exit;
}

require_once '../connect.php';

$result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}
echo json_encode($categories);

$conn->close();
?>