<?php
include 'db.php';
session_start();

header('Content-Type: application/json');

function get_client_ip() {
    $keys = ['HTTP_CLIENT_IP','HTTP_X_FORWARDED_FOR','HTTP_X_FORWARDED','HTTP_X_CLUSTER_CLIENT_IP','HTTP_FORWARDED_FOR','HTTP_FORWARDED','REMOTE_ADDR'];
    foreach ($keys as $k) {
        if (!empty($_SERVER[$k])) {
            $ipList = explode(',', $_SERVER[$k]);
            return trim($ipList[0]);
        }
    }
    return '0.0.0.0';
}

function log_access($conn, $username, $action, $status, $ip) {
    $ts = date('Y-m-d H:i:s');
    $tables = ['admin_access_log', 'AccessLog'];
    foreach ($tables as $tbl) {
        $stmt = $conn->prepare("INSERT INTO $tbl (timestamp, username, action, status, ipAddress) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssss', $ts, $username, $action, $status, $ip);
            if ($stmt->execute()) { return true; }
        }
    }
    return false;
}

$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');
$userType = trim($data['userType'] ?? '');

if (empty($username) || empty($password) || empty($userType)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// Check user in database (avoid get_result to work without mysqlnd)
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? AND role = ? LIMIT 1");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement.']);
    exit();
}

if (!$stmt->bind_param("ss", $username, $userType)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to execute query.']);
    exit();
}

$stmt->store_result();
if ($stmt->num_rows === 0) {
    log_access($conn, $username, 'login', 'failure', get_client_ip());
    echo json_encode(['success' => false, 'message' => 'Invalid credentials!']);
    exit();
}

$stmt->bind_result($id, $uName, $hash, $role);
$stmt->fetch();

if (password_verify($password, $hash)) {
    $_SESSION['username'] = $uName;
    $_SESSION['role'] = $role;
    log_access($conn, $uName, 'login', 'success', get_client_ip());
    echo json_encode(['success' => true, 'role' => $role]);
} else {
    log_access($conn, $uName ?: $username, 'login', 'failure', get_client_ip());
    echo json_encode(['success' => false, 'message' => 'Invalid credentials!']);
}
?>
