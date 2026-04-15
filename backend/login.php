<?php
session_start();
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once 'connect.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$selectedRole = $_POST['role'] ?? '';

// validation of input fields
if (empty($username) || empty($password) || empty($selectedRole)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

// Fetch user by username and check if user exists
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
    exit;
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
    exit;
}

// Check if selected role matches the user's actual role
if ($selectedRole !== $user['role']) {
    echo json_encode(['success' => false, 'message' => 'Invalid role selected for this account.']);
    exit;
}

// Login successful – set session variables
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['logged_in'] = true;

echo json_encode([
    'success' => true,
    'message' => 'Login successful.',
    'role' => $user['role']
]);

$stmt->close();
$conn->close();
?>