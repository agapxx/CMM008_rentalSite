<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require_once '../connect.php';

$result = $conn->query("SELECT id, firstname, lastname, username, email, phone, role FROM users ORDER BY id DESC");
$users = [];
while ($row = $result->fetch_assoc()) $users[] = $row;
echo json_encode($users);

$conn->close();
?>