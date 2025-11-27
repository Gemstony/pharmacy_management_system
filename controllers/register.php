<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$phone = trim($data['phone'] ?? '');
$password = trim($data['password'] ?? '');
$userType = trim($data['userType'] ?? '');

if (empty($username) || empty($phone) || empty($password) || empty($userType)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// Check if username already exists
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
if (!$check) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare username check.']);
    exit();
}
if (!$check->bind_param("s", $username)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}
if (!$check->execute()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to execute username check.']);
    exit();
}
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already exists!']);
    exit();
}

// Insert new user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, phone, password, role) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare insert.']);
    exit();
}
if (!$stmt->bind_param("ssss", $username, $phone, $hashedPassword, $userType)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registration successful!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}
?>
