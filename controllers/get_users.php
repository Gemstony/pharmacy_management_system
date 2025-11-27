<?php
include 'db.php';

// Disable error display (keep logging in server)
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

$users = [];
$logs = [];

if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

// Fetch users
$userResult = $conn->query("SELECT * FROM users ORDER BY id DESC");
if ($userResult === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to fetch users.']);
    exit();
}
while ($row = $userResult->fetch_assoc()) {
    $users[] = $row;
}

// Fetch logs
$logResult = $conn->query("SELECT * FROM admin_access_log ORDER BY id DESC LIMIT 10 ");
if ($logResult === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to fetch logs.']);
    exit();
}
while ($row = $logResult->fetch_assoc()) {
    $logs[] = $row;
}

// Return JSON
echo json_encode([
    'success' => true,
    'users' => $users,
    'logs'  => $logs
]);
?>
