<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$firstname = trim($data['firstname'] ?? '');
$lastname  = trim($data['lastname'] ?? '');
$username  = trim($data['username'] ?? '');
$email     = trim($data['email'] ?? '');
$phone     = trim($data['phone'] ?? '');
$role      = $data['role'] ?? 'user';
$password  = $data['password'] ?? '';

if (!$firstname || !$lastname || !$username || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, username, email, phone, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $firstname, $lastname, $username, $email, $phone, $hashed, $role);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User created']);
} else {
    $msg = ($conn->errno == 1062) ? 'Username or email already exists' : $conn->error;
    echo json_encode(['success' => false, 'message' => $msg]);
}

$stmt->close();
$conn->close();
