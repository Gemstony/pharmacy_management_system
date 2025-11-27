<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name'] ?? '');
$batch = trim($data['batch'] ?? '');
$quantity = intval($data['quantity'] ?? 0);
$expiry = trim($data['expiry'] ?? '');
$price = floatval($data['price'] ?? 0);
$supplier = trim($data['supplier'] ?? '');

if (empty($name) || empty($batch) || $quantity <= 0 || empty($expiry) || $price <= 0 || empty($supplier)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// name(s), batch(s), quantity(i), expiry(s), price(d), supplier(s)
$stmt = $conn->prepare("INSERT INTO medicines (name, batch, quantity, expiry, price, supplier) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare insert.']);
    exit();
}
if (!$stmt->bind_param("ssisds", $name, $batch, $quantity, $expiry, $price, $supplier)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to bind parameters.']);
    exit();
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Medicine added successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}
?>
