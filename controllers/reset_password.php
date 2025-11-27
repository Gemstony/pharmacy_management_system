<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data['username'] ?? '');
$phone = trim($data['phone'] ?? '');
$newPassword = trim($data['newPassword'] ?? '');

if (empty($username) || empty($phone) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// Check if the user exists and phone matches
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND phone = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare lookup.']);
    exit();
}
if (!$stmt->bind_param("ss", $username, $phone)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to execute lookup.']);
    exit();
}
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid username or phone number!']);
    exit();
}

// Update password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$update = $conn->prepare("UPDATE users SET password = ? WHERE username = ? AND phone = ?");
if (!$update) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare update.']);
    exit();
}
if (!$update->bind_param("sss", $hashedPassword, $username, $phone)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}

if ($update->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password reset successful!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $update->error]);
}
?>
