<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Category name is required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
$stmt->bind_param("s", $name);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Category added successfully']);
} else {
    // Check for duplicate entry // ERROR CODE REFERENCES: https://dev.mysql.com/doc/mysql-errors/9.6/en/server-error-reference.html
    if ($conn->errno == 1062) {
        echo json_encode(['success' => false, 'message' => 'Category name already exists']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
}

$stmt->close();
$conn->close();
?>