<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id        = $data['id'] ?? 0;
$firstname = trim($data['firstname'] ?? '');
$lastname  = trim($data['lastname'] ?? '');
$username  = trim($data['username'] ?? '');
$email     = trim($data['email'] ?? '');
$phone     = trim($data['phone'] ?? '');
$role      = $data['role'] ?? 'user';
$password  = $data['password'] ?? '';

if (!$id || !$firstname || !$lastname || !$username || !$email) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

if ($password !== '') {
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, username=?, email=?, phone=?, role=?, password=? WHERE id=?");
    $stmt->bind_param("sssssssi", $firstname, $lastname, $username, $email, $phone, $role, $hashed, $id);
} else {
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, username=?, email=?, phone=?, role=? WHERE id=?");
    $stmt->bind_param("ssssssi", $firstname, $lastname, $username, $email, $phone, $role, $id);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User updated']);
} else {
    $msg = ($conn->errno == 1062) ? 'Username or email already exists' : $conn->error;
    echo json_encode(['success' => false, 'message' => $msg]);
}

$stmt->close();
$conn->close();
?>